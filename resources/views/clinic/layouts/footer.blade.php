<footer class="container-fluid bg-blue text-white py-3">
        <div class="row gap-2">

            <div class="col-sm order-sm-1">
                <h1 class="h1">{{ __('Clinic.About Us') }}</h1>
                <p>{{ __('Clinic.Lorem ipsum, dolor sit amet consectetur adipisicing elit.') }}</p>
            </div>
            <div class="col-sm order-sm-2">
                <h1 class="h1">{{ __('Clinic.Links') }}</h1>
                <div class="links d-flex gap-2 flex-wrap">
                    <a href="{{ route('patient.home') }}" class="link text-white">{{ __('Clinic.home') }}</a>
                    <a href="{{ route('patient.majors') }}" class="link text-white">{{ __('Clinic.majors') }}</a>
                    <a href="./doctors/index.html" class="link text-white">{{ __('Clinic.doctors') }}</a>
                    <a href="./login.html" class="link text-white">Login</a>
                    <a href="./register.html" class="link text-white">Register</a>
                    <a href="./contact.html" class="link text-white">Contact</a>
                </div>
            </div>
        </div>
    </footer>
