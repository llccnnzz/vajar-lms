initDataTable('#dataTable', [
    {
        width: '1%',
        sClass: 'text-center',
        data: 'hashid',
        name: 'id',
        mRender: function (data, type, row, meta) {
            return meta.row + meta.settings._iDisplayStart + 1;
        }
    },
    {
        name: 'name',
        data: 'name',
        mRender: function(data, type, row){
            return `
                <strong>${row.name}</strong> <br> 
                <span class="small">${row.username}</span>
            `
        }
    },
    {
        name: 'email',
        data: 'email',
    },
    {
        name: 'hashid',
        data: 'hashid',
        sortable: false,
        searchable: false,
        mRender: function(data){
            var render = ``

            render += `
                <button class="btn btn-outline-primary mx-1" data-toggle="edit" data-id="${data}"><i class="fa fa-edit"></i></button>
            `

            render += `
                <button class="btn btn-outline-danger mx-1" data-toggle="delete" data-id="${data}"><i class="fa fa-trash"></i></button>
            `

            return render
        }
    }
])