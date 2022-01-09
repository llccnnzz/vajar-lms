// registered serviceWorker
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js')
        .then((reg) => console.log('Service worker registered', reg))
        .catch((err) => console.log('Service worker not registered', err))
}

// main
const mainAct = () => {

    $('form[data-request="ajax"]')
        .unbind()
        .on('submit', submitForm)

    $('a[data-toggle="ajax"]')
        .unbind()
        .on('click', function (e) {
            e.preventDefault()
            pushState($(this).attr('href'))
        })

    $('button[data-toggle="ajax"]')
        .unbind()
        .on('click', function (e) {
            e.preventDefault()
            var target = $(this).data('target')
            pushState(target)
        })

    $('a[data-toggle="confirm"]')
        .unbind()
        .on('click', function (e) {
            e.preventDefault()
            var msg = $(this).data('message'),
                redirect = $(this).data('redirect'),
                url = $(this).attr('href')

            swal.fire({
                title: 'Warning!',
                icon: 'warning',
                text: msg,
                showConfirmButton: true,
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                // confirmButtonColor: '#de4035',
            }).then((res) => {
                if (res.isConfirmed) {
                    if (redirect) window.location.assign(url)
                    else pushState(url)
                }
            })
        })

    $('button[data-toggle="confirm"]')
        .unbind()
        .on('click', function (e) {
            e.preventDefault()
            var msg = $(this).data('message'),
                redirect = $(this).data('redirect'),
                url = $(this).data('target')

            swal.fire({
                title: 'Warning!',
                icon: 'question',
                text: msg,
                showConfirmButton: true,
                showCancelButton: true
            }).then((res) => {
                if (res.isConfirmed) {
                    if (redirect) window.location.assign(url)
                    else pushState(url)
                }
            })
        })
}


/*
    function - function
    - route
    - pushState
    - handleLocation
    - submitForm
    - generateFormData
    - sendFormRequest
    - showToast
    - showInvalid
    - resetInvalid
*/
const route = (event) => {
    event = event || window.event
    event.preventDefault()
    window.history.pushState({}, null, event.target.href)
    handleLocation()
}

const pushState = (url) => {
    if (url != window.location.href) window.history.pushState({}, null, url)
    handleLocation()
}

const handleLocation = async () => {
    const route = window.location.href
    const res = await fetch(route, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    if (await res.status == 401) window.location.reload()
    else $('v-render').html(await res.text())
}

const submitForm = async (e) => {
    e.preventDefault()
    resetInvalid()
    var oldHTMLButton = $('button[type="submit"').html()
    $('button[type="submit"]')
        .html('Loading...')
        .attr('disabled', 'disabled')

    var opt = {
        action: $(e.target).attr('action'),
        method: $(e.target).attr('method')
    }
    const data = await sendFormRequest(opt, new FormData(e.target))

    $('button[type="submit"]')
        .html(oldHTMLButton)
        .removeAttr('disabled')

    if (data.status == 200) {
        $('.modal').modal('hide')
        $('.modal-backdrop').remove()
        $('body').removeClass('modal-open')
        showToast('success', data.response.message)

        if ($(e.target).data('redirect')) {
            window.location.assign($(e.target).data('success-callback'))
        } else {
            let callback = $(e.target).data('success-callback')

            if (typeof callback != 'undefined') pushState(callback)
            tableDataTable.ajax.reload()
        }
    } else {
        if (data.status == 422) {
            console.log(data.response.errors)
            showInvalid(data.response.errors)
        } else if (data.status == 500) {
            showToast('warning', data.response.message)
        } else {
            showToast('danger', 'Opps! Terjadi kesalahan')
        }
    }
}

const generateFormBody = (form) => {
    const formData = new FormData()
    form.forEach((val, key) => {
        formData.append(key, val)
    })

    return formData
}

const sendFormRequest = async (req, formData) => {
    const fetchRes = await fetch(req.action, {
        method: req.method,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        body: generateFormBody(formData)
    })

    return {
        status: await fetchRes.status,
        response: await fetchRes.json()
    }
}

const showToast = (type, msg) => {
    var el = (type == 'primary' ? '#toast-primary' : (type == 'success' ? '#toast-success' : (type == 'warning' ? '#toast-warning' : (type == 'danger' ? '#toast-danger' : null))))

    $('.toast-body').html(msg)

    if (el != null) {
        new bootstrap.Toast(el).show()
    } else {
        console.error('toast type is not null')
    }
}

const showInvalid = (errorMessages) => {
    for (errorField in errorMessages) {
        $(`<div class="invalid-feedback">${errorMessages[errorField][0]}</div>`)
            .insertAfter(`.form-control[name="${errorField}"]`)
        $(`.form-control[name="${errorField}"]`).addClass('is-invalid')
    }
}

const resetInvalid = () => {
    for (const el of $(".form-control")) {
        $(el).removeClass("is-invalid")
        $(el).siblings(".invalid-feedback").remove()
        $(".invalid-feedback").remove()
    }
}

const initDataTable = (el, columns = [], drawCallback) => {
    let url = $(el).data('url')
    const table = $(el).DataTable({
        serverSide: true,
        processing: true,
        ajax: url,
        columns: columns,
        responsive: true,
        drawCallback,
    })

    table.on('responsive-display', () => {

    })

    table.on('draw.dt', () => {

    })
    window.tableDataTable = table

    return table
}

if ($('v-render').length) {
    window.onpopstate = handleLocation
    window.route = route

    handleLocation()
}

mainAct()
