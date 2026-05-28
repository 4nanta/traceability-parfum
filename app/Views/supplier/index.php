<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold text-dark"><i class="bi bi-box-seam"></i> Manajemen Batch Bahan Baku</h5>
    <a href="<?= base_url('dashboard/supplier/create'); ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Tambah Batch</a>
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
            <table class="table table-hover align-middle mb-0 card-table">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Kode Batch</th>
                        <th>Nama Bahan</th>
                        <th>Jenis Aroma</th>
                        <th>Asal Bahan</th>
                        <th>Tanggal Masuk</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($batches)) : ?>
                        <tr><td colspan="6" class="text-center text-muted p-4 small">Belum ada data batch bahan baku.</td></tr>
                    <?php else : ?>
                        <?php foreach ($batches as $b) : ?>
                            <tr>
                                <td class="ps-3 fw-bold text-primary"><?= $b['kode_batch']; ?></td>
                                <td><?= $b['nama_bahan']; ?></td>
                                <td><?= $b['jenis_aroma']; ?></td>
                                <td><?= $b['asal_bahan']; ?></td>
                                <td><?= date('d M Y', strtotime($b['tanggal_masuk'])); ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('dashboard/supplier/edit/' . $b['id']); ?>" class="btn btn-sm btn-outline-warning py-1 px-2"><i class="bi bi-pencil-square"></i></a>
                                    <a href="<?= base_url('dashboard/supplier/delete/' . $b['id']); ?>" onclick="return confirm('Hapus data ini?')" class="btn btn-sm btn-outline-danger py-1 px-2"><i class="bi bi-trash"></i></a>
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