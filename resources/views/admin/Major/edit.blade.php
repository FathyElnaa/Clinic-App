@extends('admin.layouts.app')

@section('title', 'Edit Major')
@section('content')
    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Edit Major</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('majors.index') }}">Majors</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Edit Major</h5>
                            <form action="{{ route('majors.update', $major) }}" method="POST" novalidate>
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="name" class="form-label">Major Name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ $major->name }}" required>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-warning px-4">
                                        <i class="bi bi-check-circle"></i> Update Doctor
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
