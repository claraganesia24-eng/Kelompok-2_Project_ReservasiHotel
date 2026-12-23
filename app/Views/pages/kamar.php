<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Kamar</h4>
        <p class="text-muted mb-0">
            Kelola informasi kamar hotel.
        </p>
    </div>

    <button class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Kamar
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nomor Kamar</th>
                        <th>Tipe Kamar</th>
                        <th>Harga / Malam</th>
                        <th>Kapasitas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>101</td>
                        <td>Standard</td>
                        <td>Rp250.000</td>
                        <td>2 Orang</td>
                        <td>
                            <span class="badge bg-success">
                                Tersedia
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-success">
                                Edit
                            </button>
                            <button class="btn btn-sm btn-danger">
                                Hapus
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>102</td>
                        <td>Deluxe</td>
                        <td>Rp400.000</td>
                        <td>2 Orang</td>
                        <td>
                            <span class="badge bg-success">
                                Tersedia
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-success">
                                Edit
                            </button>
                            <button class="btn btn-sm btn-danger">
                                Hapus
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>103</td>
                        <td>Suite</td>
                        <td>Rp650.000</td>
                        <td>4 Orang</td>
                        <td>
                            <span class="badge bg-danger">
                                Perawatan
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-success">
                                Edit
                            </button>
                            <button class="btn btn-sm btn-danger">
                                Hapus
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>4</td>
                        <td>104</td>
                        <td>Deluxe</td>
                        <td>Rp400.000</td>
                        <td>2 Orang</td>
                        <td>
                            <span class="badge bg-success">
                                Tersedia
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-success">
                                Edit
                            </button>
                            <button class="btn btn-sm btn-danger">
                                Hapus
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
