<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Traceability Parfum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/teal/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { max-width: 400px; margin-top: 100px; }
    </style>
</head>
<body>

<div class="container login-container">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h3 class="text-center mb-3 fw-bold text-primary">Traceability App</h3>
            <p class="text-muted text-center small mb-4">Silakan masuk menggunakan akun aktor Anda</p>
            
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger small py-2"><?= session()->getFlashdata('error'); ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success small py-2"><?= session()->getFlashdata('success'); ?></div>
            <?php endif; ?>

            <form action="<?= base_url('login/proses'); ?>" method="POST">
                <?= csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" required autocomplete="off" placeholder="Masukkan username">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="******">
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-2">Masuk Ke Sistem</button>
            </form>
        </div>
    </div>
    <div class="text-center mt-3 text-muted small">
        <a href="<?= base_url('/'); ?>" class="text-decoration-none">← Kembali ke Halaman Publik</a>
    </div>
</div>

</body>
</html>