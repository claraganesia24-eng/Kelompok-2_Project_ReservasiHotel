<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Account Manager</h4>
        <p class="text-muted mb-0">
            Kelola akun pengguna sistem hotel.
        </p>
    </div>

    <button class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Pengguna
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengguna</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Administrator</td>
                        <td>admin</td>
                        <td>
                            <span class="badge bg-primary">Admin</span>
                        </td>
                        <td>
                            <span class="badge bg-success">Aktif</span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-success">Edit</button>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Andi Pratama</td>
                        <td>andi</td>
                        <td>
                            <span class="badge bg-secondary">Petugas</span>
                        </td>
                        <td>
                            <span class="badge bg-success">Aktif</span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-success">Edit</button>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Siti Rahma</td>
                        <td>siti</td>
                        <td>
                            <span class="badge bg-secondary">Petugas</span>
                        </td>
                        <td>
                            <span class="badge bg-success">Aktif</span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-success">Edit</button>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
