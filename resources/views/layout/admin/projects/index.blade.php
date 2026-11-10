@extends('admin.tamplate')

@section('title', 'Halaman Project')

@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5>Data Project</h5>

                    <a href="{{ route('admin.projects.create') }}"
                       class="btn btn-secondary">
                        Tambah Data
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover w-100"
                           id="tb_project">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th>Teknologi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($projects as $index => $project)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <img
                                            src="{{ asset('images/' . $project->image) }}"
                                            alt="{{ $project->title }}"
                                            class="img-thumbnail"
                                            style="width: 80px; height: 50px; object-fit: cover;">
                                    </td>

                                    <td>{{ $project->title }}</td>
                                    <td>{{ $project->description }}</td>
                                    <td>{{ $project->teknologi }}</td>
                                    <td>{{ $project->status }}</td>

                                    <td>
                                        <a href="{{ route('admin.projects.edit', $project->id) }}"
                                           class="btn btn-warning btn-sm mb-1">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.projects.destroy', $project->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Apakah data ini akan dihapus?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {

        if ($.fn.DataTable.isDataTable('#tb_project')) {
            $('#tb_project').DataTable().destroy();
        }

        $('#tb_project').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            paging: true,
            searching: true,
            ordering: true,
            info: true
        });

    });
</script>
@endpush