<nav class="navbar navbar-expand-lg navbar-expand-md bg-primary sticky-top">
    <div class="container">
        <div class="navbar-brand">
            <a class="fw-bold text-white m-0 text-decoration-none h3" href="{{ route('patient.home') }}">VCare</a>
        </div>

        <button class="navbar-toggler btn-outline-light border-0 shadow-none" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
            <div class="d-flex gap-3 flex-wrap justify-content-center align-items-center" role="group">
                @if (Auth::user())
                    <a class="btn btn-outline-light navigation--button" href="{{ route('patient.home') }}">{{ __('Clinic.home') }}</a>
                    <a class="btn btn-outline-light navigation--button" href="{{ route('patient.majors') }}">{{ __('Clinic.majors') }}</a>
                    <a class="btn btn-outline-light navigation--button" href="{{ route('patient.allDoctors') }}">{{ __('Clinic.doctors') }}</a>
                    <a class="btn btn-outline-light navigation--button" href="{{ route('patient.appointments.index') }}">{{ __('Clinic.appointments') }}</a>
                    <form action="{{ route('logout') }}" method="post" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light navigation--button">{{ __('Clinic.Logout') }}</button>
                    </form>
                @else
                    <a class="btn btn-outline-light navigation--button" href="{{ route('login') }}">{{ __('Clinic.Login') }}</a>
                    <a class="btn btn-outline-light navigation--button" href="{{ route('register') }}">{{ __('Clinic.Register') }}</a>
                @endif

                <!-- 🔽 زر اللغة بدون JS -->
                <div class="dropdown">
                    <button class="btn btn-outline-light dropdown-toggle" type="button">
                        {{ __('Clinic.language') }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end bg-white shadow">
                        <li><a class="dropdown-item" href="{{ route('En') }}">English</a></li>
                        <li><a class="dropdown-item" href="{{ route('Ar') }}">العربية</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- ✅ CSS لفتح القائمة بدون JavaScript -->
<style>
.dropdown:hover .dropdown-menu {
    display: block;
    margin-top: 0;
}
.dropdown-menu a:hover {
    background-color: #f0f0f0;
}
</style>
