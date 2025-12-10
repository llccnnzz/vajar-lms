$(function () {
    window.courseData = [];
    window.exportType = "";

    $("#btnExportExcel").click(function () {
        openExportModal("excel");
    });

    $("#btnExportPdf").click(function () {
        openExportModal("pdf");
    });

    $("#selectAllClasses").change(function () {
        $(".class-checkbox").prop("checked", this.checked);
        if (this.checked) {
            loadModalCourses();
        } else {
            $("#courseList").html('<p class="text-muted">Pilih kelas terlebih dahulu</p>');
        }
    });

    $("#selectAllCourses").change(function () {
        $(".course-checkbox").prop("checked", this.checked);
    });

    $(document).on("change", ".class-checkbox", function () {
        const allChecked = $(".class-checkbox").length === $(".class-checkbox:checked").length;
        $("#selectAllClasses").prop("checked", allChecked);
        
        if ($(".class-checkbox:checked").length > 0) {
            loadModalCourses();
        } else {
            $("#courseList").html('<p class="text-muted">Pilih kelas terlebih dahulu</p>');
        }
    });

    $(document).on("change", ".course-checkbox", function () {
        const allChecked = $(".course-checkbox").length === $(".course-checkbox:checked").length;
        $("#selectAllCourses").prop("checked", allChecked);
    });

    $("#btnConfirmExport").click(function () {
        const selectedClasses = [];
        $(".class-checkbox:checked").each(function () {
            selectedClasses.push($(this).val());
        });

        const selectedCourses = [];
        $(".course-checkbox:checked").each(function () {
            selectedCourses.push($(this).val());
        });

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

        const year = $("#modal-year").val();
        const semester = $("#modal-semester").val();
        const classGroup = selectedClasses.join(",");
        const course = selectedCourses.join(",");

        const baseUrl = window.location.href.split("?")[0];
        const exportUrl = `${baseUrl}/${classGroup}/${course}/${year}/${semester}/print-${window.exportType}`;

        $("#exportModal").modal("hide");
        window.open(exportUrl, "_blank");
    });

    $(document).on("change", "#class_group", function () {
        const element = document.getElementById("class_group");
        if (!element || !element._choicesInstance) return;

        const selectedValues = $(this).val();
        if (selectedValues && selectedValues.includes("SELECT_ALL")) {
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

            element._choicesInstance.removeActiveItems();
            allValues.forEach((value) => {
                element._choicesInstance.setChoiceByValue(value);
            });

            $(element).trigger("change");
            return;
        }
    });

    $(document).on("change", "#course", function () {
        const element = document.getElementById("course");
        if (!element || !element._choicesInstance) return;

        const selectedValues = $(this).val();
        if (selectedValues && selectedValues.includes("SELECT_ALL")) {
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

            element._choicesInstance.removeActiveItems();
            allValues.forEach((value) => {
                element._choicesInstance.setChoiceByValue(value);
            });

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
            const courseElement = document.getElementById("course");
            if (courseElement && courseElement._choicesInstance) {
                courseElement._choicesInstance.removeActiveItems();
            }

            getCourse(classGroup, studyYear, semester);

            $("#viewData").addClass("d-none").html("");
            $(".no-data").removeClass("d-none");
            $("#printExcel").attr("href", "#");
            $("#printPdf").attr("href", "#");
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
            const courseElement = document.getElementById("course");
            if (courseElement && courseElement._choicesInstance) {
                courseElement._choicesInstance.removeActiveItems();
            }

            getCourse(classGroup, studyYear, semester);

            $("#viewData").addClass("d-none").html("");
            $(".no-data").removeClass("d-none");
            $("#printExcel").attr("href", "#");
            $("#printPdf").attr("href", "#");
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
            const courseElement = document.getElementById("course");
            if (courseElement && courseElement._choicesInstance) {
                courseElement._choicesInstance.removeActiveItems();
            }

            getCourse(classGroup, studyYear, semester);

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

    if (!Array.isArray(selectedCourses)) {
        return;
    }

    const flatSelectedCourses = [];
    selectedCourses.forEach((courseValue) => {
        if (courseValue && courseValue.includes(",")) {
            flatSelectedCourses.push(...courseValue.split(","));
        } else if (courseValue) {
            flatSelectedCourses.push(courseValue);
        }
    });

    const validClassGroups = new Set();
    window.courseData.forEach((course) => {
        if (flatSelectedCourses.includes(course.hashid)) {
            validClassGroups.add(course.class_group_hashid);
        }
    });

    if (validClassGroups.size > 0) {
        const incompatibleClassGroups = selectedClassGroups.filter(
            (cg) => !validClassGroups.has(cg)
        );

        if (incompatibleClassGroups.length > 0) {
            const filteredClassGroups = selectedClassGroups.filter((cg) =>
                validClassGroups.has(cg)
            );

            classGroupElement._choicesInstance.removeActiveItems();
            filteredClassGroups.forEach((value) => {
                classGroupElement._choicesInstance.setChoiceByValue(value);
            });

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
            window.courseData = res.data;

            const courseSelect = document.getElementById("course");
            const selectedClassGroups = classGroup.split(",");

            let choicesInstance = null;
            if (courseSelect && courseSelect._choicesInstance) {
                choicesInstance = courseSelect._choicesInstance;
            }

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

            const filteredCourses = [];
            Object.values(coursesBySubject).forEach((subjectGroup) => {
                if (subjectGroup.classGroups.size === selectedClassGroups.length) {
                    const courseIds = subjectGroup.courses
                        .map((c) => c.hashid)
                        .join(",");

                    const representativeCourse = subjectGroup.courses[0];
                    filteredCourses.push({
                        ...representativeCourse,
                        allCourseIds: courseIds,
                    });
                }
            });

            if (choicesInstance) {
                choicesInstance.clearChoices();
                choicesInstance.clearInput();

                const choices = [];

                filteredCourses.forEach((data) => {
                    const subjectName = data.subject?.name || "Unknown Subject";

                    choices.push({
                        value: data.allCourseIds,
                        label: subjectName,
                        selected: false,
                        customProperties: {
                            classGroupId: data.class_group_hashid,
                        },
                    });
                });

                choicesInstance.setChoices(choices, "value", "label", true);
            } else {
                let render = `<option value="">Pilih Pelajaran</option>`;

                filteredCourses.forEach((data) => {
                    const subjectName = data.subject?.name || "Unknown Subject";
                    render += `<option value="${data.allCourseIds}">${subjectName}</option>`;
                });

                $("#course").html(render);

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
    
    $("#modal-year").val(year);
    $("#modal-semester").val(semester);
    
    $(".class-checkbox, .course-checkbox").prop("checked", false);
    $("#selectAllClasses, #selectAllCourses").prop("checked", false);
    $("#courseList").html('<p class="text-muted">Pilih kelas terlebih dahulu</p>');
    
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
    
    $("#courseList").html('<p class="text-muted"><i class="mdi mdi-loading mdi-spin"></i> Memuat pelajaran...</p>');
    
    fetch(
        `${window.location.href}/getCourse?periode=${studyYear}&semester=${semester}&classGroup=${classGroup}`
    )
        .then((res) => res.json())
        .then((res) => {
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

            const filteredCourses = [];
            Object.values(coursesBySubject).forEach((subjectGroup) => {
                if (
                    subjectGroup.classGroups.size === selectedClasses.length
                ) {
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

