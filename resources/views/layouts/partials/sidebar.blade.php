<ul class="metismenu list-unstyled" id="side-menu">
    @canany(['read-dashboard'])
        <li class="menu-title" data-key="t-menu">Home</li>
    @endcanany
    <li>
        <a href="{{ route('dashboard') }}" data-toggle="ajax">
            <i data-feather="home"></i>
            <span data-key="t-dashboard">Dashboard</span>
        </a>
    </li>
    @canany(['create-majors', 'read-class-groups', 'read-study-years', 'read-teacher', 'read-subjects'])
        <li class="menu-title" data-key="t-application">Application</li>
    @endcanany
    @canany(['create-majors', 'read-class-groups', 'read-study-years', 'read-teacher', 'read-subjects'])
        <li>
            <a href="javascript: void(0)" class="has-arrow">
                <i data-feather="grid"></i>
                <span data-key="t-master-data">Master Data</span>
            </a>
            <ul class="submenu" aria-expanded="false">
                @can('create-majors')
                    <li><a href="{{ route('majors') }}" data-toggle="ajax">Data Jurusan</a></li>
                @endcan
                @can('read-class-groups')
                    <li><a href="{{ route('class-groups') }}" data-toggle="ajax">Data Kelas</a></li>
                @endcan
                @can('read-study-years')
                    <li><a href="{{ route('study-years') }}" data-toggle="ajax">Data Tahun Ajaran</a></li>
                @endcan
                @can('read-teacher')
                    <li><a href="{{ route('teacher') }}" data-toggle="ajax">Data Guru</a></li>
                @endcan
                <li><a href="#" data-toggle="ajax">Data Siswa</a></li>
                @can('read-subjects')
                    <li><a href="{{ route('subjects') }}" data-toggle="ajax">Data Mata Pelajaran</a></li>
                @endcan
                <li><a href="#" data-toggle="ajax">Data Shift</a></li>
                <li><a href="#" data-toggle="ajax">Data Kelas Siswa</a></li>
            </ul>
        </li>
    @endcanany
    <li>
        <a href="javascript: void(0)" class="has-arrow">
            <i data-feather="bookmark"></i>
            <span data-key="t-course">Course</span>
        </a>
        <ul class="submenu" aria-expanded="false">
            <li><a href="#" data-toggle="ajax">Course Berjalan</a></li>
        </ul>
    </li>
    @canany(['read-users', 'read-roles'])
        <li>
            <a href="javascript: void(0)" class="has-arrow">
                <i data-feather="user"></i>
                <span data-key="t-management-users">Management Users</span>
            </a>
            <ul class="submenu" aria-expanded="false">
                @can('read-users')
                    <li><a href="{{ route('users') }}" data-toggle="ajax">Users</a></li>
                @endcan
                <li><a href="#" data-toggle="ajax">Roles</a></li>
            </ul>
        </li>
    @endcanany
    @canany(['read-settings'])
        <li>
            <a href="javascript: void(0)" class="has-arrow">
                <i data-feather="settings"></i>
                <span data-key="t-settings">Settings</span>
            </a>
            <ul class="submenu" aria-expanded="false">
                @can('read-settings')
                    <li><a href="{{ route('settings') }}" data-toggle="ajax">Pengaturan</a></li>
                @endcan
                <li><a href="#" data-toggle="ajax">Hari Libur</a></li>
            </ul>
        </li>
    @endcanany
</ul>
