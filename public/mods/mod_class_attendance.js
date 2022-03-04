$(function(){
    $('#year').unbind().on('change', function(e){
        var year = $('#year').val(),
            month = $('#month').val(),
            filter = $('#filter').val()

        if(year != '' && month != ''){
            var excelUrl = filter == '' ? `${window.location.href}/${year}/${month}/print-excel` : `${window.location.href}/${year}/${month}/${filter}/print-excel-by-name`

            $('#printExcel').attr('href', excelUrl)
            loadView(year, month)
        }
    })

    $('#month').unbind().on('change', function(e){
        var year = $('#year').val(),
            month = $('#month').val(),
            filter = $('#filter').val()

        if(year != '' && month != ''){
            var excelUrl = filter == '' ? `${window.location.href}/${year}/${month}/print-excel` : `${window.location.href}/${year}/${month}/${filter}/print-excel-by-name`

            $('#printExcel').attr('href', excelUrl)
            // $('#printPdf').attr('href', pdfUrl)
            loadView(year, month)
        }
    })

    $('#filter').on('click keyup', function (e) { 
        var year = $('#year').val(),
            month = $('#month').val(),
            filter = $('#filter').val()
        
        if (year != '' && month != '') {
            var excelUrl = filter != '' ? `${window.location.href}/${year}/${month}/${filter}/print-excel-by-name` : `${window.location.href}/${year}/${month}/print-excel`

        
            $('#printExcel').attr('href', excelUrl)
            loadViewByName(year, month, filter)
        }
    })

})

async function loadView(year, month)
{
    swal.fire({
        title: "Processing",
        html: "Please Wait...",
        allowOutsideClick: false,
        didOpen: () => {
            swal.showLoading();
        },
    });

    var url = `${window.location.href}/${year}/${month}/getData`
    const res = await fetch(url, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })

    swal.close()
    if(await res.status == 200){
        var text = await res.text()
        $('.no-data').addClass('d-none')
        $('#viewData').removeClass('d-none')
        $('#viewData').html(text)
    } else {
        if(await res.status == 401){
            window.location.reload()
        } else {
            var response = await res.json()
            showToast('warning', response.message)
        }
    }
}

async function loadViewByName(year, month, filter)
{
    var url = filter != '' ? `${window.location.href}/${year}/${month}/${filter}/getDataByName` : `${window.location.href}/${year}/${month}/getData`
    const res = await fetch(url, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })

    if(await res.status == 200){
        var text = await res.text()
        $('.no-data').addClass('d-none')
        $('#viewData').removeClass('d-none')
        $('#viewData').html(text)
    } else {
        if(await res.status == 401){
            window.location.reload()
        } else {
            var response = await res.json()
            showToast('warning', response.message)
        }
    }
}