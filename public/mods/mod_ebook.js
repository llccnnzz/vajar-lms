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
            {data: 'cover', name: 'cover', orderable: false, searchable: false},
            {data: 'title', name: 'title'},
            {data: 'author', name: 'author', render: function(data) {
                return data || '-';
            }},
            {data: 'ebook_category.name', name: 'ebookCategory.name'},
            {data: 'isbn', name: 'isbn'},
            {data: 'file_format', name: 'file_format'},
            {data: 'file_size', name: 'file_size'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ],
        order: [[1, 'asc']],
        responsive: true,
        language: {
            processing: "Memproses...",
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(difilter dari _MAX_ total data)",
            loadingRecords: "Memuat...",
            zeroRecords: "Tidak ada data yang ditemukan",
            emptyTable: "Tidak ada data e-book",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }
    });

    // Handle upload file button
    $(document).on('click', '.btn-upload-file', function() {
        var ebookId = $(this).data('id');
        var ebookTitle = $(this).data('title');
        
        // Set modal data
        $('#ebookTitle').text(ebookTitle);
        $('#uploadEbookFileForm').attr('action', '/administrator/ebook/ebooks/' + ebookId + '/upload-file');
        
        // Reset form
        $('#ebookFile').val('');
        $('#uploadProgress').hide();
        $('.progress-bar').css('width', '0%');
    });

    // Handle upload file form submission
    $('#uploadEbookFileForm').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = new FormData(this);
        var url = form.attr('action');
        
        // Show progress bar
        $('#uploadProgress').show();
        $('.progress-bar').css('width', '0%');
        
        // Disable submit button
        form.find('button[type="submit"]').prop('disabled', true);
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        var percentComplete = (evt.loaded / evt.total) * 100;
                        $('.progress-bar').css('width', percentComplete + '%');
                    }
                }, false);
                return xhr;
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire(
                        'Berhasil!',
                        response.message,
                        'success'
                    );
                    $('#uploadEbookFileModal').modal('hide');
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
                var message = 'Terjadi kesalahan saat upload file';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                Swal.fire(
                    'Error!',
                    message,
                    'error'
                );
            },
            complete: function() {
                // Enable submit button
                form.find('button[type="submit"]').prop('disabled', false);
                $('#uploadProgress').hide();
                $('.progress-bar').css('width', '0%');
            }
        });
    });

    // Handle delete button
    $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        var title = $(this).data('title');

        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "E-book '" + title + "' akan dihapus!",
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
