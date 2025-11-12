@extends('clinic.layouts.app')
@section('title', 'Majors')
@section('content')
    <div class="page-wrapper">
        @include('clinic.layouts.nav')
        @include('clinic.layouts.header')

        <div class="container" >
            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="fw-bold my-4 h4">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a class="text-decoration-none"
                            href="{{ route('patient.home') }}">{{ __('Clinic.home') }}</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Clinic.majors') }}</li>
                </ol>
            </nav>
            <div class="majors-grid">
                @foreach ($majors as $major)
                    <div class="card p-2" style="width: 18rem;">
                        {{-- <img src="assets/images/major.jpg" class="card-img-top rounded-circle card-image-circle" alt="major"> --}}
                        <div class="card-body d-flex flex-column gap-1 justify-content-center">
                            <h4 class="card-title fw-bold text-center"> {{ $major->name }} </h4>
                            <a href="{{ route('patient.doctorsByMajor', $major) }}"
                                class="btn btn-outline-primary card-button">{{ __('Clinic.browse_doctors') }}</a>
                        </div>
                    </div>
                @endforeach
            </div>


            <nav class="mt-5" aria-label="navigation">
                {{ $majors->links() }}
            </nav>
        </div>
    </div>

@endsection
