initDataTable('#dataTable', [{
        name: 'hashid',
        data: 'hashid',
        sortable: false,
        searchable: false,
        mRender: function (data, type, row) {
            return `
                <td>
                    <div class="form-check font-size-16">
                        <input type="checkbox" class="form-check-input">
                        <label class="form-check-label"></label> 
                    </div> 
                </td>`
        }
    },
    {
        name: 'chat_channel',
        data: 'chat_channel',
        mRender: function (data, type, row) {
            let chatChannel = ``;
            if (data != null) {
                chatChannel = `<strong>${data}</strong>`;
            } else {
                chatChannel = `-- No Chat Channel --`;
            }
            return chatChannel;
        }
    },
    {
        name: 'name',
        data: 'name',
        mRender: function (data, type, row) {
            return `
                <strong>${row.name}</strong> <br> 
                <span class="small">${row.username}</span>`
        }
    },
    {
        name: 'email',
        data: 'email',
    },
    {
        name: 'role_name',
        data: 'role_name',
    },
    {
        name: 'is_online',
        data: 'is_online',
        mRender: function (data, type, row) {
            let render = ``;
            if (data == true) {
                render = `<div class="badge badge-soft-success font-size-12">Online</div>`
            } else {
                render = `<div class="badge badge-soft-danger font-size-12">Offline</div>`
            }
            return render;
        }
    },
    {
        name: 'is_active',
        data: 'is_active',
        mRender: function (data, type, row) {
            let render = `<input type="checkbox" id="switch1" switch="none" ${data == true ? `checked` : ``} />
                            <label for="switch1" data-on-label="On" data-off-label="Off"></label>`;
            return render;
        }
    },
    {
        name: 'hashid',
        data: 'hashid',
        sortable: false,
        searchable: false,
        mRender: function (data) {
            var render = ``

            if(userPermissions.includes('update-users')){
                render += `
                    <button class="btn btn-outline-primary mx-1" data-toggle="edit" data-id="${data}"><i class="fa fa-edit"></i></button>
                `
            }

            if(userPermissions.includes('delete-users')){
                render += `
                    <button class="btn btn-outline-danger mx-1" data-toggle="delete" data-id="${data}"><i class="fa fa-trash"></i></button>
                `
            }

            return render
        }
    }
])
