<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold text-dark"><i class="bi bi-moisture"></i> Log Transformasi & Peracikan Pabrik</h5>
    <a href="<?= base_url('dashboard/pengolah/create'); ?>" class="btn btn-sm btn-success"><i class="bi bi-plus-lg"></i> Mulai Produksi</a>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success py-2 small"><?= session()->getFlashdata('success'); ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error'); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Kode Produksi</th>
                        <th>Bahan Baku Hulu (Asal)</th>
                        <th>Nama Varian Produk</th>
                        <th>Tanggal Produksi</th>
                        <th>Standar Pengemasan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($batches)) : ?>
                        <tr><td colspan="6" class="text-center text-muted p-4 small">Belum ada log produksi pabrik.</td></tr>
                    <?php else : ?>
                        <?php foreach ($batches as $b) : ?>
                            <tr>
                                <td class="ps-3 fw-bold text-success"><?= $b['kode_produksi']; ?></td>
                                <td>
                                    <span class="badge bg-light text-dark border"><?= $b['hulu_kode']; ?></span> 
                                    <small class="text-muted d-block"><?= $b['hulu_bahan']; ?></small>
                                </td>
                                <td><?= $b['jenis_parfum']; ?></td>
                                <td><?= date('d M Y', strtotime($b['tanggal_produksi'])); ?></td>
                                <td><span class="badge bg-info text-dark"><?= $b['pengemasan']; ?></span></td>
                                <td class="text-center">
                                    <a href="<?= base_url('dashboard/pengolah/edit/' . $b['id']); ?>" class="btn btn-sm btn-outline-warning py-1 px-2"><i class="bi bi-pencil-square"></i></a>
                                    <a href="<?= base_url('dashboard/pengolah/delete/' . $b['id']); ?>" onclick="return confirm('Hapus data produksi ini?')" class="btn btn-sm btn-outline-danger py-1 px-2"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>