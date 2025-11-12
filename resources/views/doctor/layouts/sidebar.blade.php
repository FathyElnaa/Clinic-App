<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('doctor.index') ? 'active' : 'collapsed' }}"
                href="{{ route('doctor.index') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li><!-- End Dashboard Nav -->
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('doctor.appointments.*') ? 'active' : 'collapsed' }}"
                href="{{ route('doctor.appointments') }}">
                <i class="bi bi-calendar-check"></i>
                <span>Appointments</span>
            </a>
        </li><!-- End Appointments Nav -->

        @php
            $doctor = Auth::user()?->doctor
        @endphp
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('doctor.information.*') ? 'active' : 'collapsed' }}"
                href="{{ route('doctor.information.show',$doctor) }}">
                <i class="bi bi-info-circle"></i>
                <span>Information</span>
            </a>
        </li><!-- End Information Nav -->


    </ul>

</aside><!-- End Sidebar-->
