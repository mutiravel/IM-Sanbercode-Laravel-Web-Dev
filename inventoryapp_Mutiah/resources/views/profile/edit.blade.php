
@extends('layouts.master')

@section('content')

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4>{{ $profile ? 'Edit Profil' : 'Lengkapi Profil' }}</h4>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Umur</label>
                    <input type="number"
                           name="age"
                           class="form-control"
                           value="{{ old('age', $profile->age ?? '') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Bio</label>
                    <textarea name="bio"
                              class="form-control"
                              rows="4"
                              required>{{ old('bio', $profile->bio ?? '') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Profil
                </button>

                <a href="{{ route('profile.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>
</div>

@endsection
