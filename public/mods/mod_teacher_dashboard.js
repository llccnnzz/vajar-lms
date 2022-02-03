$(function () {
    $('.open-class').on('click', function () {
        let id = $(this).data('id');
        let url = `${$('meta[name="base-url"]').attr('content')}/teacher/${id}/class-open`;
        swal.fire({
            title: 'Buka Kelas',
            icon: 'question',
            text: 'Anda yakin ingin membuka kelas ini ?',
            showConfirmButton: true,
            showCancelButton: true,
            confirmButtonText: 'Ya, Buka Kelas',
            cancelButtonText: 'No'
        }).then(res => {
            if (res.isConfirmed) {
                swal.fire({
                    title: 'Processing',
                    html: 'Loading...',
                    allowEscapekey: false,
                    allowOutsideClick: false,
                    didOpen: () => {
                        swal.showLoading()
                    }
                })
                fetch(url)
                    .then(fetchRes => fetchRes.json().then(data => ({
                        status: fetchRes.status,
                        response: data
                    })))
                    .then(res => {
                        console.log(res)
                        swal.close()

                        if (res.status == 200) {
                            showToast('success', res.response.message)
                            handleLocation()
                        } else {
                            showToast('waning', res.response.message)
                        }
                    })
            }
        })
    });

    if (typeof drEvent === 'undefined') {
        const drEvent = $('#input-file-now').dropify();

        drEvent.on('dropify.beforeClear', function (event, element) {
            return swal.fire({
                title: 'Question?',
                type: 'question',
                text: "Do you really want to delete \"" + element.file.name + "\" ?"
            })
        });

        drEvent.on('dropify.afterClear', function (event, element) {
            swal.fire({
                title: 'Success',
                type: 'success',
                text: 'File deleted'
            })
        });
    }

    $(function () {
        $('.flatpickr').flatpickr({
            enableTime: false,
            dateFormat: "Y-m-d",
        });
    })
});
