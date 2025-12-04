@extends('layouts.master')

@section('title')
    Buat Profil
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

<div class="container mt-4">
    <h2 class="text-center mb-4">Buat Profil</h2>

    <form method="POST" action="/profile" enctype="multipart/form-data">
        @csrf

        {{-- Validasi --}}
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="mb-3 text-center">
            <label class="form-label fw-bold">Foto Profil</label>
            <input type="file" class="form-control" name="photo" accept="image/png,image/jpeg,image/jpg">
            <small class="text-muted">Format: .png, .jpg, .jpeg (Opsional)</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" class="form-control" name="age">
        </div>

        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea class="form-control" name="address" cols="30" ></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection
