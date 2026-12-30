<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Reservasi</h4>
        <p class="text-muted mb-0">Kelola pemesanan kamar hotel.</p>
    </div>

    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahReservasi">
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
                    <?php if (empty($reservasi)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada data reservasi.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reservasi as $i => $row): ?>
                            <?php
                            $badgeClass = match ($row['status']) {
                                'Dikonfirmasi' => 'bg-success',
                                'Menunggu'     => 'bg-warning text-dark',
                                'Selesai'      => 'bg-primary',
                                'Dibatalkan'   => 'bg-danger',
                                default        => 'bg-secondary',
                            };
                            ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= esc($row['kode_reservasi']) ?></td>
                                <td><?= esc($row['nama_tamu']) ?></td>
                                <td><?= esc($row['nomor_kamar']) ?> - <?= esc($row['tipe_kamar']) ?></td>
                                <td><?= date('d/m/Y', strtotime($row['check_in'])) ?></td>
                                <td><?= date('d/m/Y', strtotime($row['check_out'])) ?></td>
                                <td>Rp<?= number_format((int) $row['total_harga'], 0, ',', '.') ?></td>
                                <td><span class="badge <?= $badgeClass ?>"><?= esc($row['status']) ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalEditReservasi<?= $row['id'] ?>">
                                        Edit
                                    </button>
                                    <form action="<?= base_url('reservasi/delete/' . $row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus reservasi ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>

                            <div class="modal fade" id="modalEditReservasi<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="<?= base_url('reservasi/update/' . $row['id']) ?>" method="post" class="modal-content">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Reservasi</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Kode Reservasi</label>
                                                <input type="text" name="kode_reservasi" class="form-control" value="<?= esc($row['kode_reservasi']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tamu</label>
                                                <select name="tamu_id" class="form-select" required>
                                                    <?php foreach ($tamuList as $t): ?>
                                                        <option value="<?= $t['id'] ?>" <?= (int) $row['tamu_id'] === (int) $t['id'] ? 'selected' : '' ?>>
                                                            <?= esc($t['nama']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Kamar</label>
                                                <select name="kamar_id" class="form-select" required>
                                                    <?php foreach ($kamarList as $k): ?>
                                                        <option value="<?= $k['id'] ?>" <?= (int) $row['kamar_id'] === (int) $k['id'] ? 'selected' : '' ?>>
                                                            <?= esc($k['nomor_kamar']) ?> - <?= esc($k['tipe_kamar']) ?> (Rp<?= number_format((int) $k['harga'], 0, ',', '.') ?>/malam)
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Check-in</label>
                                                    <input type="date" name="check_in" class="form-control" value="<?= esc($row['check_in']) ?>" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Check-out</label>
                                                    <input type="date" name="check_out" class="form-control" value="<?= esc($row['check_out']) ?>" required>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select" required>
                                                    <?php foreach (['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'] as $st): ?>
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

<div class="modal fade" id="modalTambahReservasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?= base_url('reservasi/store') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Tambah Reservasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Kode Reservasi</label>
                    <input type="text" name="kode_reservasi" class="form-control" value="RSV-<?= date('His') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tamu</label>
                    <select name="tamu_id" class="form-select" required>
                        <option value="">-- Pilih Tamu --</option>
                        <?php foreach ($tamuList as $t): ?>
                            <option value="<?= $t['id'] ?>"><?= esc($t['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kamar</label>
                    <select name="kamar_id" class="form-select" required>
                        <option value="">-- Pilih Kamar --</option>
                        <?php foreach ($kamarList as $k): ?>
                            <option value="<?= $k['id'] ?>">
                                <?= esc($k['nomor_kamar']) ?> - <?= esc($k['tipe_kamar']) ?> (Rp<?= number_format((int) $k['harga'], 0, ',', '.') ?>/malam)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Check-in</label>
                        <input type="date" name="check_in" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Check-out</label>
                        <input type="date" name="check_out" class="form-control" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Menunggu">Menunggu</option>
                        <option value="Dikonfirmasi">Dikonfirmasi</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Dibatalkan">Dibatalkan</option>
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
