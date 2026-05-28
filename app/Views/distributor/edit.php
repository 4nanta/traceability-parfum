<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>
<div class="card col-md-8 mx-auto">
    <div class="card-header bg-white fw-bold text-warning">Update Status Logistik & Distribusi</div>
    <div class="card-body">
        <form action="<?= base_url('dashboard/distributor/update/' . $batch['id']); ?>" method="POST">
            <?= csrf_field(); ?>
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label small fw-bold text-success">Hubungan Batch Produk</label>
                    <select name="processing_batch_id" class="form-select form-select-sm" required>
                        <?php foreach ($processing_batches as $pb) : ?>
                            <option value="<?= $pb['id']; ?>" <?= ($pb['id'] == $batch['processing_batch_id']) ? 'selected' : ''; ?>>
                                <?= $pb['kode_produksi']; ?> - <?= $pb['jenis_parfum']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Kode Resi / Distribusi</label>
                    <input type="text" name="kode_distribusi" class="form-control form-control-sm" value="<?= $batch['kode_distribusi']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Lokasi Toko Tujuan</label>
                    <input type="text" name="lokasi_tujuan" class="form-control form-control-sm" value="<?= $batch['lokasi_tujuan']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Update Status Logistik</label>
                    <select name="status_pengiriman" class="form-select form-select-sm" required>
                        <option value="pending" <?= ($batch['status_pengiriman'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="dikirim" <?= ($batch['status_pengiriman'] == 'dikirim') ? 'selected' : ''; ?>>Dalam Perjalanan</option>
                        <option value="diterima" <?= ($batch['status_pengiriman'] == 'diterima') ? 'selected' : ''; ?>>Diterima di Toko</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 text-end">
                <a href="<?= base_url('dashboard/distributor'); ?>" class="btn btn-sm btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-sm btn-warning text-dark fw-bold px-3">Update Data Logistik</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>