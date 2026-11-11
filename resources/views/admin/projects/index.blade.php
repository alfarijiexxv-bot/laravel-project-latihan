@extends('layouts.admin')

@section('title', 'Data Project')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Data Projects</h4>
            <div>
                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">Tambah Project</a>
                <a href="{{ route('admin.projects.pdf') }}" target="_blank" class="btn btn-danger btn-sm">Cetak PDF</a>
                <a href="{{ route('admin.projects.pdf', ['download' => 1]) }}" class="btn btn-success btn-sm">Download PDF</a>
            </div>
        </div>

        <table id="tabelProject" class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Teknologi</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($projects as $project)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><img src="{{ asset('images/' . $project->image) }}" width="80" alt="{{ $project->title }}"></td>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->teknologi }}</td>
                    <td>{{ $project->description }}</td>
                    <td>{{ $project->status }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus project ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tabelProject').DataTable();
    });
</script>
@endpush