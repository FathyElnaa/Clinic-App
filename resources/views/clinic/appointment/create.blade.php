@extends('clinic.layouts.app')
{{-- @extends('clinic.layouts.app') --}}

@section('title', 'Create Appointment')

@section('content')
    <div class="page-wrapper">
        @include('clinic.layouts.nav')
        @include('clinic.layouts.header')

        <div class="container">
            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="fw-bold my-4 h4">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a class="text-decoration-none"
                            href="{{ route('patient.home') }}">{{ __('Clinic.home') }}</a>
                    </li>
                    {{-- <li class="breadcrumb-item"><a class="text-decoration-none"
                            href="{{ route('patient.doctorsByMajor', $doctor->major) }}">{{ __('Clinic.doctors') }}</a>
                    </li> --}}
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Clinic.book_appointment') }}</li>
                </ol>
            </nav>
            <!-- End Page Title -->
            <div class="card shadow-sm border-0 mb-5">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">{{ __('Clinic.book_appointment_with') }} {{ $doctor->name }}</h5>
                    <form action="{{ route('patient.appointments.store', $doctor) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="date" class="form-label">{{ __('Clinic.select_date') }}</label>
                            <input type="date" class="form-control" id="date" name="appointment_date" required>
                        </div>
                        <div class="mb-3">
                            <label for="time" class="form-label">{{ __('Clinic.select_time') }}</label>
                            <input type="time" class="form-control" id="time" name="appointment_time" required>
                        </div>
                        <div class="mb-3">
                            <label for="notes" class="form-label">{{ __('Clinic.additional_notes') }}</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('Clinic.book_appointment') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

