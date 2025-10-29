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
                name: 'borrower_name',
                data: 'borrower_name',
            },
            {
                name: 'borrower_identity',
                data: 'borrower_identity',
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
                    if (!data || data <= 0) {
                        return '-';
                    }

                    let fineDisplay = 'Rp ' + new Intl.NumberFormat('id-ID').format(data);

                    // Add payment status
                    if (row.fine_paid_at) {
                        fineDisplay += ' <span class="badge bg-success ms-1">Lunas</span>';
                    } else {
                        fineDisplay += ' <span class="badge bg-danger ms-1">Belum Bayar</span>';
                    }

                    return fineDisplay;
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
                    if (row.status === 'borrowed' || row.status === 'overdue') {
                        if (userPermissions.includes('return-book-loans')) {
                            render += '<button class="btn btn-sm btn-success btn-return" data-id="' + data + '" data-book-title="' + row.book_title + '">';
                            render += '<i class="mdi mdi-check"></i> Kembalikan';
                            render += '</button> ';
                        }

                        if (row.can_extend && userPermissions.includes('extend-book-loans')) {
                            render += '<button class="btn btn-sm btn-warning btn-extend" data-id="' + data + '" data-book-title="' + row.book_title + '">';
                            render += '<i class="mdi mdi-clock-plus"></i> Perpanjang';
                            render += '</button> ';
                        }
                    }

                    // Pay fine action for loans with unpaid fines
                    if (row.fine_amount > 0 && !row.fine_paid_at && userPermissions.includes('pay-book-fines')) {
                        render += '<button class="btn btn-sm btn-info btn-pay-fine" data-id="' + data + '" data-book-title="' + row.book_title + '" data-fine-amount="' + row.fine_amount + '">';
                        render += '<i class="mdi mdi-credit-card"></i> Bayar Denda';
                        render += '</button>';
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

    // Handle pay fine button click
    $(document).on('click', '.btn-pay-fine', function(e) {
        e.preventDefault();

        const bookLoanId = $(this).data('id');
        const bookTitle = $(this).data('book-title');
        const fineAmount = $(this).data('fine-amount');

        Swal.fire({
            title: 'Konfirmasi Pembayaran Denda',
            html: `
                <div class="text-start">
                    <p><strong>Buku:</strong> ${bookTitle}</p>
                    <p><strong>Jumlah Denda:</strong> Rp ${new Intl.NumberFormat('id-ID').format(fineAmount)}</p>
                    <p class="text-muted">Apakah Anda yakin ingin menandai denda ini sebagai sudah dibayar?</p>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#17a2b8',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Bayar Denda',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                payFine(bookLoanId);
            }
        });
    });

    // Initialize flatpickr for date range
    flatpickr("#date_range_filter", {
        mode: "range",
        dateFormat: "Y-m-d",
        placeholder: "Pilih rentang tanggal",
        onChange: function(selectedDates, dateStr, instance) {
            reloadDataTable();
        }
    });

    // Filter selectors
    $('#status_filter').on('change', function() {
        reloadDataTable();
    });

    $('#borrower_filter').on('change', function() {
        reloadDataTable();
    });

    // Handle export Excel button click with current filters
    $('#exportExcelBtn').on('click', function(e) {
        e.preventDefault();

        const statusFilter = $('#status_filter').val();
        const borrowerFilter = $('#borrower_filter').val();
        const dateRange = $('#date_range_filter').val();

        // Build URL with current filters
        let url = '/administrator/library/book-loans/export-excel';
        const params = new URLSearchParams();

        if (statusFilter !== 'all') {
            params.append('filter', statusFilter);
        }

        if (borrowerFilter && borrowerFilter !== 'all') {
            if (borrowerFilter.startsWith('student_')) {
                params.append('student', borrowerFilter.replace('student_', ''));
            } else if (borrowerFilter.startsWith('teacher_')) {
                params.append('teacher', borrowerFilter.replace('teacher_', ''));
            }
        }

        // Handle date range filter
        if (dateRange && dateRange.includes(' to ')) {
            const dates = dateRange.split(' to ');
            if (dates.length === 2) {
                params.append('date_from', dates[0]);
                params.append('date_to', dates[1]);
            }
        }

        const queryString = params.toString();
        const fullUrl = queryString ? url + '?' + queryString : url;

        // Open new tab with filtered URL
        window.open(fullUrl, '_blank');
    });


    function reloadDataTable() {
        const statusFilter = $('#status_filter').val();
        const borrowerFilter = $('#borrower_filter').val();
        const dateRange = $('#date_range_filter').val();

        // Build URL with all filters
        let url = $('#dataTable').data('url');
        const params = new URLSearchParams();

        if (statusFilter !== 'all') {
            params.append('filter', statusFilter);
        }

        if (borrowerFilter && borrowerFilter !== 'all') {
            if (borrowerFilter.startsWith('student_')) {
                params.append('student', borrowerFilter.replace('student_', ''));
            } else if (borrowerFilter.startsWith('teacher_')) {
                params.append('teacher', borrowerFilter.replace('teacher_', ''));
            }
        }

        // Handle date range filter
        if (dateRange && dateRange.includes(' to ')) {
            const dates = dateRange.split(' to ');
            if (dates.length === 2) {
                params.append('date_from', dates[0]);
                params.append('date_to', dates[1]);
            }
        }

        const queryString = params.toString();
        const fullUrl = queryString ? url + '?' + queryString : url;

        // Reload DataTable with filters
        if ($.fn.DataTable.isDataTable('#dataTable')) {
            $('#dataTable').DataTable().ajax.url(fullUrl).load();
        }

        // Update stats cards
        updateStatsCards();
    }

    function updateStatsCards() {
        const statusFilter = $('#status_filter').val();
        const borrowerFilter = $('#borrower_filter').val();
        const dateRange = $('#date_range_filter').val();

        // Build URL with all filters
        let url = '/administrator/library/book-loans/get-stats';
        const params = new URLSearchParams();

        if (statusFilter !== 'all') {
            params.append('filter', statusFilter);
        }

        if (borrowerFilter && borrowerFilter !== 'all') {
            if (borrowerFilter.startsWith('student_')) {
                params.append('student', borrowerFilter.replace('student_', ''));
            } else if (borrowerFilter.startsWith('teacher_')) {
                params.append('teacher', borrowerFilter.replace('teacher_', ''));
            }
        }

        // Handle date range filter
        if (dateRange && dateRange.includes(' to ')) {
            const dates = dateRange.split(' to ');
            if (dates.length === 2) {
                params.append('date_from', dates[0]);
                params.append('date_to', dates[1]);
            }
        }

        const queryString = params.toString();
        const fullUrl = queryString ? url + '?' + queryString : url;

        // Fetch updated stats
        $.ajax({
            url: fullUrl,
            type: 'GET',
            success: function(response) {
                // Update card values
                $('#totalBorrowed').text(response.total_borrowed || 0);
                $('#totalOverdue').text(response.total_overdue || 0);
                $('#totalUnpaidFine').text('Rp ' + new Intl.NumberFormat('id-ID').format(response.total_unpaid_fine || 0));
                $('#totalPaidFine').text('Rp ' + new Intl.NumberFormat('id-ID').format(response.total_paid_fine || 0));
            },
            error: function(xhr) {
                console.error('Error updating stats:', xhr);
            }
        });
    }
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

function payFine(bookLoanId) {
    $.ajax({
        url: `/administrator/library/book-loans/${bookLoanId}/pay-fine`,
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


