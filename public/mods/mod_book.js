$(document).ready(function() {
    // Initialize DataTable
    var table = $('#dataTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: $('#dataTable').data('url'),
            type: "GET"
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {
                data: 'cover_image',
                name: 'cover_image',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    if (data) {
                        return '<img src="' + data + '" alt="Cover" class="img-thumbnail" style="width: 50px; height: 70px; object-fit: cover;">';
                    }
                    return '<div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 70px;"><i class="mdi mdi-book"></i></div>';
                }
            },
            {data: 'title', name: 'title'},
            {data: 'author', name: 'author'},
            {data: 'book_category.name', name: 'book_category.name'},
            {data: 'isbn', name: 'isbn'},
            {data: 'stock_quantity', name: 'stock_quantity'},
            {data: 'available_quantity', name: 'available_quantity'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ],
        order: [[2, 'asc']],
        responsive: true,
        language: {
            url: "{{ asset('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"
        }
    });

    // Handle delete button
    $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        var title = $(this).data('title');

        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Buku '" + title + "' akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire(
                                'Berhasil!',
                                response.message,
                                'success'
                            );
                            table.ajax.reload();
                        } else {
                            Swal.fire(
                                'Error!',
                                response.message,
                                'error'
                            );
                        }
                    },
                    error: function(xhr) {
                        Swal.fire(
                            'Error!',
                            'Terjadi kesalahan saat menghapus data',
                            'error'
                        );
                    }
                });
            }
        });
    });
});
