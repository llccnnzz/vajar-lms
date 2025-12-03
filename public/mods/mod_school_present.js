$(function () {
    // Handle export Excel button
    $("#btnExportExcel").on("click", function (e) {
        e.preventDefault();
        var year = $("#year").val();

        if (!year) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Silakan pilih Tahun Ajaran terlebih dahulu!'
            });
            return;
        }

        // Set year value
        $("#modal-year").val(year);
        
        // Store export type
        $("#exportModal").data("export-type", "excel");
        
        // Update modal styling for Excel
        $("#modal-icon").removeClass("mdi-file-pdf").addClass("mdi-file-excel");
        $("#btn-icon").removeClass("mdi-file-pdf").addClass("mdi-file-excel");
        $("#modal-title-text").text("Pilih Bulan dan Kelas untuk Export Excel");
        $("#modal-info-text").text("Pilih satu atau lebih bulan dan kelas untuk export Excel.");
        $("#btn-text").text("Export Excel");

        // Reset all checkboxes
        $(".month-checkbox, .class-checkbox").prop("checked", false);
        $("#selectAllMonths, #selectAllClasses").prop("checked", false);

        // Show modal
        $("#exportModal").modal("show");
    });

    // Handle export PDF button
    $("#btnExportPdf").on("click", function (e) {
        e.preventDefault();
        var year = $("#year").val();

        if (!year) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Silakan pilih Tahun Ajaran terlebih dahulu!'
            });
            return;
        }

        // Set year value
        $("#modal-year").val(year);
        
        // Store export type
        $("#exportModal").data("export-type", "pdf");
        
        // Update modal styling for PDF
        $("#modal-icon").removeClass("mdi-file-excel").addClass("mdi-file-pdf");
        $("#btn-icon").removeClass("mdi-file-excel").addClass("mdi-file-pdf");
        $("#modal-title-text").text("Pilih Bulan dan Kelas untuk Export PDF");
        $("#modal-info-text").text("Pilih satu atau lebih bulan dan kelas untuk export PDF.");
        $("#btn-text").text("Export PDF");

        // Reset all checkboxes
        $(".month-checkbox, .class-checkbox").prop("checked", false);
        $("#selectAllMonths, #selectAllClasses").prop("checked", false);

        // Show modal
        $("#exportModal").modal("show");
    });

    // Handle confirm export button
    $("#btnConfirmExport").on("click", function(e) {
        e.preventDefault();
        
        var year = $("#modal-year").val();
        var selectedMonths = [];
        var selectedClasses = [];

        // Get selected months
        $(".month-checkbox:checked").each(function() {
            selectedMonths.push($(this).val());
        });

        // Get selected classes
        $(".class-checkbox:checked").each(function() {
            selectedClasses.push($(this).val());
        });

        // Validation
        if (selectedMonths.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Belum Ada yang Dipilih',
                text: 'Silakan pilih minimal 1 bulan!',
                confirmButtonText: 'OK'
            });
            return false;
        }

        if (selectedClasses.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Belum Ada yang Dipilih',
                text: 'Silakan pilih minimal 1 kelas!',
                confirmButtonText: 'OK'
            });
            return false;
        }

        // Build URL using existing route with comma-separated values
        var months = selectedMonths.join(',');
        var classes = selectedClasses.join(',');
        var exportType = $("#exportModal").data("export-type");
        var protocol = window.location.protocol;
        var host = window.location.host;
        var url = protocol + '//' + host + '/administrator/school-present/' + year + '/' + months + '/' + classes + '/print-' + exportType;

        // Close modal
        $("#exportModal").modal("hide");

        // Download or open file
        fetch(url, { method: "HEAD" })
            .then(res => {
                if (res.status === 404) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data Tidak Ditemukan',
                        text: 'Tidak ada data dalam pilihan tersebut.'
                    });
                } else {
                    // Continue export
                    if (exportType === 'excel') {
                        window.location.href = url;
                    } else {
                        window.open(url, '_blank');
                    }
                }
            })
            .catch(err => {
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: 'Gagal memproses export.'
                });
            });
    });

    // Select All Months
    $("#selectAllMonths").on("change", function() {
        $(".month-checkbox").prop("checked", $(this).is(":checked"));
    });

    // Update "Select All Months" when individual checkbox changes
    $(document).on("change", ".month-checkbox", function() {
        var total = $(".month-checkbox").length;
        var checked = $(".month-checkbox:checked").length;
        $("#selectAllMonths").prop("checked", total === checked);
    });

    // Select All Classes
    $("#selectAllClasses").on("change", function() {
        $(".class-checkbox").prop("checked", $(this).is(":checked"));
    });

    // Update "Select All Classes" when individual checkbox changes
    $(document).on("change", ".class-checkbox", function() {
        var total = $(".class-checkbox").length;
        var checked = $(".class-checkbox:checked").length;
        $("#selectAllClasses").prop("checked", total === checked);
    });

    $("#year")
        .unbind()
        .on("change", function (e) {
            var year = $("#year").val(),
                monthValues = $("#month").val(),
                month = monthValues || "",
                classGroupValues = $("#class_group").val(),
                classGroup = classGroupValues || "";

            if (year != "" && month != "" && classGroup != "") {
                loadView(year, month, classGroup);
            }
        });

    $("#month")
        .unbind()
        .on("change", function (e) {
            var year = $("#year").val(),
                monthValues = $("#month").val(),
                month = monthValues || "",
                classGroupValues = $("#class_group").val(),
                classGroup = classGroupValues || "";

            if (year != "" && month != "" && classGroup != "") {
                loadView(year, month, classGroup);
            }
        });

    $("#class_group")
        .unbind()
        .on("change", function (e) {
            var year = $("#year").val(),
                monthValues = $("#month").val(),
                month = monthValues || "",
                classGroupValues = $("#class_group").val(),
                classGroup = classGroupValues || "";

            if (year != "" && month != "" && classGroup != "") {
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
