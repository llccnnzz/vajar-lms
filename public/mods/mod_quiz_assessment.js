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
                name: 'name',
                data: 'name',
                sClass: 'nowrap',
                mRender: function (data, type, row, meta) {
                    var render = ``

                    render = `
                        <strong>${data}</strong><br>
                        <i class="text-muted small">${row.identity_number}</i>
                    `

                    return render
                }
            },
            {
                name: 'birthdate',
                data: 'birthdate',
                sClass: 'nowrap',
                mRender: function (data, type, row) {
                    return row.ttl
                }
            },
            {
                name: 'gender',
                data: 'gender',
                sClass: 'nowrap',
                mRender: function (data) {
                    var render = ``

                    if (data == 'male') {
                        render += 'Laki - laki'
                    } else {
                        render += 'Perempuan'
                    }

                    return render
                }
            },
            {
                name: null,
                data: null,
                sClass: 'nowrap',
                mRender: function (data, type, row) {
                    return `<input type="number" class="form-control edit-nilai" placeholder="0" data-hashid="${row.hashid}" data-id="#${row.hashid}" value="${row.quiz_assessment && row.quiz_assessment.length > 0 ? row.quiz_assessment[0].score : ''}">`
                }
            },
            {
                name: null,
                data: null,
                sClass: 'nowrap',
                mRender: function (data, type, row) {
                    return `<span id="${row.hashid}">${row.quiz_assessment && row.quiz_assessment.length > 0 ? row.quiz_assessment[0].score : '0'}</span>`
                }
            }
        ],
        () => {
            var timeout
            $('#alert-unsaved').hide()
            $('#alert-saved').hide()
            $('#alert-unsaved').removeClass('d-none')
            $('#alert-saved').removeClass('d-none')

            $('.edit-nilai').keyup(function () {
                var target = $(this).data('id')
                $(target).html($(this).val() == '' ? 0 : $(this).val())
                $('#alert-unsaved').show('fade')
                $('#alert-saved').hide()

                clearTimeout(timeout)
                timeout = setTimeout(() => {
                    fetch(`${window.location.href}/store-or-update`, {
                        method: 'post',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData()
                    }).then(res => {
                        $('#alert-unsaved').hide('fade')
                        if (res.status == 200) {
                            $('#alert-saved').show('fade')

                            setTimeout(() => {
                                $('#alert-saved').hide('fade')
                            }, 3000)
                        } else {
                            swal.fire({
                                title: 'Peringatan!',
                                icon: 'warning',
                                text: 'Opps! terjadi kesalahan saat menyimpan data'
                            })
                        }
                    })
                }, 5000)
            })
        }
    )
}

function formData() {
    var fd = new FormData()
    $.each($('.edit-nilai'), (key, val) => {
        fd.append('student_id[]', $(val).data('hashid'))
        fd.append('score[]', $(val).val())
    })

    return fd
}

// Load quizzes when modal is shown
$('#calculateModal').on('show.bs.modal', function() {
    const listContainer = $('#quizList');
    listContainer.empty();
    
    if (typeof availableQuizzes === 'undefined' || availableQuizzes.length === 0) {
        listContainer.html('<div class="text-center text-muted py-3">Tidak ada quiz tersedia</div>');
    } else {
        availableQuizzes.forEach(quiz => {
            const checkboxHtml = `
                <div class="form-check mb-2">
                    <input class="form-check-input quiz-checkbox" type="checkbox" value="${quiz.id}" id="quiz_${quiz.id}">
                    <label class="form-check-label" for="quiz_${quiz.id}">
                        <strong>${quiz.title}</strong>
                    </label>
                </div>
            `;
            listContainer.append(checkboxHtml);
        });
    }
});

// Select all quizzes
$('#selectAllQuizzes').on('click', function() {
    $('.quiz-checkbox').prop('checked', true);
});

// Deselect all quizzes
$('#deselectAllQuizzes').on('click', function() {
    $('.quiz-checkbox').prop('checked', false);
});

// Calculate button handler
$('#calculateBtn').on('click', function() {
    const selectedQuizzes = $('.quiz-checkbox:checked').map(function() {
        return parseInt($(this).val());
    }).get();
    
    if (selectedQuizzes.length === 0) {
        Swal.fire({
            title: 'Peringatan!',
            icon: 'warning',
            text: 'Silakan pilih minimal satu quiz'
        });
        return;
    }
    
    const btn = $(this);
    const originalText = btn.html();
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menghitung...');
    
    // Calculate averages for each student locally
    const studentScores = {};
    
    if (typeof quizAttemptsData !== 'undefined') {
        quizAttemptsData.forEach(studentData => {
            const studentId = studentData.student_id;
            const relevantAttempts = studentData.attempts.filter(attempt => 
                selectedQuizzes.includes(attempt.quiz_id)
            );
            
            if (relevantAttempts.length > 0) {
                const avgScore = relevantAttempts.reduce((sum, att) => sum + parseFloat(att.percentage), 0) / relevantAttempts.length;
                studentScores[studentId] = Math.round(avgScore * 100) / 100;
            }
        });
    }
    
    // Update the input fields
    let updatedCount = 0;
    $('.edit-nilai').each(function() {
        const studentHashId = $(this).data('hashid');
        // Find matching student in the table data
        const tableData = $('#dataTable').DataTable().rows().data();
        for (let i = 0; i < tableData.length; i++) {
            const row = tableData[i];
            if (row.hashid === studentHashId && studentScores[row.id]) {
                $(this).val(studentScores[row.id]);
                $(this).trigger('keyup'); // Trigger auto-save
                updatedCount++;
                break;
            }
        }
    });
    
    btn.prop('disabled', false).html(originalText);
    $('#calculateModal').modal('hide');
    
    Swal.fire({
        title: 'Berhasil!',
        icon: 'success',
        text: `Berhasil menghitung nilai untuk ${updatedCount} siswa. Data akan tersimpan otomatis.`,
        timer: 2000
    });
});

