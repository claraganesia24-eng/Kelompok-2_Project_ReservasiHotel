<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Tamu</h4>
        <p class="text-muted mb-0">
            Kelola informasi tamu hotel.
        </p>
    </div>

    <button class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Tamu
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama Tamu</th>
                        <th>No. Telepon</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Andi Pratama</td>
                        <td>081234567890</td>
                        <td>andi@gmail.com</td>
                        <td>Samarinda</td>
                        <td>
                            <button class="btn btn-sm btn-success">Edit</button>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Siti Rahma</td>
                        <td>082345678901</td>
                        <td>siti@gmail.com</td>
                        <td>Bontang</td>
                        <td>
                            <button class="btn btn-sm btn-success">Edit</button>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Budi Santoso</td>
                        <td>085678901234</td>
                        <td>budi@gmail.com</td>
                        <td>Balikpapan</td>
                        <td>
                            <button class="btn btn-sm btn-success">Edit</button>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </td>
                    </tr>

                    <tr>
                        <td>4</td>
                        <td>Dewi Anggraini</td>
                        <td>081987654321</td>
                        <td>dewi@gmail.com</td>
                        <td>Jakarta</td>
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
