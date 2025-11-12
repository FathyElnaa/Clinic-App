@extends('doctor.layouts.app')

@section('title', 'Doctor Details')

@section('content')
    <main id="main" class="main">

        <div class="pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Doctor Details</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('doctor.index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item">Information</li>
                    </ol>
                </nav>
            </div>
            <a href="{{ route('doctor.index') }}" class="btn btn-secondary shadow-sm">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
        <!-- End Page Title -->

        <section class="section mt-3">

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="card shadow-sm border-0 position-relative">
                        <div class="card-body text-center p-4">

                            <!-- زر التعديل في الزاوية -->
                            <a href="{{ route('doctor.information.edit', $doctor) }}"
                               class="btn btn-sm btn-outline-warning position-absolute"
                               style="top: 15px; right: 15px;">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <!-- نهاية زر التعديل -->

                            <div class="mb-3 mt-2">
                                <img src="{{ asset('storage/' . $doctor->image) }}" alt="Doctor Image"
                                    class="rounded-circle border shadow-sm" width="150" height="150"
                                    style="object-fit: cover;">
                            </div>

                            <h4 class="fw-bold mb-1">{{ $doctor->name }}</h4>
                            <p class="text-muted mb-2">{{ $doctor->user?->email }}</p>
                            <p class="text-primary fw-semibold">
                                {{ $doctor->major?->name ?? 'No Major Assigned' }}
                            </p>

                            <hr>

                            <div class="text-start mt-4">
                                <h5 class="fw-semibold">Bio</h5>
                                <p class="text-muted">{{ $doctor->bio ?? 'No bio provided.' }}</p>

                                <h5 class="fw-semibold mt-4">Available Days</h5>
                                @php
                                    $days = json_decode($doctor?->available_days ?? '[]');
                                @endphp
                                @forelse ($days as $day)
                                    <span class="badge bg-info text-dark me-1 mb-1">{{ $day }}</span>
                                @empty
                                    <span class="text-muted">No available days.</span>
                                @endforelse

                                <h5 class="fw-semibold mt-4">Available Times</h5>
                                @php
                                    $times = json_decode($doctor?->available_times ?? '[]');
                                @endphp
                                @forelse ($times as $time)
                                    <span class="badge bg-secondary me-1 mb-1">{{ $time }}</span>
                                @empty
                                    <span class="text-muted">No available times.</span>
                                @endforelse

                                <hr>

                                <table class="table table-borderless mt-3">
                                    <tr>
                                        <th class="text-start">Created At:</th>
                                        <td class="text-end">{{ $doctor->created_at->format('Y-m-d H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-start">Updated At:</th>
                                        <td class="text-end">{{ $doctor->updated_at->format('Y-m-d H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>
@endsection
