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
            {data: 'book.title', name: 'book.title'},
            {data: 'student.user.name', name: 'student.user.name'},
            {data: 'loan_date', name: 'loan_date'},
            {data: 'due_date', name: 'due_date'},
            {
                data: 'status',
                name: 'status',
                render: function(data, type, row) {
                    var badgeClass = '';
                    var statusText = '';

                    switch(data) {
                        case 'borrowed':
                            badgeClass = 'badge bg-primary';
                            statusText = 'Dipinjam';
                            break;
                        case 'returned':
                            badgeClass = 'badge bg-success';
                            statusText = 'Dikembalikan';
                            break;
                        case 'overdue':
                            badgeClass = 'badge bg-danger';
                            statusText = 'Terlambat';
                            break;
                        default:
                            badgeClass = 'badge bg-secondary';
                            statusText = data;
                    }

                    return '<span class="' + badgeClass + '">' + statusText + '</span>';
                }
            },
            {
                data: 'fine_amount',
                name: 'fine_amount',
                render: function(data, type, row) {
                    if (data > 0) {
                        return 'Rp ' + parseFloat(data).toLocaleString('id-ID');
                    }
                    return '-';
                }
            },
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ],
        order: [[3, 'desc']],
        responsive: true,
        language: {
            url: "{{ asset('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"
        }
    });

    // Handle filter buttons
    $('[data-filter]').on('click', function() {
        var filter = $(this).data('filter');

        // Update active button
        $('[data-filter]').removeClass('active');
        $(this).addClass('active');

        // Apply filter
        if (filter === 'all') {
            table.column(5).search('').draw();
        } else {
            table.column(5).search(filter).draw();
        }
    });

    // Handle return book button
    $(document).on('click', '.btn-return', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        var bookTitle = $(this).data('book-title');

        Swal.fire({
            title: 'Konfirmasi Pengembalian',
            text: "Apakah Anda yakin ingin mengembalikan buku '" + bookTitle + "'?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Kembalikan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'POST',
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
                            'Terjadi kesalahan saat mengembalikan buku',
                            'error'
                        );
                    }
                });
            }
        });
    });

    // Handle extend loan button
    $(document).on('click', '.btn-extend', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        var bookTitle = $(this).data('book-title');

        Swal.fire({
            title: 'Konfirmasi Perpanjangan',
            text: "Apakah Anda yakin ingin memperpanjang peminjaman buku '" + bookTitle + "'?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ffc107',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Perpanjang',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'POST',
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
                            'Terjadi kesalahan saat memperpanjang peminjaman',
                            'error'
                        );
                    }
                });
            }
        });
    });
});
