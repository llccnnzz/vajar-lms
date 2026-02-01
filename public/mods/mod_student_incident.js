initDataTable('#dataTable', [{
    name: 'hashid',
    data: 'hashid',
    width: "1%",
    sClass: "text-center",
    mRender: function (data, type, row, meta) {
        return meta.row + meta.settings._iDisplayStart + 1;
    },
},
{
    name: 'date',
    data: 'date',
    mRender: function (data, type, row) {
        const date = new Date(data);
        const formatted = date.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        });
        return formatted;
    }
},
{
    name: 'identity_number',
    data: 'identity_number',
},
{
    name: 'name',
    data: 'name',
},
{
    name: 'incident',
    data: 'incident',
},
{
    name: 'attitude_item',
    data: 'attitude_item',
    mRender: function (data, type, row) {
        // Translate value to label
        function translateAttitude(val) {
            switch (val) {
                case 'responsibility': return 'Tanggung Jawab';
                case 'honest': return 'Jujur';
                case 'mutual_cooperation': return 'Gotong Royong';
                case 'self_confident': return 'Percaya Diri';
                case 'discipline': return 'Disiplin';
                default: return val ? val : '-';
            }
        }

        // Handle multiple values (array or comma-separated string)
        if (!data) return '-';

        var items = [];
        if (Array.isArray(data)) {
            items = data;
        } else if (typeof data === 'string') {
            items = data.split(',').map(s => s.trim());
        }

        // Return as badges
        return items.map(item => '<span class="badge bg-primary me-1">' + translateAttitude(item) + '</span>').join('');
    },
},
{
    name: 'attitude_value',
    data: 'attitude_value',
    mRender: function (data, type, row) {
        if (data == 'positive') {
            return `<div class="badge badge-soft-success font-size-12">Positif</div>`;
        } else if (data == 'negative') {
            return `<div class="badge badge-soft-warning font-size-12">Negatif</div>`;
        } else {
            // Custom value - display as info badge
            return `<div class="badge badge-soft-info font-size-12">${data ? data : '-'}</div>`;
        }
    }
},
{
    name: 'follow_up',
    data: 'follow_up',
},
{
    name: 'hashid',
    data: 'hashid',
    sortable: false,
    searchable: false,
    mRender: function (data) {
        var render = ``
        if (userPermissions.includes('update-student-incident')) {
            render += `<button class="btn btn-sm btn-primary waves-effect edit waves-light mx-1" data-id="${data}"><i class="bx bx-edit-alt"></i></button>`
        }
        if (userPermissions.includes('delete-student-incident')) {
            render += `<button class="btn btn-sm btn-danger waves-effect waves-light mx-1" data-toggle="delete" data-id="${data}"><i class="bx bx-trash"></i></button>`
        }
        return render
    }
}
],
    function () {
        $('.edit').on('click', function () {
            resetInvalid();
            var id = $(this).data('id')
            $('#myModal .modal-title').html('Edit Jurnal Siswa');
            $('#myModal form').attr('action', `${window.location.href}/${id}/update`);
            //fetches data from the server
            fetch(`${window.location.href}/${id}/show`)
                .then(fetchRes => fetchRes.json().then(data => ({
                    data: data,
                    status: fetchRes.status
                })))
                .then(res => {
                    if (res.status == 200) {
                        $('#myModal').modal('show')
                        $('#myModal').find('#date').val(res.data.data.date)
                        $('#myModal').find('#student').val(res.data.student_id)
                        $('#myModal').find('#incident').val(res.data.data.incident)

                        // Set Select2 values (handle custom tags)
                        var attitudeItem = res.data.data.attitude_item;
                        var attitudeValue = res.data.data.attitude_value;

                        // For attitude_item - handle multiple values (array or comma-separated string)
                        var attitudeItems = [];
                        if (attitudeItem) {
                            if (Array.isArray(attitudeItem)) {
                                attitudeItems = attitudeItem;
                            } else if (typeof attitudeItem === 'string') {
                                attitudeItems = attitudeItem.split(',').map(s => s.trim());
                            }
                        }

                        // Add missing options for attitude_item
                        attitudeItems.forEach(function (item) {
                            if ($('#attitude_item option[value="' + item + '"]').length === 0 && item) {
                                $('#attitude_item').append(new Option(item, item, false, false));
                            }
                        });
                        $('#attitude_item').val(attitudeItems).trigger('change');

                        // For attitude_value - if value doesn't exist in options, add it
                        if ($('#attitude_value option[value="' + attitudeValue + '"]').length === 0 && attitudeValue) {
                            $('#attitude_value').append(new Option(attitudeValue, attitudeValue, true, true));
                        } else {
                            $('#attitude_value').val(attitudeValue);
                        }
                        $('#attitude_value').trigger('change');

                        $('#myModal').find('#follow_up').val(res.data.data.follow_up)
                    } else {
                        showToast('success', res.response.message)
                    }
                }).catch(function (error) {
                    console.log(error)
                })
        })
    }, {
    order: [[1, 'asc']]
});
$(function () {
    $('.flatpickr').flatpickr();

    // Initialize Select2 when modal is shown
    $('#myModal').on('shown.bs.modal', function () {
        // Only initialize if not already initialized
        if (!$('#attitude_item').hasClass('select2-hidden-accessible')) {
            $('#attitude_item').select2({
                tags: true,
                allowClear: true,
                multiple: true,
                placeholder: 'Pilih Butir Sikap',
                dropdownParent: $('#myModal .modal-content'),
                width: '100%',
                closeOnSelect: false,
                tokenSeparators: [',']
            });

            $('#attitude_value').select2({
                tags: true,
                allowClear: true,
                placeholder: '-- Pilih Jenis --',
                dropdownParent: $('#myModal .modal-content'),
                width: '100%'
            });
        }
    });
})
$('.add').on('click', function () {
    resetInvalid();
    $('#myModal form').trigger('reset');
    // Reset Select2 dropdowns if initialized
    if ($('#attitude_item').hasClass('select2-hidden-accessible')) {
        $('#attitude_item').val(null).trigger('change');
        $('#attitude_value').val(null).trigger('change');
    }
    $('#myModal .modal-title').html('Tambah Jurnal Siswa');
    $('#myModal form').attr('action', `${window.location.href}`);
})
