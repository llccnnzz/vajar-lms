// Get course ID from window variable or URL (avoid redeclaration)
var courseId = window.courseId || window.location.pathname.match(/\/classroom\/([^\/]+)/)[1];

// Check if DataTable is already initialized
if ($.fn.DataTable.isDataTable('#quizTable')) {
    $('#quizTable').DataTable().destroy();
}

var table = initDataTable('#quizTable', [
    {
        name: 'title',
        data: 'title',
    },
    {
        name: 'quiz_type',
        data: 'quiz_type',
        mRender: function (data, type, row) {
            if (data === 'semester') {
                return '<span class="badge bg-info">Penilaian Semester</span>';
            }
            return '<span class="badge bg-secondary">Quiz Reguler</span>';
        }
    },
    {
        name: 'description',
        data: 'description',
        mRender: function (data, type, row) {
            return data ? (data.length > 50 ? data.substring(0, 50) + '...' : data) : '-';
        }
    },
    {
        name: 'time_limit',
        data: 'time_limit',
        mRender: function (data, type, row) {
            return data ? data + ' menit' : 'Tidak ada batas';
        }
    },
    {
        name: 'max_attempts',
        data: 'max_attempts',
    },
    {
        name: 'passing_score',
        data: 'passing_score',
        mRender: function (data, type, row) {
            return data + '%';
        }
    },
    {
        name: 'is_active',
        data: 'is_active',
        mRender: function (data, type, row) {
            return `
                <span class="badge bg-${data ? 'success' : 'danger'}">
                    ${data ? 'Aktif' : 'Tidak Aktif'}
                </span>`;
        }
    },
    {
        name: 'start_date',
        data: 'start_date',
        mRender: function (data, type, row) {
            return data ? new Date(data).toLocaleDateString('id-ID') : '-';
        }
    },
    {
        name: 'end_date',
        data: 'end_date',
        mRender: function (data, type, row) {
            return data ? new Date(data).toLocaleDateString('id-ID') : '-';
        }
    },
    {
        name: 'questions_count',
        data: 'questions_count',
        mRender: function (data, type, row) {
            return data || 0;
        }
    },
    {
        name: 'attempts_count',
        data: 'attempts_count',
        mRender: function (data, type, row) {
            return data || 0;
        }
    },
    {
        name: 'hashid',
        data: 'hashid',
        sortable: false,
        searchable: false,
        mRender: function (data) {
            var render = ``

            if (userPermissions.includes('read-quiz')) {
                render += `
                    <a href="/teacher/classroom/${courseId}/quizzes/${data}" class="btn btn-sm btn-info waves-effect waves-light" data-toggle="ajax">
                        <i class="bx bx-show"></i>
                    </a>
                `
            }

            if (userPermissions.includes('update-quiz')) {
                render += `
                    <a href="/teacher/classroom/${courseId}/quizzes/${data}/edit" class="btn btn-sm btn-warning waves-effect waves-light" data-toggle="ajax">
                        <i class="bx bx-edit"></i>
                    </a>
                `
            }

            if (userPermissions.includes('delete-quiz')) {
                render += `
                    <button class="btn btn-sm btn-danger waves-effect waves-light" data-toggle="delete" data-id="${data}">
                        <i class="bx bx-trash"></i>
                    </button>
                `
            }

            return render
        }
    }
], function () {
});
