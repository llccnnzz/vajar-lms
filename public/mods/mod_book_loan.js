$(document).ready(function() {
    // Initialize DataTable
    if ($('#dataTable').length) {
        initDataTable('#dataTable', [
            {
                name: 'DT_RowIndex',
                data: 'DT_RowIndex',
                orderable: false,
                searchable: false,
            },
            {
                name: 'book.title',
                data: 'book.title',
            },
            {
                name: 'student.user.name',
                data: 'student.user.name',
            },
            {
                name: 'loan_date',
                data: 'loan_date',
            },
            {
                name: 'due_date',
                data: 'due_date',
            },
            {
                name: 'status',
                data: 'status',
                mRender: function(data, type, row) {
                    var statusClass = '';
                    var statusText = '';
                    var rejectionReason = '';

                    switch (data) {
                        case 'pending':
                            statusClass = 'bg-warning';
                            statusText = 'Menunggu Persetujuan';
                            break;
                        case 'borrowed':
                            statusClass = 'bg-primary';
                            statusText = 'Dipinjam';
                            break;
                        case 'returned':
                            statusClass = 'bg-secondary';
                            statusText = 'Dikembalikan';
                            break;
                        case 'overdue':
                            statusClass = 'bg-danger';
                            statusText = 'Terlambat';
                            break;
                        case 'rejected':
                            statusClass = 'bg-danger';
                            statusText = 'Ditolak';
                            rejectionReason = row.rejection_reason;
                            break;
                    }

                    return '<span class="badge ' + statusClass + '">' + statusText + '</span> ' + (rejectionReason ? '<span class="text-muted d-block mt-1">Keterangan: ' + rejectionReason + '</span>' : '');
                }
            },
            {
                name: 'fine_amount',
                data: 'fine_amount',
                mRender: function(data, type, row) {
                    return data ? 'Rp ' + new Intl.NumberFormat('id-ID').format(data) : '-';
                }
            },
            {
                name: 'hashid',
                data: 'hashid',
                sortable: false,
                searchable: false,
                mRender: function(data, type, row) {
                    var render = '';

                    // Approval actions for pending loans
                    if (row.status === 'pending') {
                        if (userPermissions.includes('approve-book-loans')) {
                            render += '<button class="btn btn-sm btn-success btn-approve" data-id="' + data + '" data-book-title="' + row.book_title + '">';
                            render += '<i class="mdi mdi-check"></i> Setujui';
                            render += '</button> ';
                        }

                        if (userPermissions.includes('reject-book-loans')) {
                            render += '<button class="btn btn-sm btn-danger btn-reject" data-id="' + data + '" data-book-title="' + row.book_title + '">';
                            render += '<i class="mdi mdi-close"></i> Tolak';
                            render += '</button>';
                        }
                    }

                    // Return and extend actions for borrowed loans
                    if (row.status === 'borrowed') {
                        if (userPermissions.includes('return-book-loans')) {
                            render += '<button class="btn btn-sm btn-success btn-return" data-id="' + data + '" data-book-title="' + row.book_title + '">';
                            render += '<i class="mdi mdi-check"></i> Kembalikan';
                            render += '</button> ';
                        }

                        if (row.can_extend && userPermissions.includes('extend-book-loans')) {
                            render += '<button class="btn btn-sm btn-warning btn-extend" data-id="' + data + '" data-book-title="' + row.book_title + '">';
                            render += '<i class="mdi mdi-clock-plus"></i> Perpanjang';
                            render += '</button>';
                        }
                    }

                    return render;
                }
            }
        ]);
    }

    // Handle approval button click
    $(document).on('click', '.btn-approve', function(e) {
        e.preventDefault();

        const bookLoanId = $(this).data('id');
        const bookTitle = $(this).data('book-title');

        Swal.fire({
            title: 'Konfirmasi Persetujuan',
            text: `Apakah Anda yakin ingin menyetujui peminjaman buku "${bookTitle}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Setujui',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                approveLoan(bookLoanId);
            }
        });
    });

    // Handle rejection button click
    $(document).on('click', '.btn-reject', function(e) {
        e.preventDefault();

        const bookLoanId = $(this).data('id');
        const bookTitle = $(this).data('book-title');

        Swal.fire({
            title: 'Konfirmasi Penolakan',
            text: `Apakah Anda yakin ingin menolak peminjaman buku "${bookTitle}"?`,
            input: 'textarea',
            inputPlaceholder: 'Masukkan alasan penolakan (opsional)',
            inputAttributes: {
                'aria-label': 'Alasan penolakan'
            },
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Tolak',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const reason = result.value || 'Tidak ada alasan yang diberikan';
                rejectLoan(bookLoanId, reason);
            }
        });
    });

    // Handle return button click
    $(document).on('click', '.btn-return', function(e) {
        e.preventDefault();

        const bookLoanId = $(this).data('id');
        const bookTitle = $(this).data('book-title');

        Swal.fire({
            title: 'Konfirmasi Pengembalian',
            text: `Apakah Anda yakin ingin mengembalikan buku "${bookTitle}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Kembalikan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                returnBook(bookLoanId);
            }
        });
    });

    // Handle extend button click
    $(document).on('click', '.btn-extend', function(e) {
        e.preventDefault();

        const bookLoanId = $(this).data('id');
        const bookTitle = $(this).data('book-title');

        Swal.fire({
            title: 'Konfirmasi Perpanjangan',
            text: `Apakah Anda yakin ingin memperpanjang peminjaman buku "${bookTitle}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ffc107',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Perpanjang',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                extendLoan(bookLoanId);
            }
        });
    });

    // Filter selector
    $('#status_filter').on('change', function() {
        const filter = $(this).val();

        // Reload DataTable with filter
        if ($.fn.DataTable.isDataTable('#dataTable')) {
            $('#dataTable').DataTable().ajax.url($('#dataTable').data('url') + '?filter=' + filter).load();
        }
    });
});

function approveLoan(bookLoanId) {
    $.ajax({
        url: `/administrator/library/book-loans/${bookLoanId}/approve`,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                showToast('success', response.message);
                // Reload DataTable
                if ($.fn.DataTable.isDataTable('#dataTable')) {
                    $('#dataTable').DataTable().ajax.reload();
                }
            } else {
                showToast('error', response.message);
            }
        },
        error: function(xhr) {
            const response = xhr.responseJSON;
            showToast('error', response.message || 'Terjadi kesalahan');
        }
    });
}

function rejectLoan(bookLoanId, reason) {
    $.ajax({
        url: `/administrator/library/book-loans/${bookLoanId}/reject`,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            reason: reason
        },
        success: function(response) {
            if (response.success) {
                showToast('success', response.message);
                // Reload DataTable
                if ($.fn.DataTable.isDataTable('#dataTable')) {
                    $('#dataTable').DataTable().ajax.reload();
                }
            } else {
                showToast('error', response.message);
            }
        },
        error: function(xhr) {
            const response = xhr.responseJSON;
            showToast('error', response.message || 'Terjadi kesalahan');
        }
    });
}

function returnBook(bookLoanId) {
    $.ajax({
        url: `/administrator/library/book-loans/${bookLoanId}/return`,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                showToast('success', response.message);
                // Reload DataTable
                if ($.fn.DataTable.isDataTable('#dataTable')) {
                    $('#dataTable').DataTable().ajax.reload();
                }
            } else {
                showToast('error', response.message);
            }
        },
        error: function(xhr) {
            const response = xhr.responseJSON;
            showToast('error', response.message || 'Terjadi kesalahan');
        }
    });
}

function extendLoan(bookLoanId) {
    $.ajax({
        url: `/administrator/library/book-loans/${bookLoanId}/extend`,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                showToast('success', response.message);
                // Reload DataTable
                if ($.fn.DataTable.isDataTable('#dataTable')) {
                    $('#dataTable').DataTable().ajax.reload();
                }
            } else {
                showToast('error', response.message);
            }
        },
        error: function(xhr) {
            const response = xhr.responseJSON;
            showToast('error', response.message || 'Terjadi kesalahan');
        }
    });
}

