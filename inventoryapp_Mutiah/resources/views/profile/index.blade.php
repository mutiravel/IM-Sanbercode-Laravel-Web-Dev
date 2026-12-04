
@extends('layouts.master')

@section('content')

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4>Profil Saya</h4>
        </div>

        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <p><strong>Nama:</strong> {{ Auth::user()->name }}</p>
            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>

            @if ($profile)
                <p><strong>Umur:</strong> {{ $profile->age }} tahun</p>
                <p><strong>Bio:</strong> {{ $profile->bio }}</p>
            @else
                <p>Profil belum dilengkapi.</p>
            @endif

            <a href="{{ route('profile.edit') }}"
               class="btn btn-primary">
                {{ $profile ? 'Edit Profil' : 'Lengkapi Profil' }}
            </a>

        </div>
    </div>
</div>

@endsection
