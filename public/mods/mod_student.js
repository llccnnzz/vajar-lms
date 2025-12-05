if($('#dataTable').length){
    initDataTable('#dataTable', [
        {
            name: 'hashid',
            data: 'hashid',
            sortable: false,
            searchable: false,
            mRender: function (data, type, row) {
                return `
                    <td>
                        <div class="form-check font-size-16">
                            <input type="checkbox" class="form-check-input bulk-delete" value="${data}">
                            <label class="form-check-label"></label>
                        </div>
                    </td>`
            }
        },
        {
            name: 'name',
            data: 'name',
            mRender: function(data, type, row){
                var render = `
                    <strong>${data}</strong><br>
                    <i class="text-muted small">${row.identity_number}</i>
                `

                return render
            }
        },
        {
            name: 'email',
            data: 'email'
        },
        {
            name: 'status',
            data: 'status',
            mRender: function(data, type, row){
                var render = ``

                if(data == 1){
                    render += `<span class="badge badge-soft-success">Aktif</span>`
                } else {
                    render += `<span class="badge badge-soft-danger">Tidak Aktif</span>`
                }

                if(userPermissions.includes('update-student')){
                    render += `
                        <i class="fa fa-pencil-alt p-2" onclick="updateStatus('${row.hashid}')"></i>
                    `
                }

                return render
            }
        },
        {
            name: 'uid',
            data: 'uid',
            sortable: false,
            sClass: 'text-center',
            mRender: function(data, type, row){
                if(data){
                    return `<span class="badge badge-soft-success"><i class="mdi mdi-check-circle"></i> Tersedia</span>`
                } else {
                    if(userPermissions.includes('update-student')){
                        return `<button class="btn btn-sm btn-primary" onclick="openRfidModal('${row.hashid}', '${row.name}')" title="Tambah RFID"><i class="mdi mdi-card-plus"></i> Tambah RFID</button>`
                    } else {
                        return `<span class="badge badge-soft-warning"><i class="mdi mdi-alert-circle"></i> Belum Terdaftar</span>`
                    }
                }
            }
        },
        {
            name: 'hashid',
            data: 'hashid',
            width: '150',
            sortable: false,
            searchable: false,
            sClass: 'text-center',
            sortable: false,
            mRender: function(data){
                var render = ``

                render += `<button class="btn btn-outline-info btn-sm mx-1" data-toggle="ajax" data-target="${$('meta[name="base-url"]').attr('content')}/administrator/student/${data}/detail"><i class="fa fa-eye"></i></button>`
                if(userPermissions.includes('update-student')){
                    render += `<button class="btn btn-outline-primary btn-sm mx-1" data-toggle="edit" data-id="${data}"><i class="fa fa-edit"></i></button>`
                }

                if(userPermissions.includes('delete-student')){
                    render += `<button class="btn btn-outline-danger btn-sm mx-1" data-toggle="delete" data-id="${data}"><i class="fa fa-trash"></i></button>`
                }

                return render
            }
        }
    ])
}

async function updateStatus(id){
    swal.fire({
        title: 'Processing',
        html: 'Please Wait...',
        allowEscapekey: false,
        allowOutsideClick: false,
        didOpen: () => {
            swal.showLoading()
        }
    })

    let res = await fetch(`${window.location.href}/${id}/updateStatus`)

    swal.close()
    if(await res.status == 200){
        tableDataTable.ajax.reload()
        var message = await res.json()
        showToast('success', message.message)
    } else {
        showToast('warning', 'Opps! terjadi kesalahan')
    }
}

if(typeof drEvent === 'undefined'){
    let drEvent = null
}

drEvent = $('#input-file-now').dropify();

// RFID Modal Functions
if (typeof currentStudentHashid === 'undefined') {
    var currentStudentHashid = null;
}
if (typeof typingTimer === 'undefined') {
    var typingTimer;
}

function openRfidModal(hashid, studentName) {
    currentStudentHashid = hashid;
    $('#rfidModalLabel').html(`<i class="mdi mdi-card-account-details me-2"></i>Tambah Kartu Siswa - ${studentName}`);
    $('#rfidModal').modal('show');
}

if (typeof tableDataTable !== 'undefined') {
    $('#rfidModal').on('shown.bs.modal', function () {
        $('#modalUidInput').val('').focus();
    });

    // Handle scanner input in modal
    $('#modalUidInput').on('input', function() {
        const uid = $(this).val().trim();
        
        if (uid.length > 0) {
            clearTimeout(typingTimer);
            
            typingTimer = setTimeout(function() {
                $('#rfidModal').modal('hide');
                saveRfidFromIndex(uid);
            }, 500);
        }
    });
}

async function saveRfidFromIndex(uid) {
    if (!currentStudentHashid || !uid) {
        showToast('danger', 'Data tidak valid');
        return;
    }
    
    Swal.fire({
        title: 'Menyimpan...',
        html: 'Mohon tunggu',
        allowEscapeKey: false,
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: `${$('meta[name="base-url"]').attr('content')}/administrator/student/${currentStudentHashid}/update-uid`,
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('#rfidCsrfToken').val()
        },
        data: {
            uid: uid
        },
        success: function(response) {
            Swal.close();
            showToast('success', response.message || 'RFID berhasil ditambahkan');
            tableDataTable.ajax.reload();
            $('#rfidModal').modal('hide');
            $('#modalUidInput').val('');
        },
        error: function(xhr) {
            Swal.close();
            const response = xhr.responseJSON;
            const errorMessage = response?.errors['uid'] || 'Terjadi kesalahan';
            showToast('danger', errorMessage);
        }
    });
}
