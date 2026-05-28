<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark"><i class="bi bi-qr-code-scan me-2 text-primary"></i>Logistik & Manufaktur</h5>
    <a href="<?= base_url('dashboard/distributor/create'); ?>" class="btn btn-primary shadow-sm rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Input Pengiriman
    </a>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success border-0 shadow-sm mb-4"><?= session()->getFlashdata('success'); ?></div>
<?php endif; ?>

<div class="table-container shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th class="ps-3">KODE LOGISTIK</th>
                    <th>PRODUK</th>
                    <th>TUJUAN</th>
                    <th>STATUS</th>
                    <th class="text-center">QR CODE</th>
                    <th class="text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($batches)) : ?>
                    <tr><td colspan="6" class="text-center text-muted p-5">Belum ada data distribusi.</td></tr>
                <?php else : ?>
                    <?php foreach ($batches as $b) : ?>
                        <tr>
                            <td class="ps-3 fw-bold text-primary"><?= $b['kode_distribusi']; ?></td>
                            <td>
                                <div class="fw-bold"><?= $b['kode_produksi']; ?></div>
                                <small class="text-muted"><?= $b['jenis_parfum']; ?></small>
                            </td>
                            <td><?= $b['lokasi_tujuan']; ?></td>
                            
                            <td>
                                <form action="<?= base_url('dashboard/distributor/updateStatus/' . $b['id']); ?>" method="post">
                                    <?= csrf_field(); ?>
                                    <select name="status_pengiriman" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()">
                                        <option value="pending" <?= ($b['status_pengiriman'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                        <option value="dikirim" <?= ($b['status_pengiriman'] == 'dikirim') ? 'selected' : ''; ?>>Dikirim</option>
                                        <option value="diterima" <?= ($b['status_pengiriman'] == 'diterima') ? 'selected' : ''; ?>>Diterima</option>
                                    </select>
                                </form>
                            </td>

                            <td class="text-center">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&data=<?= urlencode($b['qr_code_string']); ?>" 
                                     alt="QR" class="rounded border p-1" width="50">
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('dashboard/distributor/edit/' . $b['id']); ?>" class="btn btn-sm btn-light border-0"><i class="bi bi-pencil text-primary"></i></a>
                                
                                <a href="<?= base_url('dashboard/distributor/delete/' . $b['id']); ?>" onclick="return confirm('Hapus data?')" class="btn btn-sm btn-light border-0"><i class="bi bi-trash text-danger"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection(); ?>