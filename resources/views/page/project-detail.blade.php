@extends('layouts.app')

@section('title', $project->title)

@section('content')
<div class="container flex-grow-1 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <img src="{{ asset('images/' . $project->image) }}"
                     alt="{{ $project->title }}"
                     class="card-img-top"
                     style="max-height: 400px; object-fit: cover;">

                <div class="card-body">
                    <h3 class="card-title">{{ $project->title }}</h3>

                    <p class="mb-1">
                        <strong>Status:</strong>
                        <span class="badge bg-success">{{ ucfirst($project->status) }}</span>
                    </p>
                    <p class="mb-3">
                        <strong>Teknologi:</strong> {{ $project->teknologi }}
                    </p>

                    <h5>Deskripsi</h5>
                    <p class="text-muted">{{ $project->description }}</p>

                    <a href="{{ route('project.index') }}" class="btn btn-secondary btn-sm">
                        &larr; Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection