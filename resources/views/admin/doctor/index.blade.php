@extends('admin.layouts.app')

@section('title', 'Doctors Management')

@section('content')
<main id="main" class="main">
    <div class="pagetitle d-flex justify-content-between align-items-center">
        <div>
            <h1>Doctors Management</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Doctors</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('doctors.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle"></i> Add New Doctor
        </a>
    </div>
    <!-- End Page Title -->

    <x-alert/>

    <section class="section mt-4">
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title">Doctors List</h5>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Bio</th>
                                        <th>Phone</th>
                                        <th>Image</th>
                                        <th>Available Days</th>
                                        <th>Available Times</th>
                                        <th>Created At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($doctors as $index => $doctor)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $doctor->name }}</td>
                                            <td>{{ $doctor->user?->email }}</td>
                                            <td>{{ Str::limit($doctor->bio, 30) }}</td>
                                            <td>{{ $doctor?->phone }}</td>
                                            <td>
                                                <img src="{{ asset('storage/' . $doctor->image) }}"
                                                     alt="Doctor Image"
                                                     class="rounded-circle"
                                                     width="50" height="50"
                                                     style="object-fit: cover;">
                                            </td>
                                            <td>
                                                <span class="badge bg-info text-dark">
                                                    {{ implode(', ', json_decode($doctor?->available_days ?? '[]')) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    {{ implode(', ', json_decode($doctor?->available_times ?? '[]')) }}
                                                </span>
                                            </td>
                                            <td>{{ $doctor->created_at->format('Y-m-d') }}</td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <a href="{{ route('doctors.show', $doctor) }}"
                                                       class="btn btn-sm btn-outline-info">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="{{ route('doctors.edit', $doctor) }}"
                                                       class="btn btn-sm btn-outline-warning">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <form action="{{ route('doctors.destroy', $doctor) }}"
                                                          method="POST" onsubmit="return confirm('Are you sure?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4 text-muted">
                                                <i class="bi bi-exclamation-circle"></i> No Doctors Found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $doctors->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
