@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')
@section('content')

    <main id="main" class="main">

        <div class="pagetitle">
            <h1>Dashboard</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section dashboard">
            <div class="row">

                <!-- Left side columns -->
                <div class="col-lg-12">
                    <div class="row">

                        <!-- Total Majors Card -->
                        <div class="col-xxl-4 col-md-6">
                            <div class="card info-card sales-card">
                                <div class="card-body">
                                    <h5 class="card-title">Majors <span>| Total</span></h5>
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-journal-bookmark"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>{{ $totalMajor }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Total Major Card -->

                        <!-- Total Patients Card -->
                        <div class="col-xxl-4 col-md-6">
                            <div class="card info-card sales-card">
                                <div class="card-body">
                                    <h5 class="card-title">Patients <span>| Total</span></h5>
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-people"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>{{ $totalPatient }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Total Patients Card -->

                        <!-- Total Doctors Card -->
                        <div class="col-xxl-4 col-md-6">
                            <div class="card info-card sales-card">
                                <div class="card-body">
                                    <h5 class="card-title">Doctors <span>| Total</span></h5>
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-person-badge"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>{{ $totalDoctor }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Total Doctors Card -->

                        <!-- Total Appointment Card -->
                        <div class="col-xxl-4 col-md-6">
                            <div class="card info-card sales-card">
                                <div class="card-body">
                                    <h5 class="card-title">Appointment <span>| Total</span></h5>
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-calendar-check-fill"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6>{{ $totalAppointment }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Total Appointment Card -->

                        <!-- ======= Recent Appointments Card ======= -->
                        <div class="col-12">
                            <div class="card shadow-sm border-0">
                                <!-- Card Body -->
                                <div class="card-body pt-4">
                                    <h5 class="card-title fw-bold text-primary mb-3">
                                        Recent Appointments
                                    </h5>

                                    <!-- Table -->
                                    <div class="table-responsive">
                                        <table class="table align-middle table-striped table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th scope="col" class="text-center">#</th>
                                                    <th scope="col">Doctor</th>
                                                    <th scope="col">Major</th>
                                                    <th scope="col">Patient</th>
                                                    <th scope="col">Appointment Date</th>
                                                    <th scope="col">Appointment Time</th>
                                                    <th scope="col" class="text-center">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($recentAppointments as $index => $recentAppointment)
                                                    <tr>
                                                        <td class="text-center">{{ $index + 1 }}</td>
                                                        <td class="fw-semibold text-dark">
                                                            <i class="bi bi-person-circle me-1 text-primary"></i>
                                                            {{ $recentAppointment->doctor->name }}
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-info text-dark">
                                                                {{ $recentAppointment->doctor->major->name }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $recentAppointment->patient->name }}</td>
                                                        <td>{{ $recentAppointment->appointment_date }}</td>
                                                        <td>{{ $recentAppointment->appointment_time->format('h:i a') }}</td>
                                                        <td class="text-center">
                                                            @if ($recentAppointment->status == 'scheduled')
                                                                <span
                                                                    class="badge bg-warning text-dark px-3 py-2">Scheduled</span>
                                                            @elseif($recentAppointment->status == 'completed')
                                                                <span class="badge bg-success px-3 py-2">Completed</span>
                                                            @else
                                                                <span class="badge bg-danger px-3 py-2">Canceled</span>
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
                                        {{ $recentAppointments->links() }}
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- End Recent Appointments -->
                        <!-- ======= Top Doctors ======= -->
                        <div class="col-12">
                            <div class="card top-doctors overflow-auto shadow-sm border-0">
                                <!-- Card Body -->
                                <div class="card-body pb-0">
                                    <h5 class="card-title fw-bold text-primary">Top Doctors</h5>

                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th scope="col">Photo</th>
                                                    <th scope="col">Doctor</th>
                                                    <th scope="col">Major</th>
                                                    <th scope="col">Appointments</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($topDoctors as $doctor)
                                                    <tr>
                                                        <th scope="row">
                                                            <a href="#">
                                                                <img src="{{ asset('storage/' . $doctor->image) }}"
                                                                    alt="{{ $doctor->name }}" class="rounded-circle"
                                                                    width="45" height="45">
                                                            </a>
                                                        </th>
                                                        <td>
                                                            <a href="#" class="text-primary fw-semibold">
                                                                {{ $doctor->name }}
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-info text-dark">
                                                                {{ $doctor->major->name ?? 'N/A' }}
                                                            </span>
                                                        </td>
                                                        <td class="fw-bold">
                                                            {{ $doctor->appointments_count }}
                                                        </td>

                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center text-muted py-4">
                                                            <i class="bi bi-person-x fs-4 d-block mb-2"></i>
                                                            No doctor data available.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- End Top Doctors -->

                    </div>
                </div><!-- End Left side columns -->
            </div>
        </section>

    </main><!-- End #main -->
@endsection
