$(function(){
    $('#year').unbind().on('change', function(e){
        var year = $('#year').val(),
            month = $('#month').val(),
            classGroup = $('#class_group').val()

        if(year != '' && month != '' && classGroup != ''){
            loadView(year, month, classGroup)
        }
    })

    $('#month').unbind().on('change', function(e){
        var year = $('#year').val(),
            month = $('#month').val(),
            classGroup = $('#class_group').val()

        if(year != '' && month != '' && classGroup != ''){
            loadView(year, month, classGroup)
        }
    })

    $('#class_group').unbind().on('change', function(e){
        var year = $('#year').val(),
            month = $('#month').val(),
            classGroup = $('#class_group').val()

        if(year != '' && month != '' && classGroup != ''){
            loadView(year, month, classGroup)
        }
    })
})

async function loadView(year, month, classGroup)
{
    swal.fire({
        title: "Processing",
        html: "Please Wait...",
        allowOutsideClick: false,
        didOpen: () => {
            swal.showLoading();
        },
    });

    var url = `${window.location.href}/${year}/${month}/${classGroup}/getData`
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

// Export Excel - Show Modal with Class Group List
$(document).on('click', '.btn-export-excel', function (e) {
    e.preventDefault();
    e.stopPropagation();
    
    let year = $('#year').val();
    let month = $('#month').val();
    
    // Validate filters are selected
    if (!year || !month) {
        Swal.fire({
            icon: 'warning',
            title: 'Filter Belum Lengkap',
            text: 'Silakan pilih Tahun Ajaran dan Bulan terlebih dahulu!',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    // Set modal for Excel export
    $('#modal-type').val('excel');
    $('#modal-year').val(year);
    $('#modal-month').val(month);
    
    // Update modal UI for Excel
    $('#modal-icon').removeClass('mdi-file-pdf').addClass('mdi-file-excel');
    $('#modal-title-text').text('Pilih Kelas untuk Export Excel');
    $('#modal-info-text').text('Pilih satu atau lebih kelas. Setiap kelas akan menjadi sheet terpisah dalam file Excel.');
    $('#btn-icon').removeClass('mdi-file-pdf').addClass('mdi-file-excel');
    $('#btn-text').text('Export Excel');
    
    // Load class groups and show modal
    loadClassGroupsToModal(year, month);
    
    return false;
});

// Export PDF - Show Modal with Class Group List (Multiple)
$(document).on('click', '.btn-export-pdf', function (e) {
    e.preventDefault();
    e.stopPropagation();
    
    let year = $('#year').val();
    let month = $('#month').val();
    
    // Validate filters are selected
    if (!year || !month) {
        Swal.fire({
            icon: 'warning',
            title: 'Filter Belum Lengkap',
            text: 'Silakan pilih Tahun Ajaran dan Bulan terlebih dahulu!',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    // Set modal for PDF export
    $('#modal-type').val('pdf');
    $('#modal-year').val(year);
    $('#modal-month').val(month);
    
    // Update modal UI for PDF
    $('#modal-icon').removeClass('mdi-file-excel').addClass('mdi-file-pdf');
    $('#modal-title-text').text('Pilih Kelas untuk Export PDF');
    $('#modal-info-text').text('Pilih satu atau lebih kelas. Setiap kelas akan menjadi halaman terpisah dalam file PDF.');
    $('#btn-icon').removeClass('mdi-file-excel').addClass('mdi-file-pdf');
    $('#btn-text').text('Export PDF');
    
    // Load class groups and show modal
    loadClassGroupsToModal(year, month);
    
    return false;
});

/**
 * Load available class groups
 */
function loadClassGroupsToModal(year, month) {
    $('#classGroupList').html('<p class="text-center"><i class="fa fa-spinner fa-spin"></i> Memuat...</p>');
    $('#selectAllClassGroups').prop('checked', false);
    
    fetch(`${window.location.href}/getAvailableClassGroups?year=${year}&month=${month}`)
        .then(res => res.json())
        .then(res => {
            if (res.status === 'success' && res.data.length > 0) {
                let html = '';
                res.data.forEach(classGroup => {
                    html += `
                        <div class="form-check mb-2">
                            <input class="form-check-input classgroup-checkbox" 
                                   type="checkbox" 
                                   name="classGroups[]"
                                   value="${classGroup.hashid}" 
                                   id="classgroup-${classGroup.id}">
                            <label class="form-check-label" for="classgroup-${classGroup.id}">
                                (${classGroup.degree.degree}) ${classGroup.name}
                            </label>
                        </div>
                    `;
                });
                $('#classGroupList').html(html);
                $('#exportModal').modal('show');
            } else {
                $('#classGroupList').html('<p class="text-warning text-center">Tidak ada kelas tersedia</p>');
                $('#exportModal').modal('show');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal Memuat Data',
                text: 'Terjadi kesalahan saat memuat kelas.',
                confirmButtonText: 'OK'
            });
        });
}

// Select All Checkbox
$('#selectAllClassGroups').on('change', function() {
    $('.classgroup-checkbox').prop('checked', $(this).is(':checked'));
});

// Update "Select All" when individual checkbox changes
$(document).on('change', '.classgroup-checkbox', function() {
    let total = $('.classgroup-checkbox').length;
    let checked = $('.classgroup-checkbox:checked').length;
    $('#selectAllClassGroups').prop('checked', total === checked);
});

// Form Submit Validation
$('#formExportMultiple').on('submit', function(e) {
    let selectedClassGroups = $('.classgroup-checkbox:checked').length;
    
    if (selectedClassGroups === 0) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Belum Ada yang Dipilih',
            text: 'Silakan pilih minimal 1 kelas!',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    // Let form submit normally
    $('#exportModal').modal('hide');
    return true;
});