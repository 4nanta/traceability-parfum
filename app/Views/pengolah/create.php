<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>
<div class="card col-md-8 mx-auto">
    <div class="card-header bg-white fw-bold text-success">Form Input Transformasi Produksi (Pabrik)</div>
    <div class="card-body">
        <form action="<?= base_url('dashboard/pengolah/store'); ?>" method="POST">
            <?= csrf_field(); ?>
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label small fw-bold text-primary">Hubungkan ke Batch Bahan Baku Hulu (Traceability)</label>
                    <select name="supplier_batch_id" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Asal Bahan Mentah Supplier --</option>
                        <?php foreach ($supplier_batches as $sb) : ?>
                            <option value="<?= $sb['id']; ?>"><?= $sb['kode_batch']; ?> - <?= $sb['nama_bahan']; ?> (Asal: <?= $sb['asal_bahan']; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Kode Produksi Baru (Pabrik)</label>
                    <input type="text" name="kode_produksi" class="form-control form-control-sm" required placeholder="Contoh: PRD-JSM-2026">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Nama Varian / Jenis Parfum</label>
                    <input type="text" name="jenis_parfum" class="form-control form-control-sm" required placeholder="Contoh: SVRN Royal Jasmine Eau de Parfum">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Tanggal Peracikan/Produksi</label>
                    <input type="date" name="tanggal_produksi" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Tipe Botol & Pengemasan</label>
                    <input type="text" name="pengemasan" class="form-control form-control-sm" required placeholder="Contoh: Botol Kaca Kaca 50ml + Box Segel">
                </div>
            </div>
            <div class="mt-4 text-end">
                <a href="<?= base_url('dashboard/pengolah'); ?>" class="btn btn-sm btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-sm btn-success px-3">Simpan Log Produksi</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>