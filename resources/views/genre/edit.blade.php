@extends('layouts.master')

@section('title')
    Edit Genre
@endsection

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h4 class="mb-4 text-dark fw-bold">
                        <i class="bi bi-pencil-square me-2"></i> Edit Genre
                    </h4>

                    {{-- Validasi --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li><i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="/genre/{{ $genre->id }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Genre</label>
                            <input type="text" class="form-control shadow-sm" name="name" id="name" value="{{ $genre->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Deskripsi Genre</label>
                            <textarea class="form-control shadow-sm" name="description" id="description" rows="4" required>{{ $genre->description }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="/genre" class="btn btn-secondary">
                                <i class="bi bi-arrow-left-circle"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save2-fill me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
