// Student Library Module
// Handle book borrowing and loan management

$(document).ready(function() {
    // Search functionality
    $('#searchInput').on('input', function() {
        const searchTerm = $(this).val().toLowerCase();
        filterBooks();
    });

    // Category filter
    $('#categoryFilter').on('change', function() {
        filterBooks();
    });

    // Combined filter function
    function filterBooks() {
        const searchTerm = $('#searchInput').val().toLowerCase();
        const selectedCategory = $('#categoryFilter').val();

        $('.book-item').each(function() {
            const $bookItem = $(this);
            const bookCategory = $bookItem.data('category');

            // Get book details for search
            const bookTitle = $bookItem.find('h5 a').text().toLowerCase();
            const bookAuthor = $bookItem.find('p').filter(function() {
                return $(this).find('i.bx-user').length > 0;
            }).text().toLowerCase();
            const bookIsbn = ($bookItem.data('isbn') || '').toString().toLowerCase();

            // Check search criteria
            const matchesSearch = searchTerm === '' ||
                bookTitle.includes(searchTerm) ||
                bookAuthor.includes(searchTerm) ||
                bookIsbn.includes(searchTerm);

            // Check category criteria
            const matchesCategory = selectedCategory === '' || bookCategory == selectedCategory;

            // Show/hide based on both criteria
            if (matchesSearch && matchesCategory) {
                $bookItem.show();
            } else {
                $bookItem.hide();
            }
        });
    }

    // Borrow book functionality
    $(document).off('click', '.borrow-btn').on('click', '.borrow-btn', function() {
        const bookId = $(this).data('book-id');
        const bookTitle = $(this).data('book-title');

        swal.fire({
            title: "Konfirmasi Peminjaman",
            text: `Apakah Anda yakin ingin meminjam buku "${bookTitle}"?`,
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Ya, Pinjam",
            cancelButtonText: "Batal",
            confirmButtonColor: "#28a745",
            cancelButtonColor: "#6c757d"
        }).then((result) => {
            if (result.isConfirmed) {
            $.ajax({
                url: `/student/library/borrow/${bookId}`,
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    showToast('success', response.message);
                    // Redirect to my loans page using pushState
                    pushState('/student/library/my-loans');
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    showToast('danger', response.message || 'Terjadi kesalahan saat meminjam buku');
                }
            });
            }
        });
    });

    // Extend loan functionality
    $(document).off('click', '.extend-btn').on('click', '.extend-btn', function() {
        const loanId = $(this).data('loan-id');

        swal.fire({
            title: "Konfirmasi Perpanjangan",
            text: "Apakah Anda yakin ingin memperpanjang peminjaman ini?",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Ya, Perpanjang",
            cancelButtonText: "Batal",
            confirmButtonColor: "#ffc107",
            cancelButtonColor: "#6c757d"
        }).then((result) => {
            if (result.isConfirmed) {
            $.ajax({
                url: `/student/library/extend/${loanId}`,
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    showToast('success', response.message);
                    // Reload page to update loan status
                    handleLocation();
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    showToast('danger', response.message || 'Terjadi kesalahan saat memperpanjang peminjaman');
                }
            });
            }
        });
    });

    // Return book functionality
    $(document).off('click', '.return-btn').on('click', '.return-btn', function() {
        const loanId = $(this).data('loan-id');
        const bookTitle = $(this).data('book-title');

        swal.fire({
            title: "Konfirmasi Pengembalian",
            text: `Apakah Anda yakin ingin mengembalikan buku "${bookTitle}"?`,
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Ya, Kembalikan",
            cancelButtonText: "Batal",
            confirmButtonColor: "#28a745",
            cancelButtonColor: "#6c757d"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/student/library/return/${loanId}`,
                    method: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        showToast('success', response.message);
                        // Reload page to update loan status
                        handleLocation();
                    },
                    error: function(xhr) {
                        const response = xhr.responseJSON;
                        showToast('danger', response.message || 'Terjadi kesalahan saat mengembalikan buku');
                    }
                });
            }
        });
    });
});
