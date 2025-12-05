$(document).ready(function() {
    // Initialize DataTable
    var table = $('#accessTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: $('#accessTable').data('url'),
            type: "GET",
            data: function(d) {
                d.status = $('#statusFilter').val();
                d.type = $('#typeFilter').val();
            }
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'user', name: 'user'},
            {data: 'ebook_title', name: 'ebook.title'},
            {data: 'request_date', name: 'access_date'},
            {data: 'expiry_date', name: 'expiry_date'},
            {data: 'status_badge', name: 'status', orderable: false},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ],
        order: [[3, 'desc']], // Order by request date descending
        responsive: true,
        language: {
            processing: "Memproses...",
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(difilter dari _MAX_ total data)",
            loadingRecords: "Memuat...",
            zeroRecords: "Tidak ada data yang cocok",
            emptyTable: "Tidak ada data tersedia",
            paginate: {
                first: "Pertama",
                previous: "Sebelumnya",
                next: "Selanjutnya",
                last: "Terakhir"
            }
        }
    });

    // Reload table on status filter change
    $('#statusFilter').on('change', function() {
        table.ajax.reload();
    });

    // Reload table on type filter change
    $('#typeFilter').on('change', function() {
        table.ajax.reload();
    });

    // Approve button click
    $(document).on('click', '.btn-approve', function() {
        var accessId = $(this).data('id');
        
        Swal.fire({
            title: 'Setujui Akses?',
            text: "Pengguna akan mendapatkan akses ke e-book ini",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Setujui',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                approveAccess(accessId);
            }
        });
    });

    // Reject button click
    $(document).on('click', '.btn-reject', function() {
        var accessId = $(this).data('id');
        $('#rejectAccessId').val(accessId);
        $('#rejectReason').val('');
        $('#rejectModal').modal('show');
    });

    // Confirm reject button
    $('#confirmReject').on('click', function() {
        var accessId = $('#rejectAccessId').val();
        var reason = $('#rejectReason').val();
        rejectAccess(accessId, reason);
    });

    // Approve access function
    function approveAccess(accessId) {
        $.ajax({
            url: '/administrator/ebook/access/' + accessId + '/approve',
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                table.ajax.reload();
            },
            error: function(xhr) {
                var message = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan saat menyetujui akses';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: message
                });
            }
        });
    }

    // Reject access function
    function rejectAccess(accessId, reason) {
        $.ajax({
            url: '/administrator/ebook/access/' + accessId + '/reject',
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                reason: reason
            },
            success: function(response) {
                $('#rejectModal').modal('hide');
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                table.ajax.reload();
            },
            error: function(xhr) {
                var message = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan saat menolak akses';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: message
                });
            }
        });
    }
});
