@extends('admin.layouts.app')

@section('title', 'Create Major')
@section('content')
    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Create New Major</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('majors.index') }}">Majors</a></li>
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
                            <h5 class="card-title">Add New Major</h5>
                            <form action="{{ route('majors.store') }}" method="POST" novalidate>
                                @csrf
                                <div class="mb-3">
                                    <label for="name" class="form-label">Major Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Create Major</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
