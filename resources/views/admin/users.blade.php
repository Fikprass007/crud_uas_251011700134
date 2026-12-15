@extends('admin.template')

@section('title', 'Data Users - AdTracker')
@section('page-title', 'Data Users')
@section('page-subtitle', 'Kelola akun pengguna dan admin')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0 fw-semibold">Daftar Users</h5>
        <button class="btn btn-orange" id="btnAdd"><i class="bi bi-plus-lg me-1"></i>Tambah User</button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="tabel_user" style="width:100%">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="userForm">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="userModalLabel">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="id" id="id">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" class="form-control" name="name" id="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" id="password" required autocomplete="new-password">
                        <div class="form-text" id="passwordHelp">Minimal 8 karakter.</div>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone" id="phone">
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" name="address" id="address" rows="2"></textarea>
                    </div>
                    <div class="mb-1">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" name="role" id="role" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-orange">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
$(function () {
    const modalEl = document.getElementById('userModal');
    const userModal = new bootstrap.Modal(modalEl);
    const usersUrl = @json(url('/admin/users'));
    const csrf = $('meta[name="csrf-token"]').attr('content');

    const table = $('#tabel_user').DataTable({
        ajax: { url: @json(route('admin.users.data')), dataSrc: 'data' },
        columns: [
            { data: null, render: (d, t, r, meta) => meta.row + 1 },
            { data: 'name' },
            { data: 'email' },
            { data: 'phone', defaultContent: '-' },
            { data: 'address', defaultContent: '-' },
            { data: 'role', render: (data) => data === 'admin'
                ? '<span class="badge text-bg-dark">admin</span>'
                : '<span class="badge bg-orange-soft text-orange">user</span>' },
            { data: null, orderable: false, render: (d, t, row) => `
                <div class="d-flex gap-1">
                    <button class="btn btn-warning btn-sm btn-edit" data-id="${row.id}"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-danger btn-sm btn-delete" data-id="${row.id}"><i class="bi bi-trash"></i></button>
                </div>` }
        ],
        language: { url: 'https://cdn.datatables.net/plug-ins/2.3.2/i18n/id.json' }
    });

    $('#btnAdd').on('click', function () {
        $('#userForm')[0].reset();
        $('#id').val('');
        $('#role').val('user');
        $('#password').prop('required', true);
        $('#passwordHelp').text('Minimal 8 karakter.');
        $('#userModalLabel').text('Tambah User');
        userModal.show();
    });

    $('#userForm').on('submit', function (e) {
        e.preventDefault();
        const id = $('#id').val();
        const url = id ? `${usersUrl}/${id}` : usersUrl;
        let formData = $(this).serializeArray();
        if (id) {
            formData = formData.filter(f => !(f.name === 'password' && f.value === ''));
            formData.push({ name: '_method', value: 'PUT' });
        }
        $.ajax({
            url, method: 'POST', data: $.param(formData),
            headers: { 'X-CSRF-TOKEN': csrf },
            success: function (res) {
                userModal.hide();
                table.ajax.reload();
                toastr.success(res.message);
            },
            error: function (xhr) {
                const errors = xhr.responseJSON?.errors;
                if (errors) { toastr.error(Object.values(errors).flat().join('<br>')); return; }
                toastr.error(xhr.responseJSON?.message || 'Gagal menyimpan data user.');
            }
        });
    });

    $('#tabel_user').on('click', '.btn-edit', function () {
        const row = table.row($(this).closest('tr')).data();
        $('#userForm')[0].reset();
        $('#id').val(row.id);
        $('#name').val(row.name);
        $('#email').val(row.email);
        $('#phone').val(row.phone || '');
        $('#address').val(row.address || '');
        $('#role').val(row.role || 'user');
        $('#password').val('').prop('required', false);
        $('#passwordHelp').text('Kosongkan jika tidak ingin mengubah password.');
        $('#userModalLabel').text('Edit User');
        userModal.show();
    });

    $('#tabel_user').on('click', '.btn-delete', function () {
        const id = $(this).data('id');
        if (!confirm('Yakin ingin menghapus user ini?')) return;
        $.ajax({
            url: `${usersUrl}/${id}`, method: 'POST',
            data: { _method: 'DELETE' },
            headers: { 'X-CSRF-TOKEN': csrf },
            success: function (res) { table.ajax.reload(); toastr.success(res.message); },
            error: function (xhr) { toastr.error(xhr.responseJSON?.message || 'Gagal menghapus user.'); }
        });
    });
});
</script>
@endsection
