<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'StayEase Hotel') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #182b3f;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 18px;
        }

        .brand {
            color: #e9c78c;
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #e9c78c;
            color: #182b3f;
        }

        .content {
            margin-left: 250px;
            padding: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .topbar {
            background: white;
            padding: 16px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }

            .content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

<?php $currentUri = trim(uri_string(), '/'); ?>

<div class="sidebar">
    <div class="brand">
        <i class="bi bi-buildings"></i> StayEase
    </div>

    <small class="text-secondary">MENU UTAMA</small>

    <a href="<?= base_url('dashboard') ?>" class="<?= ($currentUri === '' || $currentUri === 'dashboard') ? 'active' : '' ?>">
        <i class="bi bi-grid me-2"></i> Dashboard
    </a>

    <?php if (session()->get('role') === 'admin'): ?>
        <a href="<?= base_url('account') ?>" class="<?= str_starts_with($currentUri, 'account') ? 'active' : '' ?>">
            <i class="bi bi-people me-2"></i> Account Manager
        </a>
    <?php endif; ?>

    <a href="<?= base_url('kamar') ?>" class="<?= str_starts_with($currentUri, 'kamar') ? 'active' : '' ?>">
        <i class="bi bi-door-closed me-2"></i> Data Kamar
    </a>

    <a href="<?= base_url('tamu') ?>" class="<?= str_starts_with($currentUri, 'tamu') ? 'active' : '' ?>">
        <i class="bi bi-person-vcard me-2"></i> Data Tamu
    </a>

    <a href="<?= base_url('reservasi') ?>" class="<?= str_starts_with($currentUri, 'reservasi') ? 'active' : '' ?>">
        <i class="bi bi-calendar-check me-2"></i> Reservasi
    </a>

    <hr class="border-secondary">

    <a href="<?= base_url('logout') ?>">
        <i class="bi bi-box-arrow-left me-2"></i> Logout
    </a>
</div>

<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0"><?= esc($title ?? 'Dashboard') ?></h5>
            <small class="text-muted">Hotel Reservation Management System</small>
        </div>

        <span class="badge text-bg-light p-2">
            <i class="bi bi-person-circle me-1"></i>
            <?= esc(session()->get('nama') ?? 'Admin') ?>
            (<?= esc(ucfirst((string) (session()->get('role') ?? 'admin'))) ?>)
        </span>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>

    <footer class="text-center text-muted mt-5">
        <small>&copy; <?= date('Y') ?> StayEase Hotel. All Rights Reserved.</small>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
