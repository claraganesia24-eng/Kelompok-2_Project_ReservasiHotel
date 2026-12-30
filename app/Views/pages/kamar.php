<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Kamar</h4>
        <p class="text-muted mb-0">Kelola informasi kamar hotel.</p>
    </div>

    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahKamar">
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
                    <?php if (empty($kamar)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data kamar.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($kamar as $i => $row): ?>
                            <?php
                            $badgeClass = match ($row['status']) {
                                'Tersedia'  => 'bg-success',
                                'Terisi'    => 'bg-warning text-dark',
                                'Perawatan' => 'bg-danger',
                                default     => 'bg-secondary',
                            };
                            ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= esc($row['nomor_kamar']) ?></td>
                                <td><?= esc($row['tipe_kamar']) ?></td>
                                <td>Rp<?= number_format((int) $row['harga'], 0, ',', '.') ?></td>
                                <td><?= esc($row['kapasitas']) ?> Orang</td>
                                <td><span class="badge <?= $badgeClass ?>"><?= esc($row['status']) ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalEditKamar<?= $row['id'] ?>">
                                        Edit
                                    </button>
                                    <form action="<?= base_url('kamar/delete/' . $row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kamar ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>

                            <div class="modal fade" id="modalEditKamar<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="<?= base_url('kamar/update/' . $row['id']) ?>" method="post" class="modal-content">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Kamar</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Nomor Kamar</label>
                                                <input type="text" name="nomor_kamar" class="form-control" value="<?= esc($row['nomor_kamar']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tipe Kamar</label>
                                                <input type="text" name="tipe_kamar" class="form-control" value="<?= esc($row['tipe_kamar']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Harga / Malam (Rp)</label>
                                                <input type="number" name="harga" class="form-control" min="1" value="<?= esc($row['harga']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Kapasitas (Orang)</label>
                                                <input type="number" name="kapasitas" class="form-control" min="1" value="<?= esc($row['kapasitas']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select" required>
                                                    <?php foreach (['Tersedia', 'Terisi', 'Perawatan'] as $st): ?>
                                                        <option value="<?= $st ?>" <?= $row['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahKamar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?= base_url('kamar/store') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kamar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nomor Kamar</label>
                    <input type="text" name="nomor_kamar" class="form-control" placeholder="Contoh: 105" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tipe Kamar</label>
                    <input type="text" name="tipe_kamar" class="form-control" placeholder="Standard / Deluxe / Suite" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga / Malam (Rp)</label>
                    <input type="number" name="harga" class="form-control" min="1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kapasitas (Orang)</label>
                    <input type="number" name="kapasitas" class="form-control" min="1" value="2" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Terisi">Terisi</option>
                        <option value="Perawatan">Perawatan</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Tambah</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
