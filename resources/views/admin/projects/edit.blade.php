@extends('admin.template')

@section('title', 'Edit Project')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8 mx-auto">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h4 class="mb-4">Edit Project</h4>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.projects.update', $project->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">
                                Judul Project
                            </label>

                            <input
                                type="text"
                                id="title"
                                name="title"
                                class="form-control"
                                value="{{ old('title', $project->title) }}"
                                required>
                            
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                Deskripsi
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                class="form-control"
                                rows="4"
                                required>
                            {{ old('description', $project->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="teknologi" class="form-label">
                                Teknologi
                            </label>
                            <input
                                type="text"
                                id="teknologi"
                                name="teknologi"
                                class="form-control"
                                value="{{ old('teknologi', $project->teknologi) }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"> Gambar Saat Ini </label>
                            <br>
                            <img
                                src="{{ asset('images/' . $project->image) }}"
                                alt="{{ $project->title }}"
                                class="img-thumbnail mb-2"
                                style="width: 180px; height: 120px; object-fit: cover;">
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">
                                Ganti Gambar (Opsional)
                            </label>

                            <input type="file" id="image"
                                   name="image" class="form-control"
                                   accept=".jpg,.jpeg,.png,.webp">
                            <small class="text-muted">
                                Kosongkan jika tidak ingin mengganti gambar.
                            </small>
                        </div>
                        <div class="mb-4">
                            <label for="status" class="form-label"> Status Project </label>
                            <select id="status" name="status" 
                                    class="form-select" required>                    
                                <option value="Selesai"
                                    {{ old('status', $project->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="In Progress"
                                    {{ old('status', $project->status) == 'In Progress' ? 'selected' : '' }}> In Progress</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-secondary">Simpan Perubahan </button>
                      <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection