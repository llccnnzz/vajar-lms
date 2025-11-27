$(function () {
    // Store course data for validation
    window.courseData = [];

    // Handle Select All for class_group
    $(document).on("change", "#class_group", function () {
        const element = document.getElementById("class_group");
        if (!element || !element._choicesInstance) return;

        const selectedValues = $(this).val();
        if (selectedValues && selectedValues.includes("SELECT_ALL")) {
            // Get all options except SELECT_ALL
            const allValues = [];
            element._choicesInstance._currentState.choices.forEach((choice) => {
                if (
                    choice.value !== "SELECT_ALL" &&
                    choice.value !== "" &&
                    !choice.disabled
                ) {
                    allValues.push(choice.value);
                }
            });

            // Remove all selections including SELECT_ALL
            element._choicesInstance.removeActiveItems();

            // Select all options except SELECT_ALL
            allValues.forEach((value) => {
                element._choicesInstance.setChoiceByValue(value);
            });

            // Trigger change event to update courses
            $(element).trigger("change");
            return;
        }
    });

    // Handle Select All for course
    $(document).on("change", "#course", function () {
        const element = document.getElementById("course");
        if (!element || !element._choicesInstance) return;

        const selectedValues = $(this).val();
        if (selectedValues && selectedValues.includes("SELECT_ALL")) {
            // Get all options except SELECT_ALL
            const allValues = [];
            element._choicesInstance._currentState.choices.forEach((choice) => {
                if (
                    choice.value !== "SELECT_ALL" &&
                    choice.value !== "" &&
                    !choice.disabled
                ) {
                    allValues.push(choice.value);
                }
            });

            // Remove all selections including SELECT_ALL
            element._choicesInstance.removeActiveItems();

            // Select all options except SELECT_ALL
            allValues.forEach((value) => {
                element._choicesInstance.setChoiceByValue(value);
            });

            // Trigger change event to load data
            $(element).trigger("change");
            return;
        }
    });

    $("#year").change(function () {
        let studyYear = $(this).val();
        let semester = $("#semester").val();
        let classGroupValues = $("#class_group").val();
        let classGroup = Array.isArray(classGroupValues)
            ? classGroupValues.join(",")
            : classGroupValues;
        let courseValues = $("#course").val();
        let course = Array.isArray(courseValues)
            ? courseValues.join(",")
            : courseValues;
        if (studyYear != "" && semester != "" && classGroup != "") {
            getCourse(classGroup, studyYear, semester);
            var excelUrl =
                course == ""
                    ? `#`
                    : `${window.location.href}/${classGroup}/${course}/${studyYear}/${semester}/print-excel`;
            var pdfUrl =
                course == ""
                    ? `#`
                    : `${window.location.href}/${classGroup}/${course}/${studyYear}/${semester}/print-pdf`;

            $("#printExcel").attr("href", excelUrl);
            $("#printPdf").attr("href", pdfUrl);
        }
    });

    $("#semester").change(function () {
        let semester = $(this).val();
        let studyYear = $("#year").val();
        let classGroupValues = $("#class_group").val();
        let classGroup = Array.isArray(classGroupValues)
            ? classGroupValues.join(",")
            : classGroupValues;
        let courseValues = $("#course").val();
        let course = Array.isArray(courseValues)
            ? courseValues.join(",")
            : courseValues;

        if (studyYear != "" && semester != "" && classGroup != "") {
            getCourse(classGroup, studyYear, semester);
            var excelUrl =
                course == ""
                    ? `#`
                    : `${window.location.href}/${classGroup}/${course}/${studyYear}/${semester}/print-excel`;
            var pdfUrl =
                course == ""
                    ? `#`
                    : `${window.location.href}/${classGroup}/${course}/${studyYear}/${semester}/print-pdf`;

            $("#printExcel").attr("href", excelUrl);
            $("#printPdf").attr("href", pdfUrl);
        }
    });

    $("#class_group").change(function () {
        let classGroupValues = $("#class_group").val();
        let classGroup = Array.isArray(classGroupValues)
            ? classGroupValues.join(",")
            : classGroupValues;
        let studyYear = $("#year").val();
        let semester = $("#semester").val();

        if (studyYear != "" && semester != "" && classGroup != "") {
            // Clear course selection when class changes
            const courseElement = document.getElementById("course");
            if (courseElement && courseElement._choicesInstance) {
                courseElement._choicesInstance.removeActiveItems();
            }

            // Reload courses for new class selection
            getCourse(classGroup, studyYear, semester);

            // Clear view data and export links since course selection is now invalid
            $("#viewData").addClass("d-none").html("");
            $(".no-data").removeClass("d-none");
            $("#printExcel").attr("href", "#");
            $("#printPdf").attr("href", "#");
        }
    });

    $("#course").change(function () {
        let courseValues = $(this).val();
        let course = Array.isArray(courseValues)
            ? courseValues.join(",")
            : courseValues;
        let studyYear = $("#year").val();
        let semester = $("#semester").val();
        let classGroupValues = $("#class_group").val();
        let classGroup = Array.isArray(classGroupValues)
            ? classGroupValues.join(",")
            : classGroupValues;

        // Validate and filter class groups based on selected courses
        if (courseValues && courseValues.length > 0) {
            validateAndFilterSelections(classGroupValues, courseValues);
        }

        if (
            studyYear != "" &&
            semester != "" &&
            classGroup != "" &&
            course != ""
        ) {
            loadView(classGroup, course, studyYear, semester);
            var excelUrl = `${window.location.href}/${classGroup}/${course}/${studyYear}/${semester}/print-excel`;
            var pdfUrl = `${window.location.href}/${classGroup}/${course}/${studyYear}/${semester}/print-pdf`;

            $("#printExcel").attr("href", excelUrl);
            $("#printPdf").attr("href", pdfUrl);
        }
    });
});

function validateAndFilterSelections(selectedClassGroups, selectedCourses) {
    if (!window.courseData || window.courseData.length === 0) return;

    const classGroupElement = document.getElementById("class_group");
    const courseElement = document.getElementById("course");

    if (!classGroupElement._choicesInstance || !courseElement._choicesInstance)
        return;

    // Flatten selected courses - they might contain comma-separated IDs
    const flatSelectedCourses = [];
    selectedCourses.forEach((courseValue) => {
        if (courseValue.includes(",")) {
            // Split comma-separated values
            flatSelectedCourses.push(...courseValue.split(","));
        } else {
            flatSelectedCourses.push(courseValue);
        }
    });

    // Get valid class groups for selected courses
    const validClassGroups = new Set();
    window.courseData.forEach((course) => {
        if (flatSelectedCourses.includes(course.hashid)) {
            validClassGroups.add(course.class_group_hashid);
        }
    });

    // Only filter out class groups that have NO matching courses at all
    if (validClassGroups.size > 0) {
        const incompatibleClassGroups = selectedClassGroups.filter(
            (cg) => !validClassGroups.has(cg)
        );

        // Only remove if there are class groups with no matching courses
        if (incompatibleClassGroups.length > 0) {
            // Keep only class groups that have at least one matching course
            const filteredClassGroups = selectedClassGroups.filter((cg) =>
                validClassGroups.has(cg)
            );

            // Update class group selection
            classGroupElement._choicesInstance.removeActiveItems();
            filteredClassGroups.forEach((value) => {
                classGroupElement._choicesInstance.setChoiceByValue(value);
            });

            // Show notification
            showToast(
                "info",
                "Kelas yang tidak memiliki pelajaran yang dipilih telah dihapus"
            );
        }
    }
}

function getCourse(classGroup, studyYear, semester) {
    fetch(
        `${window.location.href}/getCourse?periode=${studyYear}&semester=${semester}&classGroup=${classGroup}`
    )
        .then((res) => res.json())
        .then((res) => {
            // Store course data globally for validation
            window.courseData = res.data;

            const courseSelect = document.getElementById("course");
            const selectedClassGroups = classGroup.split(",");

            // Try to find existing Choices instance
            let choicesInstance = null;
            if (courseSelect && courseSelect._choicesInstance) {
                choicesInstance = courseSelect._choicesInstance;
            }

            // Group courses by subject_id to find common courses
            const coursesBySubject = {};
            res.data.forEach((course) => {
                const subjectId = course.subject?.id;
                if (!coursesBySubject[subjectId]) {
                    coursesBySubject[subjectId] = {
                        courses: [],
                        classGroups: new Set(),
                        subjectName: course.subject?.name || "Unknown Subject",
                    };
                }
                coursesBySubject[subjectId].courses.push(course);
                coursesBySubject[subjectId].classGroups.add(
                    course.class_group_hashid
                );
            });

            // Filter to only show subjects available in ALL selected classes
            // And collect all course IDs for each subject
            const filteredCourses = [];
            Object.values(coursesBySubject).forEach((subjectGroup) => {
                if (
                    subjectGroup.classGroups.size === selectedClassGroups.length
                ) {
                    // This subject exists in all selected classes
                    // Collect all course IDs for this subject (comma-separated)
                    const courseIds = subjectGroup.courses
                        .map((c) => c.hashid)
                        .join(",");

                    // Use the first course as representative but store all IDs
                    const representativeCourse = subjectGroup.courses[0];
                    filteredCourses.push({
                        ...representativeCourse,
                        allCourseIds: courseIds,
                    });
                }
            });

            if (choicesInstance) {
                // Clear existing choices and selections
                choicesInstance.clearChoices();
                choicesInstance.clearInput();

                // Add Select All option only if there are more than 1 course
                const choices = [];
                if (filteredCourses.length > 1) {
                    choices.push({
                        value: "SELECT_ALL",
                        label: "Pilih Semua",
                        selected: false,
                    });
                }

                // Set new choices - one entry per subject (not per class)
                filteredCourses.forEach((data) => {
                    const subjectName = data.subject?.name || "Unknown Subject";

                    choices.push({
                        value: data.allCourseIds, // Use comma-separated IDs for multiple classes
                        label: subjectName,
                        selected: false,
                        customProperties: {
                            classGroupId: data.class_group_hashid,
                        },
                    });
                });

                choicesInstance.setChoices(choices, "value", "label", true);
            } else {
                // Fallback: update HTML and reinitialize
                let render = `<option value="">Pilih Pelajaran</option>`;

                // Add Select All option only if there are more than 1 course
                if (filteredCourses.length > 1) {
                    render += `<option value="SELECT_ALL">Pilih Semua</option>`;
                }

                filteredCourses.forEach((data) => {
                    const subjectName = data.subject?.name || "Unknown Subject";
                    render += `<option value="${data.allCourseIds}">${subjectName}</option>`;
                });

                $("#course").html(render);

                // Store instance reference
                const newChoices = new Choices("#course", {
                    removeItemButton: true,
                    searchEnabled: true,
                    placeholder: true,
                    placeholderValue: "Pilih Pelajaran",
                });
                courseSelect._choicesInstance = newChoices;
            }
        })
        .catch((error) => {
            console.error("Error loading courses:", error);
        });
}

async function loadView(classGroup, course, studyYear, semester) {
    swal.fire({
        title: "Processing",
        html: "Please Wait...",
        allowOutsideClick: false,
        didOpen: () => {
            swal.showLoading();
        },
    });

    var url = `${window.location.href}/${classGroup}/${course}/${studyYear}/${semester}/getData`;
    const res = await fetch(url, {
        headers: {
            "X-Requested-With": "XMLHttpRequest",
        },
    });

    swal.close();
    if ((await res.status) == 200) {
        var text = await res.text();
        $(".no-data").addClass("d-none");
        $("#viewData").removeClass("d-none");
        $("#viewData").html(text);
    } else {
        if ((await res.status) == 401) {
            window.location.reload();
        } else {
            var response = await res.json();
            showToast("warning", response.message);
        }
    }
}
