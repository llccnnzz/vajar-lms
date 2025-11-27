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
                    link = `${window.location.href}/${data}/video-course-detail`;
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
    }
);

table.on("responsive-display", function () {
    if ($(".edit-btn").length > 0) {
        $(".edit-btn").on("click", editBtnAction);
    }
});

async function editBtnAction() {
    const res = await fetch(
        `${window.location.href}/${$(this).data("id")}/show`
    );
    const { data } = await res.json();
    $("#type").val(data.teaching_material.type).trigger("change");
    $("#name").val(data.teaching_material.name);
    $("#core-competence").val(data.teaching_material.core_competence_id);
    $("#basic-competence").val(data.teaching_material.basic_competence_id);
    if (typeDictionary.link.includes(data.teaching_material.type)) {
        $("#attachment-link").val(data.teaching_material.attachment);
    } else if (data.teaching_material.type === "video_course") {
        // Clear attachment fields for video course
        $("#attachment-link").val("");
        $("#attachment-media").val("");
    } else if (
        typeDictionary.file.includes(data.teaching_material.type) &&
        data.teaching_material.attachment
    ) {
        // Store existing file info for later use
        window.existingFile = data.teaching_material.attachment;
        window.existingFileSize = data.file_size || 0;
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
    window.existingFile = null;
    window.existingFileSize = null;
});

// Initialize FilePond
if (typeof pond === "undefined") {
    var pond = null;
}

// Helper function to get base teaching materials URL
function getTeachingMaterialsBaseUrl() {
    const formAction = $("#teaching-material-form").attr("action");
    // Remove /update or /{id}/update from the end
    return formAction.replace(/\/[^\/]+\/update$/, "").replace(/\/$/, "");
}

function initFilePond() {
    if (pond) {
        try {
            pond.destroy();
        } catch (e) {
            console.warn("FilePond destroy error:", e);
        }
        pond = null;
    }

    if (typeof FilePond === "undefined") {
        console.error("FilePond not loaded");
        return;
    }

    FilePond.registerPlugin(
        FilePondPluginFileValidateType,
        FilePondPluginFileValidateSize,
        FilePondPluginImagePreview
    );

    const inputElement = document.querySelector("#attachment-media");
    if (inputElement) {
        pond = FilePond.create(inputElement, {
            labelIdle:
                'Drag & Drop atau <span class="filepond--label-action">Browse</span>',
            labelFileProcessing: "Uploading",
            labelFileProcessingComplete: "Upload selesai",
            labelFileProcessingAborted: "Upload dibatalkan",
            labelFileProcessingError: "Error saat upload",
            labelTapToCancel: "tap untuk batal",
            labelTapToRetry: "tap untuk coba lagi",
            labelButtonRemoveItem: "Hapus",
            labelButtonAbortItemProcessing: "Batalkan",
            labelButtonRetryItemProcessing: "Coba lagi",
            maxFileSize: "10MB",
            credits: false,
            allowMultiple: false,
            instantUpload: true,
            allowProcess: true,
            server: {
                process: (
                    fieldName,
                    file,
                    metadata,
                    load,
                    error,
                    progress,
                    abort
                ) => {
                    const formData = new FormData();
                    formData.append("file", file);
                    formData.append("type", $("#type").val());

                    const request = new XMLHttpRequest();
                    const baseUrl = getTeachingMaterialsBaseUrl();
                    request.open("POST", baseUrl + "/upload-temp");

                    request.upload.onprogress = (e) => {
                        if (e.lengthComputable) {
                            progress(e.lengthComputable, e.loaded, e.total);
                        }
                    };

                    request.onload = function () {
                        if (request.status >= 200 && request.status < 300) {
                            const response = JSON.parse(request.responseText);
                            load(response.file_path);
                            showToast("success", "File berhasil diupload");
                        } else {
                            let errorMsg = "Upload gagal";
                            try {
                                const errorResponse = JSON.parse(
                                    request.responseText
                                );
                                errorMsg = errorResponse.message || errorMsg;
                            } catch (e) {
                                console.error(
                                    "Parse error response failed:",
                                    e
                                );
                            }
                            error(errorMsg);
                            showToast("danger", errorMsg);
                        }
                    };

                    request.onerror = () => {
                        const errorMsg = "Terjadi kesalahan saat upload";
                        error(errorMsg);
                        showToast("danger", errorMsg);
                    };

                    request.setRequestHeader(
                        "X-Requested-With",
                        "XMLHttpRequest"
                    );
                    request.setRequestHeader(
                        "X-CSRF-TOKEN",
                        $('meta[name="csrf-token"]').attr("content")
                    );
                    request.send(formData);

                    return {
                        abort: () => {
                            request.abort();
                            abort();
                        },
                    };
                },
                revert: (uniqueFileId, load, error) => {
                    const baseUrl = getTeachingMaterialsBaseUrl();
                    $.ajax({
                        url: baseUrl + "/delete-temp",
                        type: "POST",
                        data: { file_path: uniqueFileId },
                        headers: {
                            "X-Requested-With": "XMLHttpRequest",
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                                "content"
                            ),
                        },
                        success: function () {
                            load();
                            showToast("info", "File dihapus");
                        },
                        error: function () {
                            error("Gagal menghapus file");
                            showToast("warning", "Gagal menghapus file");
                        },
                    });
                },
            },
        });
    }
}

$("#myModal").on("shown.bs.modal", function () {
    initFilePond();

    // Load existing file if editing
    if (window.existingFile && pond) {
        const baseUrl = $("meta[name=base-url]").attr("content");
        const fileUrl = `${baseUrl}/storages/teaching-materials/${window.existingFile}`;

        pond.addFile(fileUrl, {
            type: "local",
            file: {
                name: window.existingFile,
                size: window.existingFileSize || 0,
            },
        })
            .then(function (file) {
                // Mark as already processed so it won't re-upload
                file.setMetadata("isExisting", true);
            })
            .catch(function (error) {
                console.warn("Could not load existing file:", error);
            });
    }
});

$("#myModal").on("hidden.bs.modal", function () {
    if (pond) {
        try {
            pond.removeFiles();
            pond.destroy();
            pond = null;
        } catch (e) {
            console.warn("Error cleaning FilePond:", e);
        }
    }
    window.existingFile = null;
    window.existingFileSize = null;
});

// Custom form submit handler
$("#teaching-material-form")
    .off("submit")
    .on("submit", function (e) {
        e.preventDefault();

        const hasFile = pond && pond.getFiles().length > 0;
        const type = $("#type").val();
        const isFileType = typeDictionary.file.includes(type);

        if (isFileType && !hasFile) {
            showToast("danger", "Mohon pilih file terlebih dahulu");
            return false;
        }

        const formData = new FormData();
        const $form = $(this);
        const $submitBtn = $form.find('button[type="submit"]');
        const originalBtnText = $submitBtn.html();

        formData.append("type", $("#type").val());
        formData.append("name", $("#name").val());
        formData.append("core_competence_id", $("#core-competence").val());
        formData.append("basic_competence_id", $("#basic-competence").val());
        formData.append("description", $("#description").val());
        formData.append(
            "is_share",
            $("#share-material").is(":checked") ? "on" : ""
        );

        if (hasFile) {
            const fileItem = pond.getFiles()[0];
            if (fileItem.status !== FilePond.FileStatus.PROCESSING_COMPLETE) {
                showToast("danger", "Mohon tunggu upload file selesai");
                return false;
            }
            formData.append("attachment_item", fileItem.serverId);
        } else if (!isFileType) {
            formData.append("attachment_item", $("#attachment-link").val());
        }

        $submitBtn
            .prop("disabled", true)
            .html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
            url: $form.attr("action"),
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
                $submitBtn.html('<i class="fa fa-check"></i> Success!');
                showToast(
                    "success",
                    response.message || "Berhasil menyimpan data"
                );

                setTimeout(function () {
                    $("#myModal").modal("hide");
                    $(".modal-backdrop").remove();
                    $("body").removeClass("modal-open").removeAttr("style");
                    $form[0].reset();
                    if (pond) pond.removeFiles();

                    // Reload DataTable
                    console.log("Table object:", table);
                    if (table) {
                        console.log("Reloading table...");
                        table.ajax.reload(function () {
                            console.log("Table reloaded successfully");
                        }, false);
                    } else {
                        console.error("Table object not found");
                    }

                    $submitBtn.prop("disabled", false).html(originalBtnText);
                }, 500);
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (let field in errors) {
                        showToast("danger", errors[field][0]);
                        break;
                    }
                } else {
                    showToast(
                        "danger",
                        xhr.responseJSON?.message || "Terjadi kesalahan"
                    );
                }
                $submitBtn.prop("disabled", false).html(originalBtnText);
            },
        });

        return false;
    });

$("#type").on("change", function () {
    if (typeDictionary.file.includes($(this).val())) {
        $(".attachment-media").removeClass("d-none");
        $(".attachment-link").addClass("d-none");
        $("#attachment-link").val("");
    } else if (typeDictionary.link.includes($(this).val())) {
        $(".attachment-media").addClass("d-none");
        if (pond) pond.removeFiles();
        $(".attachment-link").removeClass("d-none");
    } else if ($(this).val() === "video_course") {
        $(".attachment-media").addClass("d-none");
        $(".attachment-link").addClass("d-none");
        if (pond) pond.removeFiles();
        $("#attachment-link").val("");
    } else {
        $(".attachment-media").addClass("d-none");
        if (pond) pond.removeFiles();
        $(".attachment-link").removeClass("d-none");
    }
});
