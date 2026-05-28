<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white p-3">
            <h6>Total Distribusi</h6>
            <h3><?= $count_dst; ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white p-3">
            <h6>Pending</h6>
            <h3><?= $count_pending; ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white p-3">
            <h6>Dikirim</h6>
            <h3><?= $count_dikirim; ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white p-3">
            <h6>Diterima</h6>
            <h3><?= $count_diterima; ?></h3>
        </div>
    </div>
</div>
<div class="row mb-4">
    <div class="col-12">
        <div class="glass-card p-4 border-start border-4 border-primary">
            <h4 class="fw-bold">Selamat Datang, <?= session()->get('username'); ?>!</h4>
            <p class="text-muted mb-0">Sistem Pelacakan Rantai Pasok Produk Parfum. Anda masuk sebagai: 
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3"><?= strtoupper(session()->get('role')); ?></span>
            </p>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card glass-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase small fw-bold tracking-wide">Batch Supplier</h6>
                    <h2 class="fw-bold mb-0"><?= $count_sup; ?></h2>
                </div>
                <div class="fs-1 text-primary"><i class="bi bi-box-seam"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card glass-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase small fw-bold tracking-wide">Proses Pabrik</h6>
                    <h2 class="fw-bold mb-0"><?= $count_prc; ?></h2>
                </div>
                <div class="fs-1 text-success"><i class="bi bi-moisture"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card glass-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase small fw-bold tracking-wide">Distribusi & QR</h6>
                    <h2 class="fw-bold mb-0"><?= $count_dst; ?></h2>
                </div>
                <div class="fs-1 text-warning"><i class="bi bi-qr-code-scan"></i></div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>