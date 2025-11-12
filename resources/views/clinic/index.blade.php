@extends('clinic.layouts.app')
@section('title', 'Home')
@section('content')
    <div class="page-wrapper">
        @include('clinic.layouts.nav')
        @include('clinic.layouts.header')
        <div class="container">
            <h2 class="h1 fw-bold text-center my-4">{{ __('Clinic.majors') }}</h2>
            <div class="d-flex flex-wrap gap-4 justify-content-center">
                @forelse ($majors as $major)
                    <div class="card p-2" style="width: 18rem;">
                        {{-- <img src="{{ asset('clinic/assets/images/major.jpg') }}" class="card-img-top rounded-circle card-image-circle" alt="major"> --}}
                        <div class="card-body d-flex flex-column gap-1 justify-content-center">
                            <h4 class="card-title fw-bold text-center">{{ $major->name }}</h4>
                            <a href="{{ route('patient.doctorsByMajor',$major) }}" class="btn btn-outline-primary card-button">{{ __('Clinic.browse_doctors') }}</a>
                        </div>
                    </div>
                @empty
                    <p class="h4">{{ __('Clinic.No majors available at the moment.') }}</p>
                @endforelse
            </div>
            <h2 class="h1 fw-bold text-center my-4">doctors</h2>
            <section class="splide home__slider__doctors mb-5">
                <div class="splide__track ">
                    <ul class="splide__list">
                        @foreach ($doctors as $doctor)
                        <li class="splide__slide">
                            <div class="card p-2" style="width: 18rem;">
                                <img src="{{ asset('storage/' . $doctor->image) }}"
                                class="card-img-top rounded-circle card-image-circle" alt="major">
                                <div class="card-body d-flex flex-column gap-1 justify-content-center">
                                    <h4 class="card-title fw-bold text-center">{{ $doctor->name }}</h4>
                                    <h6 class="card-title fw-bold text-center">{{ $doctor->major->name }}</h6>
                                    <a href="{{ route('patient.appointments.create',$doctor) }}" class="btn btn-outline-primary card-button">{{ __('Clinic.Book_Appointment') }}</a>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        </div>
        <div class="banner container d-block d-lg-grid d-md-block d-sm-block">
            @for ($i = 0; $i < 4; $i++)

            <div class="info">
                <div class="info__details">
                    <img src="https://d1aovdz1i2nnak.cloudfront.net/vezeeta-web-reactjs/55619/_next/static/images/medical-care-icon.svg"
                        alt="" width="50" height="50">
                    <h4 class="title m-0">
                        {{ __('Clinic.everything you need is found at VCare.') }}
                    </h4>
                    <p class="content">
                        {{ __('Clinic.search for a doctor and book an appointment in a hospital, clinic, home visit or even by phone, you can also order medicine or book a surgery.') }}
                    </p>
                </div>
            </div>
            @endfor
            <div class="bottom--left bottom--content bg-blue text-white">
                <h4 class="title">download the application now</h4>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Delectus facere eveniet in id, quod
                    explicabo minus ut, sint possimus, fuga voluptas. Eius molestias eveniet labore ullam magnam sequi
                    possimus quaerat!</p>
                <div class="app-group">
                    <div class="app"><img
                            src="https://d1aovdz1i2nnak.cloudfront.net/vezeeta-web-reactjs/55619/_next/static/images/google-play-logo.svg"
                            alt="">Google Play</div>
                    <div class="app"><img
                            src="https://d1aovdz1i2nnak.cloudfront.net/vezeeta-web-reactjs/55619/_next/static/images/apple-logo.svg"
                            alt="">App Store</div>
                </div>
            </div>
            <div class="bottom--right bg-blue text-white">
                <img src="{{ asset('clinic/assets/images/banner.jpg') }}" class="img-fluid banner-img">
            </div>
        </div>
    </div>
@endsection
