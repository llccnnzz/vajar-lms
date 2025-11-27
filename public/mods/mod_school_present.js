$(function () {
    // Handle Select All for month
    $(document).on("change", "#month", function () {
        const element = document.getElementById("month");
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

            // Trigger change event
            $(element).trigger("change");
            return;
        }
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

            // Trigger change event
            $(element).trigger("change");
            return;
        }
    });

    $("#year")
        .unbind()
        .on("change", function (e) {
            var year = $("#year").val(),
                monthValues = $("#month").val(),
                month = Array.isArray(monthValues)
                    ? monthValues.join(",")
                    : monthValues,
                classGroupValues = $("#class_group").val(),
                classGroup = Array.isArray(classGroupValues)
                    ? classGroupValues.join(",")
                    : classGroupValues;

            if (year != "" && month != "" && classGroup != "") {
                var excelUrl = `${window.location.href}/${year}/${month}/${classGroup}/print-excel`,
                    pdfUrl = `${window.location.href}/${year}/${month}/${classGroup}/print-pdf`;

                $("#printExcel").attr("href", excelUrl);
                $("#printPdf").attr("href", pdfUrl);
                loadView(year, month, classGroup);
            }
        });

    $("#month")
        .unbind()
        .on("change", function (e) {
            var year = $("#year").val(),
                monthValues = $("#month").val(),
                month = Array.isArray(monthValues)
                    ? monthValues.join(",")
                    : monthValues,
                classGroupValues = $("#class_group").val(),
                classGroup = Array.isArray(classGroupValues)
                    ? classGroupValues.join(",")
                    : classGroupValues;

            if (year != "" && month != "" && classGroup != "") {
                var excelUrl = `${window.location.href}/${year}/${month}/${classGroup}/print-excel`,
                    pdfUrl = `${window.location.href}/${year}/${month}/${classGroup}/print-pdf`;

                $("#printExcel").attr("href", excelUrl);
                $("#printPdf").attr("href", pdfUrl);
                loadView(year, month, classGroup);
            }
        });

    $("#class_group")
        .unbind()
        .on("change", function (e) {
            var year = $("#year").val(),
                monthValues = $("#month").val(),
                month = Array.isArray(monthValues)
                    ? monthValues.join(",")
                    : monthValues,
                classGroupValues = $("#class_group").val(),
                classGroup = Array.isArray(classGroupValues)
                    ? classGroupValues.join(",")
                    : classGroupValues;

            if (year != "" && month != "" && classGroup != "") {
                var excelUrl = `${window.location.href}/${year}/${month}/${classGroup}/print-excel`,
                    pdfUrl = `${window.location.href}/${year}/${month}/${classGroup}/print-pdf`;

                $("#printExcel").attr("href", excelUrl);
                $("#printPdf").attr("href", pdfUrl);
                loadView(year, month, classGroup);
            }
        });
});

async function loadView(year, month, classGroup) {
    swal.fire({
        title: "Processing",
        html: "Please Wait...",
        allowOutsideClick: false,
        didOpen: () => {
            swal.showLoading();
        },
    });

    var url = `${window.location.href}/${year}/${month}/${classGroup}/getData`;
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
