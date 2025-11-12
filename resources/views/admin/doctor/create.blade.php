@extends('admin.layouts.app')

@section('title', 'Create Doctor')
@section('content')
    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Create New Doctor</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('doctors.index') }}">Doctors</a></li>
                    <li class="breadcrumb-item active">Create</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Add New Doctor</h5>
                            <form action="{{ route('doctors.store') }}" method="POST" enctype="multipart/form-data"
                                novalidate>
                                @csrf

                                <!-- Personal Information Section -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <h6 class="card-subtitle mb-3 text-primary">Personal Information</h6>
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Doctor Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                                id="name" name="name" value="{{ old('name') }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email Address <span
                                                    class="text-danger">*</span></label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                id="email" name="email" value="{{ old('email') }}" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password <span
                                                    class="text-danger">*</span></label>
                                            <input type="password"
                                                class="form-control @error('password') is-invalid @enderror" id="password"
                                                name="password" required>
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Password must be at least 8 characters long.</div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Phone Number</label>
                                            <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                                id="phone" name="phone" value="{{ old('phone') }}">
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <h6 class="card-subtitle mb-3 text-primary">Professional Information</h6>
                                        <div class="mb-3">
                                            <label for="major_id" class="form-label">Major <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select @error('major_id') is-invalid @enderror"
                                                id="major_id" name="major_id" required>
                                                <option value="">Select Major</option>
                                                @foreach ($majors as $major)
                                                    <option value="{{ $major->id }}"
                                                        {{ old('major_id') == $major->id ? 'selected' : '' }}>
                                                        {{ $major->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('major_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="image" class="form-label">Profile Image</label>
                                            <input type="file" class="form-control @error('image') is-invalid @enderror"
                                                id="image" name="image" accept="image/*">
                                            @error('image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Recommended size: 300x300 pixels. Max file size: 2MB.
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="bio" class="form-label">Professional Bio</label>
                                            <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio" rows="3"
                                                placeholder="Brief professional background...">{{ old('bio') }}</textarea>
                                            @error('bio')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Availability Section -->
                                <div class="row mb-4 mt-4">
                                    <h6 class="card-subtitle mb-3 text-primary">Availability</h6>

                                    <div class="col-md-6">
                                        <label class="form-label">Available Days</label>
                                        <div class="days-checkbox-container">
                                            @php
                                                $days = [
                                                    'Sunday',
                                                    'Monday',
                                                    'Tuesday',
                                                    'Wednesday',
                                                    'Thursday',
                                                    'Friday',
                                                    'Saturday',
                                                ];
                                            @endphp
                                            <div class="row">
                                                @foreach ($days as $day)
                                                    <div class="col-6 col-sm-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="available_days[]" value="{{ $day }}"
                                                                id="day_{{ $day }}">
                                                            <label class="form-check-label"
                                                                for="day_{{ $day }}">
                                                                {{ $day }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Available Times</label>
                                        <div class="days-checkbox-container times-container">
                                            @php
                                                $times = [
                                                    '09:00',
                                                    '10:00',
                                                    '11:00',
                                                    '12:00',
                                                    '13:00',
                                                    '14:00',
                                                    '15:00',
                                                    '16:00',
                                                    '17:00',
                                                    '18:00',
                                                    '19:00',
                                                    '20:00',
                                                    '21:00'
                                                ];
                                            @endphp
                                            <div class="row">
                                                @foreach ($times as $time)
                                                    <div class="col-6 col-sm-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="available_times[]" value="{{ $time }}"
                                                                id="time_{{ $time }}">
                                                            <label class="form-check-label"
                                                                for="time_{{ $time }}">
                                                                {{ $time }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-top">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-person-plus-fill me-1"></i>Create Doctor
                                    </button>
                                    <a href="{{ route('doctors.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left me-1"></i>Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('styles')
    <style>
        .days-checkbox-container {
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 1.25rem;
            background-color: #f8f9fa;
        }

        .form-check {
            margin-bottom: 0.5rem;
        }

        .day-short {
            color: #6c757d;
            font-size: 0.875rem;
        }

        .day-full {
            font-weight: 500;
        }

        .card-subtitle {
            font-weight: 600;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 0.5rem;
        }

        .times-container .form-label {
            font-weight: 500;
        }
    </style>
@endpush
