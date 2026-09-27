@extends('layouts.app')

@section('title', 'profile')

@section('content')
<div class="container flex-grow-1">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white text-center py-4">
                    <div class="d-flex justify-content-center mb-3">
                        <img src="https://picsum.photos/200" alt=""
                             style="width: 120px; height: 120px; object-fit: cover;"
                             class="rounded-circle img-thumbnail shadow-sm">
                    </div>
                    <h5 class="card-title mb-0">Profile Mahasiswa</h5>
                </div>
                <div class="card-body text-center">
                    <p><strong>Nama:</strong> {{ $mahasiswa['nama'] }}</p>
                    <p><strong>NIM:</strong> {{ $mahasiswa['nim'] }}</p>
                    <p><strong>Jurusan:</strong> {{ $mahasiswa['jurusan'] }}</p>
                    <p><strong>Email:</strong> {{ $mahasiswa['email'] }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection