@extends('doctor.layouts.app')

@section('title', 'Appointment Dashboard')
@section('content')
    <main id="main" class="main">

        <div class="pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Appointments</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('doctor.index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Appointments</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Page Title -->

        <section class="section mt-3">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title">All Appointments</h5>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Patient</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Notes</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($appointments as $index => $appointment)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>{{ $appointment->patient?->name ?? 'N/A' }}</td>
                                        <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>
                                        <td>{{ $appointment->appointment_time->format('h:i A') }}</td>
                                        <td>
                                            @if ($appointment->status === 'scheduled')
                                                <span class="badge bg-warning text-dark">scheduled</span>
                                            @elseif ($appointment->status === 'completed')
                                                <span class="badge bg-success">completed</span>
                                            @else
                                                <span class="badge bg-danger">Rejected</span>
                                            @endif
                                        </td>
                                        <td>{{ $appointment->notes ?? '-' }}</td>
                                        <td>
                                            @if ($appointment->status === 'scheduled')

                                                <form action="{{ route('doctor.appointments.complete', $appointment) }}"
                                                    method="post">
                                                    @csrf
                                                    @if ($appointment->status === 'scheduled')
                                                        <button type="submit" class="btn btn-sm btn-success mb-1"
                                                            onclick="return confirm('Are you sure you want to mark this appointment as completed?')">Complete</button>
                                                    @endif
                                                </form>

                                                <form action="{{ route('doctor.appointments.cancel', $appointment) }}"
                                                    method="post">
                                                    @csrf
                                                    @if ($appointment->status === 'scheduled')
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Are you sure you want to cancel this appointment?')">Cancel</button>
                                                    @endif
                                                </form>

                                            @else
                                                <span class="text-muted">No Actions Available</span>
                                            @endif
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            <i class="bi bi-calendar-x"></i> No Appointments Found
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
    </main>
@endsection
