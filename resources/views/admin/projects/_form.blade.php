@php
    $status = old('status', $project->status ?? 'Selesai');
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Project</label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $project->title ?? '') }}">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Teknologi</label>
        <input type="text" name="teknologi" class="form-control @error('teknologi') is-invalid @enderror"
               value="{{ old('teknologi', $project->teknologi ?? '') }}">
        @error('teknologi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="Selesai" {{ $status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            <option value="In Progress" {{ $status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Image</label>
        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @isset($project)
            <img src="{{ asset('images/' . $project->image) }}" width="100" class="mt-2" alt="">
            <small class="text-muted d-block">Kosongkan kalau tidak ingin ganti gambar.</small>
        @endisset
    </div>

    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $project->description ?? '') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>