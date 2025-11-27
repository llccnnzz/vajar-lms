function renderDataTable() {
    initDataTable('#dataTable', [{
            name: 'hashid',
            data: 'hashid',
            width: '5%',
            sortable: false,
            searchable: false,
            mRender: function (data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            },
        },
        {
            name: 'identity_number',
            data: 'identity_number',
        },
        {
            name: 'student_name',
            data: 'student_name'
        },
        {
            name: 'gender',
            data: 'gender',
        },
        {
            name: 'birthday',
            data: 'birthday',
        },
        {
            name: 'status',
            data: 'status',
            mRender: function (data, type, row) {
                return `<div class="badge badge-soft-${data == true ? 'success' : 'danger'} font-size-12">${data == true ? 'Aktif' : 'Tidak Aktif'}</div>`;
            }
        },
        {
            name: 'score',
            data: 'score',
        },
    ])
}
$(function () {
    $('#year').change(function () {
        let studyYear = $(this).val()
        let semester = $('#semester').val()
        let classGroup = $('#class_group').val()
        if (studyYear != '' && semester != '' && classGroup != '') {
            getCourse(classGroup, studyYear, semester)
        }
    })

    $('#semester').change(function () {
        let semester = $(this).val()
        let studyYear = $('#year').val()
        let classGroup = $('#class_group').val()

        if (studyYear != '' && semester != '' && classGroup != '') {
            getCourse(classGroup, studyYear, semester)
        }
    })

    $('#class_group').change(function () {
        let classGroup = $(this).val()
        let studyYear = $('#year').val()
        let semester = $('#semester').val()

        if (studyYear != '' && semester != '' && classGroup != '') {
            getCourse(classGroup, studyYear, semester)
        }
    })
    $('#course').change(function () {
        let course = $(this).val()
        let studyYear = $('#year').val()
        let semester = $('#semester').val()
        let classGroup = $('#class_group').val()

        if (studyYear != '' && semester != '' && classGroup != '' && course != '') {
            getSemesterAssesment(course, studyYear, semester)
        }
    })
})

function getCourse(classGroup, studyYear, semester) {
    fetch(`${window.location.href}/getCourse?periode=${studyYear}&semester=${semester}&classGroup=${classGroup}`)
        .then(res => res.json())
        .then(res => {
            let render = `<option value="">Pilih Pelajaran</option>`

            res.data.forEach(data => {
                render += `<option value="${data.hashid}">${data.subject.name}</option>`
            })

            $('#course').html(render)
        })
}

function getSemesterAssesment(course, studyYear, semester) {
    let url = `${window.location.href}/getData?periode=${studyYear}&semester=${semester}&course=${course}`;
    fetch(url)
        .then(res => res.json())
        .then(res => {
            if (res.data.length > 0) {
                $('.no-data').addClass('d-none');
                $('.data').removeClass('d-none');
                $('#dataTable').DataTable().destroy();
                $('#dataTable').data('url', url);
                renderDataTable();
            } else {
                $('.no-data').removeClass('d-none');
                $('.data').addClass('d-none');
            }
        })
}
// Export Excel - Show Modal with Course List
$(document).on('click', '.btn-export-excel', function (e) {
    e.preventDefault();
    e.stopPropagation();
    
    let classGroup = $('#class_group').val();
    let periode = $('#year').val();
    let semester = $('#semester').val();
    
    // Validate filters are selected
    if (!classGroup || !periode || !semester) {
        Swal.fire({
            icon: 'warning',
            title: 'Filter Belum Lengkap',
            text: 'Silakan pilih Tahun Ajaran, Semester, dan Kelas terlebih dahulu!',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    // Set modal for Excel export
    $('#modal-type').val('excel');
    $('#modal-periode').val(periode);
    $('#modal-semester').val(semester);
    
    // Update modal UI for Excel
    $('#modal-icon').removeClass('mdi-file-pdf').addClass('mdi-file-excel');
    $('#modal-title-text').text('Pilih Mata Pelajaran untuk Export Excel');
    $('#modal-info-text').text('Pilih satu atau lebih mata pelajaran. Setiap mata pelajaran akan menjadi sheet terpisah dalam file Excel.');
    $('#btn-icon').removeClass('mdi-file-pdf').addClass('mdi-file-excel');
    $('#btn-text').text('Export Excel');
    
    // Load courses and show modal
    loadCoursesToModal(classGroup, periode, semester);
    
    return false;
});

/**
 * Load available courses - Simple fetch
 */
function loadCoursesToModal(classGroup, periode, semester) {
    $('#courseList').html('<p class="text-center"><i class="fa fa-spinner fa-spin"></i> Memuat...</p>');
    $('#selectAllCourses').prop('checked', false);
    
    fetch(`${window.location.href}/getAvailableCourses?classGroup=${classGroup}&periode=${periode}&semester=${semester}`)
        .then(res => res.json())
        .then(res => {
            if (res.status === 'success' && res.data.length > 0) {
                let html = '';
                res.data.forEach(course => {
                    html += `
                        <div class="form-check mb-2">
                            <input class="form-check-input course-checkbox" 
                                   type="checkbox" 
                                   name="courses[]"
                                   value="${course.hashid}" 
                                   id="course-${course.id}">
                            <label class="form-check-label" for="course-${course.id}">
                                ${course.subject.name}
                            </label>
                        </div>
                    `;
                });
                $('#courseList').html(html);
                $('#exportModal').modal('show');
            } else {
                $('#courseList').html('<p class="text-warning text-center">Tidak ada mata pelajaran tersedia</p>');
                $('#exportModal').modal('show');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal Memuat Data',
                text: 'Terjadi kesalahan saat memuat mata pelajaran.',
                confirmButtonText: 'OK'
            });
        });
}

// Select All Checkbox
$('#selectAllCourses').on('change', function() {
    $('.course-checkbox').prop('checked', $(this).is(':checked'));
});

// Update "Select All" when individual checkbox changes
$(document).on('change', '.course-checkbox', function() {
    let total = $('.course-checkbox').length;
    let checked = $('.course-checkbox:checked').length;
    $('#selectAllCourses').prop('checked', total === checked);
});

// Form Submit Validation
$('#formExportMultiple').on('submit', function(e) {
    let selectedCourses = $('.course-checkbox:checked').length;
    
    if (selectedCourses === 0) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Belum Ada yang Dipilih',
            text: 'Silakan pilih minimal 1 mata pelajaran!',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    // Let form submit normally
    $('#exportModal').modal('hide');
    return true;
});
// Export PDF - Show Modal with Course List (Multiple)
$(document).on('click', '.btn-export-pdf', function (e) {
    e.preventDefault();
    e.stopPropagation();
    
    let classGroup = $('#class_group').val();
    let periode = $('#year').val();
    let semester = $('#semester').val();
    
    // Validate filters are selected
    if (!classGroup || !periode || !semester) {
        Swal.fire({
            icon: 'warning',
            title: 'Filter Belum Lengkap',
            text: 'Silakan pilih Tahun Ajaran, Semester, dan Kelas terlebih dahulu!',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    // Set modal for PDF export
    $('#modal-type').val('pdf');
    $('#modal-periode').val(periode);
    $('#modal-semester').val(semester);
    
    // Update modal UI for PDF
    $('#modal-icon').removeClass('mdi-file-excel').addClass('mdi-file-pdf');
    $('#modal-title-text').text('Pilih Mata Pelajaran untuk Export PDF');
    $('#modal-info-text').text('Pilih satu atau lebih mata pelajaran. Setiap mata pelajaran akan menjadi halaman terpisah dalam file PDF.');
    $('#btn-icon').removeClass('mdi-file-excel').addClass('mdi-file-pdf');
    $('#btn-text').text('Export PDF');
    
    // Load courses and show modal
    loadCoursesToModal(classGroup, periode, semester);
    
    return false;
});
