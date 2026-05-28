<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>
<div class="card col-md-8 mx-auto">
    <div class="card-header bg-white fw-bold text-warning">Edit Data Transformasi Produksi</div>
    <div class="card-body">
        <form action="<?= base_url('dashboard/pengolah/update/' . $batch['id']); ?>" method="POST">
            <?= csrf_field(); ?>
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label small fw-bold text-primary">Hubungkan ke Batch Bahan Baku Hulu</label>
                    <select name="supplier_batch_id" class="form-select form-select-sm" required>
                        <?php foreach ($supplier_batches as $sb) : ?>
                            <option value="<?= $sb['id']; ?>" <?= ($sb['id'] == $batch['supplier_batch_id']) ? 'selected' : ''; ?>>
                                <?= $sb['kode_batch']; ?> - <?= $sb['nama_bahan']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Kode Produksi</label>
                    <input type="text" name="kode_produksi" class="form-control form-control-sm" value="<?= $batch['kode_produksi']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Nama Varian / Jenis Parfum</label>
                    <input type="text" name="jenis_parfum" class="form-control form-control-sm" value="<?= $batch['jenis_parfum']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Tanggal Produksi</label>
                    <input type="date" name="tanggal_produksi" class="form-control form-control-sm" value="<?= $batch['tanggal_produksi']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Tipe Botol & Pengemasan</label>
                    <input type="text" name="pengemasan" class="form-control form-control-sm" value="<?= $batch['pengemasan']; ?>" required>
                </div>
            </div>
            <div class="mt-4 text-end">
                <a href="<?= base_url('dashboard/pengolah'); ?>" class="btn btn-sm btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-sm btn-warning px-3">Update Log Produksi</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>