@extends('layouts.admin')

@section('title', 'Data Users')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Users</h3>
    <button class="btn btn-primary" id="btnTambah">Tambah User</button>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table id="tabelUser" class="table table-bordered align-middle w-100">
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
            <tbody>
                <tr><td colspan="7" class="text-center">Loading...</td></tr>
            </tbody>
        </table>
    </div>
</div>

{{-- Modal tambah / edit --}}
<div class="modal fade" id="modalUser" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="formUser">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="userId">

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" id="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" id="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password <small class="text-muted" id="pwHint"></small></label>
                    <input type="password" id="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" id="phone" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea id="address" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select id="role" class="form-select" required>
                        <option value="">Pilih Role</option>
                        <option value="admin">admin</option>
                        <option value="user">user</option>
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
@endsection

@push('scripts')
<script>
    const API = '/api/users';
    const TOKEN = @json($apiToken);
    console.log('API Token:', TOKEN);

    $.ajaxSetup({
        headers: {
            'Authorization': 'Bearer ' + TOKEN,
            'Accept': 'application/json'
        }
    });

    toastr.options = { positionClass: 'toast-top-right', timeOut: 3000 };

    const modal = new bootstrap.Modal(document.getElementById('modalUser'));
    let tabel = null;

    function esc(t) {
        return $('<div>').text(t ?? '').html();
    }

    function muatData(tampilToast = false) {
        $.get(API)
            .done(function (res) {
                if (tabel) { tabel.destroy(); }

                let baris = '';
                res.data.forEach(function (u, i) {
                    baris += `
                        <tr>
                            <td>${i + 1}</td>
                            <td>${esc(u.name)}</td>
                            <td>${esc(u.email)}</td>
                            <td>${esc(u.phone)}</td>
                            <td>${esc(u.address)}</td>
                            <td>${esc(u.role)}</td>
                            <td class="text-nowrap">
                                <button class="btn btn-warning btn-sm btn-edit" data-id="${u.id}">Edit</button>
                                <button class="btn btn-danger btn-sm btn-hapus" data-id="${u.id}">Delete</button>
                            </td>
                        </tr>`;
                });

                $('#tabelUser tbody').html(baris);
                tabel = $('#tabelUser').DataTable();

                if (tampilToast) { toastr.success(res.message); }
            })
            .fail(function (xhr) {
                toastr.error('Gagal mengambil data (' + xhr.status + ')');
                $('#tabelUser tbody').html('<tr><td colspan="7" class="text-center text-danger">Gagal memuat data</td></tr>');
            });
    }

    function tampilError(xhr) {
        if (xhr.status === 422 && xhr.responseJSON.errors) {
            Object.values(xhr.responseJSON.errors).forEach(function (e) { toastr.error(e[0]); });
        } else {
            toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan');
        }
    }

    // Tambah
    $('#btnTambah').on('click', function () {
        $('#formUser')[0].reset();
        $('#userId').val('');
        $('#modalTitle').text('Tambah User');
        $('#pwHint').text('(wajib)');
        $('#password').prop('required', true);
        modal.show();
    });

    // Edit: ambil data dari API
    $(document).on('click', '.btn-edit', function () {
        const id = $(this).data('id');

        $.get(API + '/' + id).done(function (res) {
            const u = res.data;
            $('#userId').val(u.id);
            $('#name').val(u.name);
            $('#email').val(u.email);
            $('#phone').val(u.phone);
            $('#address').val(u.address);
            $('#role').val(u.role);
            $('#password').val('').prop('required', false);
            $('#pwHint').text('(kosongkan jika tidak diganti)');
            $('#modalTitle').text('Edit User');
            modal.show();
        }).fail(tampilError);
    });

    // Simpan (POST kalau baru, PUT kalau edit)
    $('#formUser').on('submit', function (e) {
        e.preventDefault();

        const id = $('#userId').val();
        const payload = {
            name: $('#name').val(),
            email: $('#email').val(),
            password: $('#password').val(),
            phone: $('#phone').val(),
            address: $('#address').val(),
            role: $('#role').val()
        };

        $.ajax({
            url: id ? API + '/' + id : API,
            method: id ? 'PUT' : 'POST',
            data: JSON.stringify(payload),
            contentType: 'application/json'
        }).done(function (res) {
            modal.hide();
            toastr.success(res.message);
            muatData();
        }).fail(tampilError);
    });

    // Hapus
    $(document).on('click', '.btn-hapus', function () {
        const id = $(this).data('id');

        if (!confirm('Yakin hapus user ini?')) { return; }

        $.ajax({ url: API + '/' + id, method: 'DELETE' })
            .done(function (res) {
                toastr.success(res.message);
                muatData();
            })
            .fail(tampilError);
    });

    muatData(true);
</script>
@endpush