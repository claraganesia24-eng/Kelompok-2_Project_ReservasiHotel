<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h4 class="fw-bold mb-1">Dashboard</h4>
<p class="text-muted">Selamat datang di sistem manajemen reservasi hotel.</p>

<div class="row g-4 mt-2">

    <div class="col-md-3">
        <div class="card stat-card">
            <i class="bi bi-door-closed fs-2 text-primary"></i>
            <p class="text-muted mt-3 mb-1">Total Kamar</p>
            <h3><?= esc($totalKamar ?? 0) ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card">
            <i class="bi bi-calendar-check fs-2 text-success"></i>
            <p class="text-muted mt-3 mb-1">Reservasi</p>
            <h3><?= esc($totalReservasi ?? 0) ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card">
            <i class="bi bi-people fs-2 text-warning"></i>
            <p class="text-muted mt-3 mb-1">Total Tamu</p>
            <h3><?= esc($totalTamu ?? 0) ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card">
            <i class="bi bi-check-circle fs-2 text-info"></i>
            <p class="text-muted mt-3 mb-1">Kamar Tersedia</p>
            <h3><?= esc($kamarTersedia ?? 0) ?></h3>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm mt-4 p-4">
    <h5 class="fw-bold">Selamat Datang di StayEase</h5>
    <p class="text-muted mb-0">
        Kelola informasi kamar, data tamu, dan reservasi hotel
        melalui satu aplikasi.
    </p>
</div>

<?= $this->endSection() ?>
