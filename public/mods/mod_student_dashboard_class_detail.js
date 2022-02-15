if (typeof table == "undefined") {
    let table = null;
}

$.each($('.dataTable'), function (i, e) {
    // console.log($(e).attr('id'))
    table = initDataTable(
        $(e),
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
                name: "scheme",
                data: "scheme",
                mRender: function (data, i, row) {
                    let render = ``;
                    switch(data) {
                        case "writing_test":
                            render = `<span class="badge bg-danger">Tes Tulis</span> <span class="badge bg-success">PH-${row.day_assessment}</span>`
                        break;
                        case "oral_test":
                            render = `<span class="badge bg-danger">Tes Lisan</span> <span class="badge bg-success">PH-${row.day_assessment}</span>`
                        break;
                        case "assignment":
                            render = `<span class="badge bg-danger">Penugasan</span> <span class="badge bg-success">PH-${row.day_assessment}</span>`
                        break;
                        case "practice":
                            render = `<span class="badge bg-danger">Praktek</span> <span class="badge bg-success">PH-${row.day_assessment}</span>`
                        break;
                        case "product":
                            render = `<span class="badge bg-danger">Produk</span> <span class="badge bg-success">PH-${row.day_assessment}</span>`
                        break;
                    }

                    return render;
                }
            },
            {
                name: "time",
                data: "time",
            },
            // {
            //     name: "attachment",
            //     data: "attachment",
            //     mRender: function (data, r, row) {
            //         let link = "#";
            //         let icon = "";
            //         if (typeDictionary.file.includes(row.type)) {
            //             // prettier-ignore
            //             link = `${$("meta[name=base-url]").attr("content")}/storages/teaching-materials/${data}`;
            //             switch (row.type) {
            //                 case "file":
            //                     icon = `<i class="bx bx-file-blank mr-2"></i>`;
            //                     break;
            //                 case "image":
            //                     icon = `<i class="bx bx-image-alt mr-2"></i>`;
            //                     break;
            //                 case "video":
            //                     icon = `<i class="bx bx-video mr-2"></i>`;
            //                     break;
            //                 case "audio":
            //                     icon = `<i class="bx bx-headphones mr-2"></i>`;
            //                     break;
            //             }
            //         } else {
            //             if (row.type == "youtube") {
            //                 icon = `<i class="bx bxl-youtube mr-2"></i>`;
            //             } else {
            //                 icon = `<i class="bx bxs-book-content mr-2"></i>`;
            //             }
            //             link = data;
            //         }
            //         return data
            //             ? `<a href="${link}" target="_blank">${icon} Buka File Lampiran</a>`
            //             : "-";
            //     },
            // },
            // {
            //     name: "is_share",
            //     data: "is_share",
            //     mRender: (data) => {
            //         return data ? "Iya" : "Tidak";
            //     },
            // },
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
                mRender: function (data) {
                    var render = ``;
    
                    // if (userPermissions.includes("update-teaching-materials")) {
                    //     render += `
                    //     <button class="btn btn-sm btn-primary waves-effect waves-light edit-btn" data-id="${data}"><i class="bx bx-edit-alt"></i></button>
                    // `;
                    // }
    
                    // if (userPermissions.includes("delete-teaching-materials")) {
                    //     render += `
                    //     <button class="btn btn-sm btn-danger waves-effect waves-light" data-toggle="delete" data-id="${data}"><i class="bx bx-trash"></i></button>
                    // `;
                    // }
    
                    return render;
                },
            },
        ],
        // function () {
        //     if ($(".edit-btn").length > 0) {
        //         $(".edit-btn").on("click", editBtnAction);
        //     }
        // }
    );

})