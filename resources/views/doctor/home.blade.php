@extends('doctor.layouts.app')

@section('title', 'Doctor Dashboard')

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Doctor Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('doctor.index') }}">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
        <div class="row">

            <!-- ======= Doctor Statistics Cards ======= -->
            <div class="col-lg-12">
                <div class="row">

                    <!-- Total Patients -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card customers-card">
                            <div class="card-body">
                                <h5 class="card-title">Patients <span>| Total</span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-people"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>{{ $totalPatients }}</h6>
                                        <span class="text-muted small pt-2">Unique patients who booked</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Total Patients -->

                    <!-- Total Appointments -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card revenue-card">
                            <div class="card-body">
                                <h5 class="card-title">Appointments <span>| Total</span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>{{ $totalAppointments }}</h6>
                                        <span class="text-muted small pt-2">All-time bookings</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Total Appointments -->

                    <!-- Today’s Appointments -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card sales-card">
                            <div class="card-body">
                                <h5 class="card-title">Today’s Appointments <span>| {{ now()->format('M d, Y') }}</span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-clock-history"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>{{ $todayAppointments }}</h6>
                                        <span class="text-muted small pt-2">Scheduled for today</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Today’s Appointments -->

                </div>
            </div>
            <!-- ======= End Doctor Statistics Cards ======= -->


            <!-- ======= Recent Appointments ======= -->
            <div class="col-12">
                <div class="card shadow-sm border-0 recent-sales overflow-auto">

                    <div class="filter">
                        <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <li class="dropdown-header text-start"><h6>Filter</h6></li>
                            <li><a class="dropdown-item" href="#">Today</a></li>
                            <li><a class="dropdown-item" href="#">This Month</a></li>
                            <li><a class="dropdown-item" href="#">This Year</a></li>
                        </ul>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title fw-bold text-primary">Recent Appointments <span class="text-muted small">| Latest</span></h5>

                        <div class="table-responsive">
                            <table class="table align-middle table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Patient</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentAppointments as $index => $appointment)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td><i class="bi bi-person-circle text-primary me-1"></i> {{ $appointment->patient->name }}</td>
                                            <td>{{ $appointment->appointment_date->format('d M Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</td>
                                            <td>
                                                @if ($appointment->status == 'scheduled')
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @elseif ($appointment->status == 'completed')
                                                    <span class="badge bg-success">completed</span>
                                                @else
                                                    <span class="badge bg-danger">Canceled</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                <i class="bi bi-calendar-x fs-4 d-block mb-2"></i>
                                                No recent appointments found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
            <!-- ======= End Recent Appointments ======= -->

        </div>
    </section>
</main>
@endsection
