@extends('admin.template')

@section('title', 'Data Users')

@section('content')
<div class="main-content">
    <div class="container-fluid px-0">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0">Data Users</h3>
            <button type="button" class="btn btn-primary" id="btnAdd">Tambah User</button>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="tabel_user" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit User -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="userForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id" name="id">

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <small class="text-muted" id="passwordHelp">Minimal 6 karakter. Kosongkan jika tidak ingin mengubah password saat edit.</small>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone">
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role">
                            <option value="">Pilih Role</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                            <option value="mahasiswa">Mahasiswa</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const userModalEl = document.getElementById('userModal');
        const showModal = () => window.bootstrap.Modal.getOrCreateInstance(userModalEl).show();
        const hideModal = () => window.bootstrap.Modal.getOrCreateInstance(userModalEl).hide();

        const table = $('#tabel_user').DataTable({
            ajax: {
                url: '/api/users-list',
                type: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN,
                    'Accept': 'application/json'
                },
                dataSrc: 'data',
                error: function(xhr, error, thrown) {
                    toastr.error('Gagal memuat data users.');
                }
            },
            columns: [
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: 'name' },
                { data: 'email' },
                {
                    data: 'phone',
                    defaultContent: '-'
                },
                {
                    data: 'address',
                    defaultContent: '-'
                },
                {
                    data: 'role',
                    defaultContent: '-'
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        return `
                            <button class="btn btn-sm btn-warning btn-edit" data-id="${row.id}">Edit</button>
                            <button class="btn btn-sm btn-danger btn-delete" data-id="${row.id}">Delete</button>
                        `;
                    }
                }
            ],
            initComplete: function(settings, json) {
                if (json && json.message) {
                    toastr.success(json.message);
                }
            }
        });

        // Tombol Tambah User
        $('#btnAdd').click(function() {
            $('#userForm')[0].reset();
            $('#id').val('');
            $('#password').attr('required', true);
            $('#userModalLabel').text('Tambah User');
            showModal();
        });

        // Submit Form Tambah / Update User
        $('#userForm').submit(function(e) {
            e.preventDefault();
            const id = $('#id').val();
            const url = id ? `/api/users/${id}` : '/api/users';
            const method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                method: method,
                data: $(this).serialize(),
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN,
                    'Accept': 'application/json'
                },
                success: function(response) {
                    hideModal();
                    table.ajax.reload();
                    toastr.success(response.message || 'Data user berhasil disimpan.');
                },
                error: function(xhr) {
                    let message = 'Gagal menyimpan data user.';
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.errors) {
                            const firstError = Object.values(xhr.responseJSON.errors)[0];
                            if (Array.isArray(firstError) && firstError.length > 0) {
                                message = firstError[0];
                            }
                        } else if (xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                    }
                    toastr.error(message);
                }
            });
        });

        // Tombol Edit User
        $('#tabel_user').on('click', '.btn-edit', function() {
            const id = $(this).data('id');

            $.ajax({
                url: `/api/users/${id}`,
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN,
                    'Accept': 'application/json'
                },
                success: function(response) {
                    const user = response.data;
                    $('#userForm')[0].reset();
                    $('#id').val(user.id);
                    $('#name').val(user.name);
                    $('#email').val(user.email);
                    $('#password').val('').removeAttr('required');
                    $('#phone').val(user.phone || '');
                    $('#address').val(user.address || '');
                    $('#role').val(user.role || '');
                    $('#userModalLabel').text('Edit User');
                    showModal();
                },
                error: function() {
                    toastr.error('Gagal memuat data user.');
                }
            });
        });

        // Tombol Delete User
        $('#tabel_user').on('click', '.btn-delete', function() {
            const id = $(this).data('id');

            if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                $.ajax({
                    url: `/api/users/${id}`,
                    method: 'DELETE',
                    headers: {
                        'Authorization': 'Bearer ' + API_TOKEN,
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        table.ajax.reload();
                        toastr.success(response.message || 'User berhasil dihapus.');
                    },
                    error: function() {
                        toastr.error('Gagal menghapus data user.');
                    }
                });
            }
        });
    });
</script>
@endpush
