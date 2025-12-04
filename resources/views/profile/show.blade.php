@extends('layouts.master')

@section('title')
    Profile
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
                    <div class="text-center mb-4">
                        @if($profile->photo)
                            <img src="{{ url('profile_photos/' . $profile->photo) }}"
                                 alt="User Avatar"
                                 class="rounded-circle shadow"
                                 width="120"
                                 height="120"
                                 style="object-fit: cover;">
                        @else
                            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                 alt="User Avatar"
                                 class="rounded-circle shadow"
                                 width="120"
                                 height="120">
                        @endif
                        <h3 class="mt-3">{{ Auth::user()->name }}</h3>
                        <p class="text-muted">{{ Auth::user()->email }}</p>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <h5 class="fw-bold">Umur</h5>
                        <p>{{ $profile->age }} tahun</p>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold">Alamat</h5>
                        <p>{{ $profile->address }}</p>
                    </div>

                    <div class="text-center">
                        <a href="/profile/{{ $profile->id }}/edit" class="btn btn-dark px-4">Edit Profil</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
