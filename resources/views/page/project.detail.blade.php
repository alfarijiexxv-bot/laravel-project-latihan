@extends('layouts.app')

@section('title', 'project')

@section('content')
<div class="container flex-grow-1 py-4">
    <div class="mb-4 text-center">
        <h3>Portofolio Project</h3>
        <p class="text-muted">Daftar project yang pernah dikerjakan oleh mahasiswa</p>
    </div>

    <div class="row g-4">
        @foreach ($projects as $project)
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <a href="{{ route('project.show', $project->id) }}">
                    <img src="{{ asset('images/' . $project->image) }}"
                         alt="{{ $project->title }}"
                         class="card-img-top"
                         style="height: 200px; object-fit: cover;">
                </a>
                <div class="card-body text-center">
                    <h5 class="card-title">
                        <a href="{{ route('project.show', $project->id) }}" class="text-decoration-none text-dark">
                            {{ $project->title }}
                        </a>
                    </h5>
                    <p class="card-text text-muted">{{ $project->description }}</p>
                    <a href="{{ route('project.show', $project->id) }}" class="btn btn-primary btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection