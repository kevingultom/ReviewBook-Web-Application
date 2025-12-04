@extends('layouts.master')

@section('title')
    Edit Profil
@endsection

@section('content')

<style>
    /* Full page blue background */
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #5a67d8 100%) !important;
        min-height: 100vh;
    }

    .main {
        background: transparent !important;
    }

    .starter-section {
        background: transparent !important;
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">Edit Profil</h2>

                    {{-- Validasi --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="/profile/{{ $profile->id }}" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf

                        <!-- Photo Upload -->
                        <div class="mb-4 text-center">
                            <label class="form-label fw-bold">Foto Profil</label>
                            <div class="mb-3">
                                @if($profile->photo)
                                    <img src="{{ url('profile_photos/' . $profile->photo) }}"
                                         alt="Current Photo"
                                         class="rounded-circle mb-2"
                                         width="100"
                                         height="100"
                                         style="object-fit: cover;">
                                @else
                                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                         alt="Default Avatar"
                                         class="rounded-circle mb-2"
                                         width="100"
                                         height="100">
                                @endif
                            </div>
                            <input type="file" class="form-control" name="photo" accept="image/png,image/jpeg,image/jpg">
                            <small class="text-muted">Format: .png, .jpg, .jpeg (Opsional)</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Umur</label>
                            <input type="number" class="form-control" name="age" value="{{ $profile->age }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Alamat</label>
                            <textarea class="form-control" name="address" rows="3" required>{{ $profile->address }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="/profile" class="btn btn-outline-danger btn-lg">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-success btn-lg">
                                 Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
