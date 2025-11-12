@extends('clinic.layouts.app')
@section('title', 'Home')
@section('content')
    <div class="page-wrapper">
        @include('clinic.layouts.nav')
        @include('clinic.layouts.header')

        <div class="container">
            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="fw-bold my-4 h4">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a class="text-decoration-none"
                            href="{{ route('patient.home') }}">{{ __('Clinic.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Clinic.doctors') }}</li>
                </ol>
            </nav>
            <div class="doctors-grid">
                @forelse($doctors as $doctor)
                    <div class="card p-2" style="width: 18rem;">
                        <img src="{{ asset('storage/' . $doctor->image) }}"
                            class="card-img-top rounded-circle card-image-circle" alt="major">
                        <div class="card-body d-flex flex-column gap-1 justify-content-center">
                            <h4 class="card-title fw-bold text-center">{{ $doctor?->name }}</h4>
                            <h6 class="card-title fw-bold text-center">{{ $doctor?->major?->name }}</h6>
                            <a href="{{ route('patient.appointments.create',$doctor) }}"
                                class="btn btn-outline-primary card-button">{{ __('Clinic.Book_Appointment') }}</a>
                        </div>
                    </div>
                @empty
                    <p class="text-center fw-bold fs-4">No Doctors Found</p>
                @endforelse
            </div>
            <nav class="mt-5" aria-label="navigation">
                {{ $doctors->links() }}
            </nav>
        </div>
    </div>
@endsection
