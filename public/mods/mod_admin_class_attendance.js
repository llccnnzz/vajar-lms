$(function () {
    // Store course data for validation
    window.courseData = [];
    window.exportType = ""; // Store export type (excel or pdf)

    // Handle modal export buttons
    $("#btnExportExcel").click(function () {
        openExportModal("excel");
    });

    $("#btnExportPdf").click(function () {
        openExportModal("pdf");
    });

    // Handle Select All Classes
    $("#selectAllClasses").change(function () {
        $(".class-checkbox").prop("checked", this.checked);
        // Load courses for selected classes
        if (this.checked) {
            loadModalCourses();
        } else {
            $("#courseList").html('<p class="text-muted">Pilih kelas terlebih dahulu</p>');
        }
    });

    // Handle Select All Courses
    $("#selectAllCourses").change(function () {
        $(".course-checkbox").prop("checked", this.checked);
    });

    // Handle individual class checkbox changes
    $(document).on("change", ".class-checkbox", function () {
        // Update "Select All Classes" state
        const allChecked = $(".class-checkbox").length === $(".class-checkbox:checked").length;
        $("#selectAllClasses").prop("checked", allChecked);
        
        // Load courses when at least one class is selected
        if ($(".class-checkbox:checked").length > 0) {
            loadModalCourses();
        } else {
            $("#courseList").html('<p class="text-muted">Pilih kelas terlebih dahulu</p>');
        }
    });

    // Handle individual course checkbox changes
    $(document).on("change", ".course-checkbox", function () {
        const allChecked = $(".course-checkbox").length === $(".course-checkbox:checked").length;
        $("#selectAllCourses").prop("checked", allChecked);
    });

    // Handle confirm export
    $("#btnConfirmExport").click(function () {
        const selectedClasses = [];
        $(".class-checkbox:checked").each(function () {
            selectedClasses.push($(this).val());
        });

        const selectedCourses = [];
        $(".course-checkbox:checked").each(function () {
            selectedCourses.push($(this).val());
        });

        // Validation
        if (selectedClasses.length === 0) {
            Swal.fire({
                icon: "warning",
                title: "Peringatan",
                text: "Pilih minimal 1 kelas",
                confirmButtonText: "OK"
            });
            return;
        }

        if (selectedCourses.length === 0) {
            Swal.fire({
                icon: "warning",
                title: "Peringatan",
                text: "Pilih minimal 1 pelajaran",
                confirmButtonText: "OK"
            });
            return;
        }

        // Get values from modal hidden fields
        const year = $("#modal-year").val();
        const semester = $("#modal-semester").val();
        const classGroup = selectedClasses.join(",");
        const course = selectedCourses.join(",");

        // Build URL
        const baseUrl = window.location.href.split("?")[0];
        const exportUrl = `${baseUrl}/${classGroup}/${course}/${year}/${semester}/print-${window.exportType}`;

        // Close modal and open export
        $("#exportModal").modal("hide");
        window.open(exportUrl, "_blank");
    });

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

    // Ensure selectedCourses is an array
    if (!Array.isArray(selectedCourses)) {
        return;
    }

    // Flatten selected courses - they might contain comma-separated IDs
    const flatSelectedCourses = [];
    selectedCourses.forEach((courseValue) => {
        if (courseValue && courseValue.includes(",")) {
            // Split comma-separated values
            flatSelectedCourses.push(...courseValue.split(","));
        } else if (courseValue) {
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

function openExportModal(type) {
    window.exportType = type;
    
    // Get current selections
    const year = $("#year").val();
    const semester = $("#semester").val();
    
    if (!year || year === "") {
        Swal.fire({
            icon: "warning",
            title: "Peringatan",
            text: "Pilih tahun ajaran terlebih dahulu",
            confirmButtonText: "OK"
        });
        return;
    }
    
    if (!semester || semester === "") {
        Swal.fire({
            icon: "warning",
            title: "Peringatan",
            text: "Pilih semester terlebih dahulu",
            confirmButtonText: "OK"
        });
        return;
    }
    
    // Store values in modal hidden fields
    $("#modal-year").val(year);
    $("#modal-semester").val(semester);
    
    // Reset checkboxes
    $(".class-checkbox, .course-checkbox").prop("checked", false);
    $("#selectAllClasses, #selectAllCourses").prop("checked", false);
    $("#courseList").html('<p class="text-muted">Pilih kelas terlebih dahulu</p>');
    
    // Update modal title and button based on type
    if (type === "excel") {
        $("#modal-icon").removeClass().addClass("mdi mdi-file-excel me-2");
        $("#btn-icon").removeClass().addClass("mdi mdi-file-excel me-1");
        $("#modal-title-text").text("Pilih Kelas dan Pelajaran untuk Export Excel");
        $("#btn-text").text("Export Excel");
    } else {
        $("#modal-icon").removeClass().addClass("mdi mdi-file-pdf me-2");
        $("#btn-icon").removeClass().addClass("mdi mdi-file-pdf me-1");
        $("#modal-title-text").text("Pilih Kelas dan Pelajaran untuk Export PDF");
        $("#btn-text").text("Export PDF");
    }
    
    // Show modal
    $("#exportModal").modal("show");
}

function loadModalCourses() {
    const selectedClasses = [];
    $(".class-checkbox:checked").each(function () {
        selectedClasses.push($(this).val());
    });
    
    if (selectedClasses.length === 0) {
        $("#courseList").html('<p class="text-muted">Pilih kelas terlebih dahulu</p>');
        return;
    }
    
    const classGroup = selectedClasses.join(",");
    const studyYear = $("#modal-year").val();
    const semester = $("#modal-semester").val();
    
    // Show loading
    $("#courseList").html('<p class="text-muted"><i class="mdi mdi-loading mdi-spin"></i> Memuat pelajaran...</p>');
    
    fetch(
        `${window.location.href}/getCourse?periode=${studyYear}&semester=${semester}&classGroup=${classGroup}`
    )
        .then((res) => res.json())
        .then((res) => {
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
            const filteredCourses = [];
            Object.values(coursesBySubject).forEach((subjectGroup) => {
                if (
                    subjectGroup.classGroups.size === selectedClasses.length
                ) {
                    // This subject exists in all selected classes
                    const courseIds = subjectGroup.courses
                        .map((c) => c.hashid)
                        .join(",");

                    const representativeCourse = subjectGroup.courses[0];
                    filteredCourses.push({
                        ...representativeCourse,
                        allCourseIds: courseIds,
                        subjectName: subjectGroup.subjectName,
                    });
                }
            });
            
            let html = "";
            if (filteredCourses.length === 0) {
                html = '<p class="text-muted">Tidak ada pelajaran yang tersedia kelas yang dipilih</p>';
            } else {
                filteredCourses.forEach((data, index) => {
                    html += `
                        <div class="form-check mb-2">
                            <input class="form-check-input course-checkbox" type="checkbox" name="courses[]" value="${data.allCourseIds}" id="modal-course-${index}">
                            <label class="form-check-label" for="modal-course-${index}">
                                ${data.subjectName}
                            </label>
                        </div>
                    `;
                });
            }
            
            $("#courseList").html(html);
        })
        .catch((error) => {
            console.error("Error loading courses:", error);
            $("#courseList").html('<p class="text-danger">Gagal memuat pelajaran</p>');
        });
}

