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
            loadView(classGroup, course, studyYear, semester)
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

async function loadView(classGroup, course, studyYear, semester)
{
    swal.fire({
        title: "Processing",
        html: "Please Wait...",
        allowOutsideClick: false,
        didOpen: () => {
            swal.showLoading();
        },
    });

    var url = `${window.location.href}/${classGroup}/${course}/${studyYear}/${semester}/getData`
    const res = await fetch(url, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })

    swal.close()
    if(await res.status == 200){
        var text = await res.text()
        $('.no-data').addClass('d-none')
        $('#viewData').removeClass('d-none')
        $('#viewData').html(text)
    } else {
        if(await res.status == 401){
            window.location.reload()
        } else {
            var response = await res.json()
            showToast('warning', response.message)
        }
    }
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
    $('#modal-classGroup').val(classGroup);
    $('#modal-year').val(periode);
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
    $('#modal-classGroup').val(classGroup);
    $('#modal-year').val(periode);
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