@extends('admin.layouts.app')

@section('title', 'Appointments')

@section('content')
    <main id="main" class="main">

        <div class="pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Appointments</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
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
                                    <th>Doctor</th>
                                    <th>Major</th>
                                    <th>Patient</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Notes</th>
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
                                        <td>{{ $appointment->patient?->name ?? 'N/A' }}</td>
                                        <td>{{ $appointment->appointment_date }}</td>
                                        <td>{{ $appointment->appointment_time->format('H:I A') }}</td>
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
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            <i class="bi bi-calendar-x">No Appointments Found</i>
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
