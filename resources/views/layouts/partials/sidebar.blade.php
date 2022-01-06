<ul class="metismenu list-unstyled" id="side-menu">
    <li class="menu-title" data-key="t-menu">Menu</li>
    
    <li>
        <a href="{{ route('dashboard') }}" data-toggle="ajax">
            <i data-feather="home"></i>
            <span data-key="t-dashboard">Dashboard</span>
        </a>
    </li>
    
    <li class="menu-title" data-key="t-application">Application</li>

    <li>
        <a href="javascript: void(0)" class="has-arrow">
            <i data-feather="user"></i>
            <span data-key="t-management-users">Management Users</span>
        </a>
        <ul class="submenu" aria-expanded="false">
            <li><a href="{{ route('users') }}" data-toggle="ajax">Users</a></li>
            <li><a href="b.html" data-toggle="ajax">Roles</a></li>
        </ul>
    </li>

</ul>