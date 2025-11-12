<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : 'collapsed' }}"
                href="{{ route('admin.dashboard') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li><!-- End Dashboard Nav -->
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('majors.*') ? 'active' : 'collapsed' }}"
                href="{{ route('majors.index') }}">
                <i class="bi bi-book"></i>
                <span>Majors</span>
            </a>
        </li><!-- End Majors Nav -->
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('doctors.*') ? 'active' : 'collapsed' }}"
                href="{{ route('doctors.index') }}">
                <i class="bi bi-person-lines-fill"></i>
                <span>Doctors</span>
            </a>
        </li><!-- End Doctors Nav -->
        {{-- <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('patients.*') ? 'active' : 'collapsed' }}"
                href="{{ route('patients.index') }}">
                <i class="bi bi-people-fill"></i>
                <span>Patients</span>
            </a>
        </li><!-- End Patients Nav --> --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.appointments') ? 'active' : 'collapsed' }}"
                href="{{ route('admin.appointments') }}">
                <i class="bi bi-calendar-check-fill"></i>
                <span>Appointments</span>
            </a>
        </li><!-- End Appointments Nav -->

    </ul>

</aside><!-- End Sidebar-->
