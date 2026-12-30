<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - StayEase Hotel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #182b3f;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0,0,0,.2);
        }

        .brand {
            color: #182b3f;
            font-size: 28px;
            font-weight: bold;
        }

        .brand-icon {
            color: #c9a66b;
            font-size: 38px;
        }

        .btn-login {
            background: #182b3f;
            color: white;
            border: none;
            padding: 12px;
        }

        .btn-login:hover {
            background: #29435e;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <i class="bi bi-buildings brand-icon"></i>
        <div class="brand">StayEase</div>
        <p class="text-muted">Hotel Reservation System</p>
    </div>

    <h5 class="fw-bold mb-1">Selamat Datang!</h5>
    <p class="text-muted mb-4">Silakan login untuk melanjutkan.</p>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger py-2 small" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success py-2 small" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('login') ?>" method="post">

        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-person"></i>
                </span>
                <input type="text" name="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-lock"></i>
                </span>
                <input type="password" name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required>
            </div>
        </div>

        <button type="submit" class="btn btn-login w-100">
            Login <i class="bi bi-arrow-right ms-1"></i>
        </button>

    </form>

    <p class="text-center text-muted mt-4 mb-0 small">
        &copy; <?= date('Y') ?> StayEase Hotel
    </p>

</div>

</body>
</html>
