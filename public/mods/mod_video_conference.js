if (typeof datepicker == "undefined") {
    let datepicker = null;
}

datepicker = flatpickr("#start-time", {
    enableTime: !0,
    defaultDate: new Date(),
    dateFormat: "d-m-Y H:i",
});

if (typeof table == "undefined") {
    let table = null;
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
            name: "code",
            data: "code",
        },
        {
            name: "members",
            data: "members",
        },
        {
            name: "start_time",
            data: "start_time",
        },
        {
            name: "end_time",
            data: "end_time",
        },
        {
            name: "hashid",
            data: "hashid",
            sortable: false,
            searchable: false,
            mRender: function (data) {
                var render = ``;

                if (userPermissions.includes("join-video-conference")) {
                    render += `
                    <a href="${window.location.href}/${data}/conference-room" data-toggle="ajax" class="btn btn-sm btn-success waves-effect waves-light edit-btn" data-id="${data}"><i class="bx bx-play"></i></a>
                `;
                }

                if (userPermissions.includes("update-video-conference")) {
                    render += `
                    <button class="btn btn-sm btn-primary waves-effect waves-light edit-btn" data-id="${data}"><i class="bx bx-edit-alt"></i></button>
                `;
                }

                if (userPermissions.includes("delete-video-conference")) {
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

async function editBtnAction() {
    const res = await fetch(`${window.location.href}/${$(this).data("id")}`);
    const data = await res.json();
    datepicker.setDate(data.data.start_time, true, "Y-m-d H:i");
    $("#name").val(data.data.name);
    $("#video-conference-modal-title").html("Edit Video Conference");
    $("#video-conference-form").attr(
        "action",
        `${window.location.href}/${$(this).data("id")}`
    );
    $("#myModal").modal("show");
}

$(".add-btn").on("click", function () {
    $("#video-conference-modal-title").html("Buat Video Conference");
    $("#video-conference-form").attr("action", `${window.location.href}`);
    $("#video-conference-form")[0].reset();
    datepicker.setDate(Date.now(), true);
});
