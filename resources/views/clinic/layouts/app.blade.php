<!DOCTYPE html>
<html lang="en">

@include('clinic.layouts.head')

<body>

    {{-- Content --}}

    @yield('content')



    {{-- @include('clinic.layouts.footer') --}}

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/js/bootstrap.min.js"
        integrity="sha512-fHY2UiQlipUq0dEabSM4s+phmn+bcxSYzXP4vAXItBvBHU7zAM/mkhCZjtBEIJexhOMzZbgFlPLuErlJF2b+0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('clinic/assets/scripts/home.js') }}"></script>
</body>

</html>
