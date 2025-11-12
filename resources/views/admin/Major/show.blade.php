@extends('admin.layouts.app')

@section('title', 'Majors Management')
@section('content')
    <main id="main" class="main">
        <div class="pagetitle">
            <h1>Major Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('majors.index') }}">Majors</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ol>
            </nav>
        </div>
        <!-- End Page Title -->
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Major Information</h5>
                            <table class="table">
                                <tr>
                                    <th>ID</th>
                                    <td>{{ $major->id }}</td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $major->name }}</td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $major->created_at->format('Y-m-d') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated At</th>
                                    <td>{{ $major->updated_at->format('Y-m-d') }}</td>
                                </tr>
                            </table>
                            <a href="{{ route('majors.index') }}" class="btn btn-secondary">Back to Majors List</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
