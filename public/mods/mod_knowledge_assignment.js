$('.input-file-now').dropify();

$('.showFormUpload').unbind().on('click', function(e){
    e.preventDefault()
    $('#myModal').modal('show')
    $('input[name="hashid"]').val($(this).data('id'))
})