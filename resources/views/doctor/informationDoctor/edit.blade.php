@extends('doctor.layouts.app')

@section('title', 'Edit Doctor')

@section('content')
<main id="main" class="main">

    <div class="pagetitle d-flex justify-content-between align-items-center">
        <div>
            <h1>Edit Doctor</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('doctor.index') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('doctor.information.show',$doctor) }}">Information</a></li>
                    <li class="breadcrumb-item active">Edit</li>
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

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">Update Doctor Information</h5>

                        <form action="{{ route('doctor.information.update', $doctor) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            <div class="mb-3 text-center">
                                <img src="{{ asset('storage/' . $doctor->image) }}"
                                     alt="Doctor Image"
                                     class="rounded-circle shadow-sm mb-2"
                                     width="120" height="120"
                                     style="object-fit: cover;">
                                <div class="small text-muted">Current Photo</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Doctor Name</label>
                                <input type="text" name="name" value="{{ old('name', $doctor->name) }}" class="form-control @error('name') is-invalid @enderror">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" value="{{ old('email', $doctor->user?->email) }}" class="form-control @error('email') is-invalid @enderror">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Major</label>
                                <select name="major_id" class="form-select @error('major_id') is-invalid @enderror">
                                    <option value="">-- Select Major --</option>
                                    @foreach ($majors as $major)
                                        <option value="{{ $major->id }}" {{ old('major_id', $doctor->major_id) == $major->id ? 'selected' : '' }}>
                                            {{ $major->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('major_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Bio</label>
                                <textarea name="bio" rows="3" class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $doctor->bio) }}</textarea>
                                @error('bio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Update Image (optional)</label>
                                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Available Days</label>
                                @php
                                    $availableDays = json_decode($doctor->available_days ?? '[]');
                                    $days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
                                @endphp
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($days as $day)
                                        <div class="form-check">
                                            <input type="checkbox" name="available_days[]" value="{{ $day }}"
                                                id="day_{{ $day }}"
                                                class="form-check-input"
                                                {{ in_array($day, $availableDays) ? 'checked' : '' }}>
                                            <label for="day_{{ $day }}" class="form-check-label">{{ $day }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Available Times</label>
                                @php
                                    $available_times = json_decode($doctor->available_times ?? '[]');
                                    $times = ['9:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00','19:00','20:00','21:00'];
                                @endphp
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($times as $time)
                                        <div class="form-check">
                                            <input type="checkbox" name="available_times[]" value="{{ $time }}"
                                                class="form-check-input"
                                                {{ in_array($time, $available_times) ? 'checked' : '' }}>
                                            <label for="day_{{ $time }}" class="form-check-label">{{ $time }}</label>
                                        </div>
                                    @endforeach
                                </div>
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
