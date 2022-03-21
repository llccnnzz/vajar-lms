if ($('#dataTable').length) {
    initDataTable('#dataTable',
        [{
                name: "hashid",
                data: "hashid",
                sortable: false,
                searchable: false,
                width: "5%",
                mRender: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                },
            },
            {
                name: 'number_of_meeting',
                data: 'number_of_meeting',
                sClass: 'nowrap-normal',
                mRender: function (data, type, row) {
                    return `Ke - ${data} - ${row.course.semester == 1 ? 'Semester Ganjil' : 'Semester Genap'}`
                }
            },
            {
                name: 'assignment_detail',
                data: 'assignment_detail',
                sortable: false,
                width: '60',
                sClass: 'nowrap text-center',
                mRender: function (data) {
                    var render = ``

                    $.each(data, (key, val) => {
                        render += `<p class="p-0 m-0">${val.basic_competence.core_competence.code}.${val.basic_competence.code}</p>`
                    })

                    return render
                }
            },
            {
                name: 'scheme',
                data: 'scheme',
                sClass: 'nowrap',
                mRender: function (data, type, row, meta) {
                    var render = ``,
                        scheme = ``

                    if (data == 'writing_test') {
                        scheme = 'Tes Tulis'
                    } else if (data == 'oral_test') {
                        scheme = 'Tes Lisan'
                    } else {
                        scheme = 'Tugas'
                    }

                    render = `
                        <span class="badge badge-soft-danger p-2">${scheme}</span>
                    `

                    return render
                }
            },
            {
                name: 'description',
                data: 'description',
                sClass: 'nowrap-normal'
            },
            {
                name: 'end_time',
                data: 'end_time',
                sClass: 'nowrap-normal',
                mRender: function (data, type, row) {
                    var render = ``

                    render += `
                        ${row.time}<br>
                        <span class="badge badge-soft-danger p-2"><strong><b>${row.sum_assessment}</b></strong>/${row.student_count} Siswa sudah mengerjakan.</span>
                    `

                    return render
                }
            },
            {
                name: 'id',
                data: 'hashid',
                sortable: false,
                width: '150px',
                sClass: 'text-center',
                mRender: function (data, type, row) {
                    var render = ``
                    if (userPermissions.includes('update-teacher-knowledge-assessment')) {
                        render += `<button class="btn btn-sm btn-success update-ratings" data-id="${data}"><i class="fa fa-pencil-alt"></i> Nilai</button> `
                    }

                    if (userPermissions.includes('update-teacher-knowledge-assessment')) {
                        render += `<button class="btn btn-sm btn-primary update-knowledge-assessment" data-id="${data}"><i class="fa fa-edit"></i></button> `
                    }

                    if (userPermissions.includes('delete-teacher-knowledge-assessment')) {
                        render += `<button class="btn btn-sm btn-danger" data-toggle="delete" data-id="${data}"><i class="fa fa-trash"></i></button> `
                    }

                    return render
                }
            }
        ],
        function () {
            // $('.update-ratings').unbind().on('click', async function (e) {
            //     e.preventDefault()

            //     swal.fire({
            //         title: 'Processing',
            //         html: 'Loading...',
            //         allowOutsideClick: false,
            //         didOpen: () => {
            //             swal.showLoading()
            //         }
            //     })

            //     var url = `${window.location.href}/${$(this).data('id')}/modal-rating`
            //     const res = await fetchModal(url)
            //     $('v-modal').html(res)
            //     swal.close()

            //     if ($('.js-choices').length) {
            //         new Choices('.js-choices', {
            //             duplicateItemsAllowed: false,
            //             position: 'bottom',
            //         })
            //     }

            //     $('#ratingTable').DataTable({
            //         responsive: true,
            //         paging: false
            //     })
            //     $('.dropify').dropify()
            //     $('.modal').modal('dispose')
            //     $('.modal').modal('show')
            //     setTimeout(function () {
            //         $('body').attr('style', 'overflow: hidden')
            //     }, 400)
            //     fileAct()
            //     mainAct()

            //     $('button[data-bs-dismiss="modal"]').click(function () {
            //         setTimeout(function () {
            //             $('body').removeAttr('style')
            //         }, 400)
            //     })

            //     $('.theory-score').unbind().on('change', function (e) {
            //         onChangeScore(e)
            //     })

            //     $('.process-score').unbind().on('change', function (e) {
            //         onChangeScore(e)
            //     })

            //     $('.result-score').unbind().on('change', function (e) {
            //         onChangeScore(e)
            //     })

            //     $('.rhetoric-score').unbind().on('change', function (e) {
            //         onChangeScore(e)
            //     })

            //     $('.feedback-score').unbind().on('change', function (e) {
            //         onChangeScore(e)
            //     })
            // })

            // $('.update-skill-assessment').unbind().on('click', async function (e) {
            //     e.preventDefault()

            //     swal.fire({
            //         title: 'Processing',
            //         html: 'Loading...',
            //         allowOutsideClick: false,
            //         didOpen: () => {
            //             swal.showLoading()
            //         }
            //     })

            //     var url = `${window.location.href}/${$(this).data('id')}/modal-update`
            //     const res = await fetchModal(url)
            //     $('v-modal').html(res)
            //     swal.close()

            //     if ($('.js-choices').length) {
            //         new Choices('.js-choices', {
            //             duplicateItemsAllowed: false,
            //             position: 'bottom',
            //         })
            //     }

            //     $('.dropify').dropify()
            //     $('.modal').modal('dispose')
            //     $('.modal').modal('show')
            //     setTimeout(function () {
            //         $('body').attr('style', 'padding-right: 21px')
            //     }, 400)
            //     fileAct()
            //     mainAct()

            //     $('button[data-bs-dismiss="modal"]').click(function () {
            //         setTimeout(function () {
            //             $('body').removeAttr('style')
            //         }, 400)
            //     })

            //     $('.delete-instruksi').unbind().on('click', function (e) {
            //         e.preventDefault()

            //         swal.fire({
            //             title: 'Delete?',
            //             icon: 'question',
            //             text: 'Data yang dihapus tidak dapat dikembalikan',
            //             showConfirmButton: true,
            //             showCancelButton: true,
            //             confirmButtonText: 'Delete',
            //             cancelButtonText: 'Batal'
            //         }).then(async res => {
            //             if (res.isConfirmed) {
            //                 swal.fire({
            //                     title: 'Processing',
            //                     html: 'Loading...',
            //                     allowOutsideClick: false,
            //                     didOpen: () => {
            //                         swal.showLoading()
            //                     }
            //                 })

            //                 var res = await deleteInstruksi($(this).data('id'))

            //                 if (res.status == 200) {
            //                     $(`#${$(this).data('id')}`).remove()

            //                     if ($('.delete-instruksi').length == 0) {
            //                         $('#tableContent').remove()
            //                     }
            //                 } else {
            //                     showToast('warning', res.response.message)
            //                 }

            //                 swal.close()
            //             }
            //         })
            //     })
            // })
        }
    )
}