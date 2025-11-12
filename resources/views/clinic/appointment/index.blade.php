@extends('clinic.layouts.app')

@section('title', 'My Appointments')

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
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Clinic.majors') }}</li>
                </ol>
            </nav>
            <!-- End Page Title -->

            <section class="section mt-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h5 class="card-title">Your Bookings</h5>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('Clinic.doctor') }}</th>
                                        <th>{{ __('Clinic.major') }}</th>
                                        <th>{{ __('Clinic.Date') }}</th>
                                        <th>{{ __('Clinic.Time') }}</th>
                                        <th>{{ __('Clinic.Status') }}</th>
                                        <th>{{ __('Clinic.Notes') }}</th>
                                        <th>{{ __('Clinic.Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($appointments as $index => $appointment)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="{{ asset('storage/' . $appointment->doctor->image) }}"
                                                        alt="Doctor" class="rounded-circle" width="40" height="40"
                                                        style="object-fit: cover;">
                                                    <span>{{ $appointment->doctor->name }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $appointment->doctor->major->name }}</td>
                                            <td>{{ $appointment->appointment_date }}</td>
                                            <td>{{ $appointment->appointment_time->format('h:i A') }}</td>
                                            <td>
                                                @if ($appointment->status === 'scheduled')
                                                    <span class="badge bg-warning text-dark">scheduled</span>
                                                @elseif ($appointment->status === 'completed')
                                                    <span class="badge bg-success">Accepted</span>
                                                @else
                                                    <span class="badge bg-danger">Rejected</span>
                                                @endif
                                            </td>
                                            <td>{{ $appointment->notes ?? '-' }}</td>
                                            <td>
                                                @if ($appointment->status === 'scheduled')
                                                    <form action="{{ route('patient.appointments.destroy', $appointment) }}"
                                                        method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm"
                                                            onclick="return confirm('Are you sure you want to cancel this appointment?')">
                                                            Cancel
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-muted">No Actions Available</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">
                                                <i class="bi bi-calendar-x"></i> No Appointments Yet
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $appointments->links() }}
                        </div>
                    </div>
                </div>
            </section>
        </div>
    @endsection
