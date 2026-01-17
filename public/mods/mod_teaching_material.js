if (typeof typeDictionary === "undefined") {
    var typeDictionary = null;
}

if (typeof table === "undefined") {
    var table = null;
}

typeDictionary = {
    file: ["file", "image", "video", "audio"],
    link: ["youtube", "article"],
    video_course: ["video_course"],
};

// Check if DataTable is already initialized and destroy it before reinitializing
if ($.fn.DataTable.isDataTable('#dataTable')) {
    $('#dataTable').DataTable().destroy();
}

table = initDataTable(
    "#dataTable",
    [
        {
            name: "hashid",
            data: "hashid",
            sortable: false,
            searchable: false,
            width: "4%",
            mRender: function (data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            },
        },
        {
            name: "name",
            data: "name",
        },
        {
            name: "core_competence_name",
            data: "core_competence_name",
        },
        {
            name: "basic_competence_name",
            data: "basic_competence_name",
        },
        {
            name: "attachment",
            data: "attachment",
            mRender: function (data, r, row) {
                let link = "#";
                let icon = "";
                if (typeDictionary.file.includes(row.type)) {
                    // prettier-ignore
                    link = `${$("meta[name=base-url]").attr("content")}/storages/teaching-materials/${data}`;
                    switch (row.type) {
                        case "file":
                            icon = `<i class="bx bx-file-blank mr-2"></i>`;
                            break;
                        case "image":
                            icon = `<i class="bx bx-image-alt mr-2"></i>`;
                            break;
                        case "video":
                            icon = `<i class="bx bx-video mr-2"></i>`;
                            break;
                        case "audio":
                            icon = `<i class="bx bx-headphone mr-2"></i>`;
                            break;
                    }
                } else if (typeDictionary.link.includes(row.type)) {
                    if (row.type == "youtube") {
                        icon = `<i class="bx bxl-youtube mr-2"></i>`;
                    } else {
                        icon = `<i class="bx bxs-book-content mr-2"></i>`;
                    }
                    link = data;
                } else if (row.type == "video_course") {
                    icon = `<i class="bx bx-play-circle mr-2"></i>`;
                }
                // Special case for video_course - show video preview button
                if (row.type === "video_course") {
                    let embedData = data;

                    // Fallback to first detail embed if attachment is empty but details already exist
                    if (
                        (!embedData || embedData.trim() === "") &&
                        row.video_course_details &&
                        row.video_course_details.length > 0
                    ) {
                        embedData = row.video_course_details[0].embedded_video;
                    }

                    if (embedData) {
                        // Has embed code - show preview button
                        return `<a href="javascript:void(0);" data-embed="${encodeURIComponent(embedData)}" class="preview-video-btn">
                            ${icon} Lihat Video
                        </a>`;
                    } else {
                        return `<span class="text-muted">Belum ada video</span>`;
                    }
                }
                return data
                    ? `<a href="${link}" target="_blank">${icon} Buka File Lampiran</a>`
                    : "-";
            },
        },
        {
            name: "is_share",
            data: "is_share",
            mRender: (data) => {
                return data ? "Iya" : "Tidak";
            },
        },
        {
            name: "description",
            data: "description",
            mRender: function (data) {
                return data || "-";
            },
        },
        {
            name: "hashid",
            data: "hashid",
            sortable: false,
            searchable: false,
            mRender: function (data, type, row) {
                var render = ``;

                // Add video course detail button for video_course type
                if (
                    row.type === "video_course" &&
                    userPermissions.includes("read-teaching-materials")
                ) {
                    render += `
                    <a href="${window.location.href}/${data}/video-course-detail" class="btn btn-sm btn-info waves-effect waves-light" data-toggle="ajax" title="Kelola Video Course">
                        <i class="bx bx-video"></i>
                    </a>
                `;
                }

                if (userPermissions.includes("update-teaching-materials")) {
                    render += `
                    <button class="btn btn-sm btn-primary waves-effect waves-light edit-btn" data-id="${data}"><i class="bx bx-edit-alt"></i></button>
                `;
                }

                if (userPermissions.includes("delete-teaching-materials")) {
                    render += `
                    <button class="btn btn-sm btn-danger waves-effect waves-light" data-toggle="delete" data-id="${data}"><i class="bx bx-trash"></i></button>
                `;
                }

                return render;
            },
        },
    ],
    function () {
        if ($(".edit-btn").length > 0) {
            $(".edit-btn").on("click", editBtnAction);
        }
        // Bind preview video button click
        bindPreviewVideoButtons();
    }
);

table.on("responsive-display", function () {
    if ($(".edit-btn").length > 0) {
        $(".edit-btn").on("click", editBtnAction);
    }
    // Bind preview video button click
    bindPreviewVideoButtons();
});

// Function to bind preview video button events
function bindPreviewVideoButtons() {
    $(".preview-video-btn").off("click").on("click", function () {
        const embedCode = decodeURIComponent($(this).data("embed"));
        showVideoPreviewModal(embedCode);
    });
}

// Function to show video preview modal
function showVideoPreviewModal(embedCode) {
    // Remove existing modal if any
    $("#videoPreviewModal").remove();

    // Decode HTML entities and detect iframe; wrap non-iframe URLs into iframe
    const decodedEmbed = $("<textarea/>").html(embedCode).text();
    const isIframe = decodedEmbed.trim().toLowerCase().startsWith("<iframe");
    const safeEmbed = isIframe
        ? decodedEmbed
        : `<div class="ratio ratio-16x9"><iframe src="${decodedEmbed}" frameborder="0" allowfullscreen style="width:100%; height:400px;"></iframe></div>`;

    // Create modal HTML
    const modalHtml = `
        <div class="modal fade" id="videoPreviewModal" tabindex="-1" aria-labelledby="videoPreviewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="videoPreviewModalLabel">Preview Video</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="embed-responsive embed-responsive-16by9">
                            ${safeEmbed}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Append modal to body and show
    $("body").append(modalHtml);

    // Make iframe responsive
    $("#videoPreviewModal iframe").css({
        "width": "100%",
        "height": "400px"
    });

    const modal = new bootstrap.Modal(document.getElementById("videoPreviewModal"));
    modal.show();

    // Clean up when modal is hidden
    $("#videoPreviewModal").on("hidden.bs.modal", function () {
        $(this).remove();
    });
}

$('#attachment-media').dropify();
var attachmentMedia = $('#attachment-media').data('dropify');


async function editBtnAction() {
    const res = await fetch(
        `${window.location.href}/${$(this).data("id")}/show`
    );
    const { data } = await res.json();
    $("#type").val(data.teaching_material.type).trigger("change");
    $("#name").val(data.teaching_material.name);
    // Set KI first and trigger change to filter KD options
    $("#core-competence").val(data.teaching_material.core_competence_id).trigger("change");
    // Then set KD value after filter is applied
    $("#basic-competence").val(data.teaching_material.basic_competence_id);
    const videoDetails = data.video_course_details || [];
    if (typeDictionary.link.includes(data.teaching_material.type)) {
        $("#attachment-link").val(data.teaching_material.attachment);
    } else if (data.teaching_material.type === "video_course") {
        // Load embed video into attachment-link field for video course
        let embedValue = data.teaching_material.attachment;
        if ((!embedValue || embedValue.trim() === "") && videoDetails.length > 0) {
            embedValue = videoDetails[0].embedded_video;
        }
        $("#attachment-link").val(embedValue || "");
        $("#attachment-media").val("");
    } else {
        // Set existing file for dropify
        const fileUrl = `${$("meta[name=base-url]").attr("content")}/storages/teaching-materials/${data.teaching_material.attachment}`;
        attachmentMedia.settings.defaultFile = fileUrl;
        attachmentMedia.destroy();
        attachmentMedia.init();
    }
    $("#description").html(data.teaching_material.description);
    $("#teaching-material-modal-title").html("Edit Bahan Ajar Baru");
    if (data.teaching_material.is_share == "1") {
        $("#share-material").prop("checked", true).trigger("change");
    } else {
        $("#share-material").prop("checked", false).trigger("change");
    }
    $("#teaching-material-form").attr(
        "action",
        `${window.location.href}/${$(this).data("id")}/update`
    );
    $("#myModal").modal("show");
}

$(".add-btn").on("click", function () {
    $("#teaching-material-modal-title").html("Tambah Bahan Ajar Baru");
    $("#teaching-material-form")[0].reset();
    $("#description").html("");
    $("#type").trigger("change");
    $("#teaching-material-form").attr("action", `${window.location.href}`);

    attachmentMedia.clearElement();

    $(".error-message").text("");
    $(".form-control").removeClass("is-invalid");
});

let isLoading = false

$("#myModal").on("hidden.bs.modal", function () {
    // Clear file input
    $(".error-message").text("");
    $(".form-control").removeClass("is-invalid");
    $("#attachment-media").val("");
    $('#upload-progress-info').addClass('opacity-0');
    attachmentMedia.clearElement();

    const xhr = $(this).data("xhrInstance");
    if (xhr && isLoading) {
        xhr.abort();
        $(this).removeData("xhrInstance");
        showToast("danger", "Upload dibatalkan.");
    }
});

// Custom form submit handler
$("#teaching-material-form").off("submit").on("submit", function (e) {
    e.preventDefault();

    const type = $("#type").val();
    const isFileType = typeDictionary.file.includes(type);
    const fileInput = $("#attachment-media")[0];

    const formData = new FormData();
    const $form = $(this);
    const $submitBtn = $form.find('button[type="submit"]');
    const originalBtnText = $submitBtn.html();
    const hasFile = isFileType && (fileInput.files.length > 0 || window.existingFile);

    formData.append("type", $("#type").val());
    formData.append("name", $("#name").val());
    formData.append("core_competence_id", $("#core-competence").val());
    formData.append("basic_competence_id", $("#basic-competence").val());
    formData.append("description", $("#description").val());
    formData.append("is_share", $("#share-material").is(":checked") ? "on" : "");

    if (fileInput.files.length > 0) {
        formData.append("attachment_item", fileInput.files[0], fileInput.files[0].name);
    } else if (!isFileType) {
        // For link types and video_course, send attachment_item from attachment-link field
        const linkValue = $("#attachment-link").val();
        if (linkValue) {
            formData.append("attachment_item", linkValue);
        }
    }

    $.ajax({
        url: $form.attr("action"),
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        timeout: 0,
        cache: false,
        headers: {
            "X-Requested-With": "XMLHttpRequest",
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        beforeSend: function () {
            $('#upload-progress-info').removeClass('opacity-0');
            $('#upload-percentage').text('0%');
            $('#upload-loaded').text('0 MB');
            $('#upload-total').text(hasFile ? `${(fileInput.files[0].size / (1024 * 1024)).toFixed(2)} MB` : '0 MB');
            $('#upload-status').text('Preparing...');

            $submitBtn.prop("disabled", true).html('Submitting...');
        },
        xhr: function () {
            var xhr = new window.XMLHttpRequest();
            var lastLoaded = 0;
            var lastTime = Date.now();

            xhr.upload.addEventListener("loadstart", function (e) {
                isLoading = true;
                lastTime = Date.now();
                $('#upload-status').text('Starting upload...');
                $('#upload-percentage').text('0%');
            }, false);

            xhr.upload.addEventListener("progress", function (e) {
                isLoading = true;
                if (e.lengthComputable) {
                    var percentComplete = (e.loaded / e.total) * 100;
                    var loadedMB = (e.loaded / (1024 * 1024)).toFixed(2);
                    var totalMB = (e.total / (1024 * 1024)).toFixed(2);

                    // Calculate upload speed
                    var now = Date.now();
                    var timeDiff = (now - lastTime) / 1000; // seconds
                    var bytesDiff = e.loaded - lastLoaded;
                    var speed = timeDiff > 0 ? (bytesDiff / timeDiff / 1024 / 1024).toFixed(2) : 0; // MB/s

                    lastLoaded = e.loaded;
                    lastTime = now;

                    $('#upload-status').text(speed > 0 ? `Uploading (${speed} MB/s)...` : 'Uploading...');
                    $('#upload-percentage').text(`${percentComplete.toFixed(0)}%`);
                    $('#upload-loaded').text(`${loadedMB} MB`);
                    $('#upload-total').text(`${totalMB} MB`);

                    // Log progress for debugging
                    console.log(`Upload progress: ${percentComplete.toFixed(1)}% (${loadedMB}/${totalMB} MB)`);
                }
            }, false);

            xhr.upload.addEventListener("load", function (e) {
                // Upload to server completed (data sent)
                $('#upload-status').text('Processing on server...');
                $('#upload-percentage').text('100%');
                console.log('Upload complete, waiting for server response...');
            }, false);

            xhr.upload.addEventListener("loadend", function (e) {
                isLoading = false;
                console.log('Upload loadend fired');
            }, false);

            xhr.upload.addEventListener("error", function (e) {
                isLoading = false;
                $('#upload-status').text('Upload failed!');
                console.error('Upload error:', e);
            }, false);

            xhr.upload.addEventListener("abort", function (e) {
                isLoading = false;
                $('#upload-status').text('Upload cancelled');
                console.log('Upload aborted');
            }, false);

            $("#myModal").data("xhrInstance", xhr);
            return xhr;
        },
        success: function (response) {
            isLoading = false
            $submitBtn.html('<i class="fa fa-check"></i> Success!');
            showToast(
                "success",
                response.message || "Berhasil menyimpan data"
            );

            $form[0].reset();
            $('#upload-progress-info').addClass('opacity-0');
            $("#myModal").modal("hide");
            $submitBtn.prop("disabled", false).html(originalBtnText);

            table.ajax.reload()
        },
        error: function (xhr) {
            isLoading = false
            const response = xhr.responseJSON;

            $('#upload-progress-info').addClass('opacity-0');
            $(".error-message").text("");
            $(".form-control").removeClass("is-invalid");

            if (xhr.status === 422) {
                const errors = response.errors;

                Object.keys(errors).forEach(function (field) {
                    const message = errors[field][0];

                    $(`[name="${field}"]`).addClass("is-invalid");
                    $(`.error-message[data-error="${field}"]`).text(message);
                });
            }
            else {
                showToast("danger", response?.message || "Terjadi kesalahan");
            }

            $submitBtn.prop("disabled", false).html(originalBtnText);
        },
    });

    return false;
});

$("#type").on("change", function () {
    const selectedType = $(this).val();
    const attachmentInput = $("#attachment-media");

    // Define file type restrictions based on selected type
    const fileTypeRestrictions = {
        file: {
            accept: '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar',
            allowedTypes: 'pdf doc docx xls xlsx ppt pptx txt zip rar'
        },
        image: {
            accept: '.jpg,.jpeg,.png,.gif,.bmp,.svg',
            allowedTypes: 'jpg jpeg png gif bmp svg'
        },
        video: {
            accept: '.mp4,.avi,.mov,.wmv,.flv,.mkv,.webm',
            allowedTypes: 'mp4 avi mov wmv flv mkv webm'
        },
        audio: {
            accept: '.mp3,.wav,.ogg,.m4a,.aac,.flac',
            allowedTypes: 'mp3 wav ogg m4a aac flac'
        }
    };

    if (typeDictionary.file.includes(selectedType)) {
        $(".attachment-media").removeClass("d-none");
        $(".attachment-link").addClass("d-none");
        $("#attachment-link").val("");

        // Set file type restrictions
        const restrictions = fileTypeRestrictions[selectedType];
        if (restrictions) {
            attachmentInput.attr('accept', restrictions.accept);
            attachmentInput.attr('data-allowed-file-types', restrictions.allowedTypes);
        }
        // Reset label and hide embed help
        $("#attachment-link-label").html('Lampiran <span class="text-danger">*</span>');
        $("#attachment-link").attr("placeholder", "Masukkan Tautan Lampiran");
        $("#embed-video-help").addClass("d-none");
    } else if (typeDictionary.link.includes(selectedType)) {
        $(".attachment-media").addClass("d-none");
        $("#attachment-media").val("");
        $(".attachment-link").removeClass("d-none");
        // Reset label and hide embed help
        $("#attachment-link-label").html('Lampiran <span class="text-danger">*</span>');
        $("#attachment-link").attr("placeholder", "Masukkan Tautan Lampiran");
        $("#embed-video-help").addClass("d-none");
    } else if (selectedType === "video_course") {
        // Show attachment-link field for embed video
        $(".attachment-media").addClass("d-none");
        $(".attachment-link").removeClass("d-none");
        $("#attachment-media").val("");
        // Update label and placeholder for embed video
        $("#attachment-link-label").html('Embed Video <span class="text-danger">*</span>');
        $("#attachment-link").attr("placeholder", "Paste kode embed video YouTube di sini, contoh: <iframe ...></iframe>");
        $("#embed-video-help").removeClass("d-none");
    } else {
        $(".attachment-media").addClass("d-none");
        $("#attachment-media").val("");
        $(".attachment-link").removeClass("d-none");
        // Reset label and hide embed help
        $("#attachment-link-label").html('Lampiran <span class="text-danger">*</span>');
        $("#attachment-link").attr("placeholder", "Masukkan Tautan Lampiran");
        $("#embed-video-help").addClass("d-none");
    }
});


// Filter Kompetensi Dasar (KD) berdasarkan Kompetensi Inti (KI) yang dipilih
$("#core-competence").on("change", function () {
    const selectedKI = $(this).val();
    const kdSelect = $("#basic-competence");

    // Reset KD selection
    kdSelect.val("");

    // Show/hide options based on selected KI
    kdSelect.find("option").each(function () {
        const optionKI = $(this).data("ki");

        // Always show the placeholder option
        if (!$(this).val()) {
            $(this).show();
            return;
        }

        // Show option if KI matches or no KI is selected (show all)
        if (!selectedKI || optionKI == selectedKI) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});

// Initialize KD filter on page load if KI is pre-selected
$(document).ready(function () {
    const selectedKI = $("#core-competence").val();
    if (selectedKI) {
        $("#core-competence").trigger("change");
    }
});


