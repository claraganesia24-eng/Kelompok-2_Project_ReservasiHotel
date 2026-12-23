<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Reservasi</h4>
        <p class="text-muted mb-0">
            Kelola pemesanan kamar hotel.
        </p>
    </div>

    <button class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Reservasi
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Kode Reservasi</th>
                        <th>Nama Tamu</th>
                        <th>Kamar</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>RSV-001</td>
                        <td>Andi Pratama</td>
                        <td>101 - Standard</td>
                        <td>25/12/2026</td>
                        <td>27/12/2026</td>
                        <td>Rp500.000</td>
                        <td>
                            <span class="badge bg-success">
                                Dikonfirmasi
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-success">Edit</button>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>RSV-002</td>
                        <td>Siti Rahma</td>
                        <td>102 - Deluxe</td>
                        <td>26/12/2026</td>
                        <td>28/12/2026</td>
                        <td>Rp800.000</td>
                        <td>
                            <span class="badge bg-warning text-dark">
                                Menunggu
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-success">Edit</button>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>RSV-003</td>
                        <td>Budi Santoso</td>
                        <td>103 - Suite</td>
                        <td>28/12/2026</td>
                        <td>30/12/2026</td>
                        <td>Rp1.300.000</td>
                        <td>
                            <span class="badge bg-primary">
                                Selesai
                            </span>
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
