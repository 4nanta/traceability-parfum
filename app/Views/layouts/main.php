<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Traceability Parfum'; ?></title>
    <head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?= base_url('css/aesthetic.css'); ?>">
</head>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand text-info" href="<?= base_url('dashboard'); ?>">
            <i class="bi bi-shield-check"></i> SVRN Traceability
        </a>
        <button class="navbar-expand-lg navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="#navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= base_url('dashboard'); ?>">Dashboard</a>
                </li>
                
                <?php if (session()->get('role') == 'supplier' || session()->get('role') == 'admin') : ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('dashboard/supplier'); ?>">Bahan Baku (Supplier)</a></li>
                <?php endif; ?>
                
                <?php if (session()->get('role') == 'pengolah' || session()->get('role') == 'admin') : ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('dashboard/pengolah'); ?>">Peracikan (Pabrik)</a></li>
                <?php endif; ?>
                
                <?php if (session()->get('role') == 'distributor' || session()->get('role') == 'admin') : ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('dashboard/distributor'); ?>">Logistik (Distributor)</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center">
                <span class="navbar-text me-3 text-light small">
                    <i class="bi bi-person-circle"></i> <?= session()->get('username'); ?> (<strong><?= strtoupper(session()->get('role')); ?></strong>)
                </span>
                <a href="<?= base_url('logout'); ?>" class="btn btn-sm btn-outline-danger fw-bold">Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <?= $this->renderSection('content'); ?>
</div>

<footer class="footer mt-auto py-3 bg-white text-center border-top">
    <div class="container">
        <span class="text-muted small">© 2026 - (Rafly Prabu Ananta)</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>