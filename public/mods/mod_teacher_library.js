// Teacher Library Module
// Handle book borrowing and loan management for teachers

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
                    url: `/teacher/library/borrow/${bookId}`,
                    method: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        showToast('success', response.message);
                        // Redirect to my loans page using pushState
                        pushState('/teacher/library/my-loans');
                    },
                    error: function(xhr) {
                        const response = xhr.responseJSON;
                        showToast('danger', response.message || 'Terjadi kesalahan saat meminjam buku');
                    }
                });
            }
        });
    });

});
