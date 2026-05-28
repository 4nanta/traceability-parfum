<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>
<div class="card col-md-8 mx-auto">
    <div class="card-header bg-white fw-bold">Tambah Batch Bahan Baku Baru</div>
    <div class="card-body">
        <form action="<?= base_url('dashboard/supplier/store'); ?>" method="POST">
            <?= csrf_field(); ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Kode Batch</label>
                    <input type="text" name="kode_batch" class="form-control form-control-sm" required placeholder="Contoh: SUP-BTI-001">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Nama Bahan Baku</label>
                    <input type="text" name="nama_bahan" class="form-control form-control-sm" required placeholder="Contoh: Essential Oil Jasmine">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Jenis Aroma</label>
                    <input type="text" name="jenis_aroma" class="form-control form-control-sm" required placeholder="Contoh: Floral / Sweet">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Asal Bahan (Negara/Kota)</label>
                    <input type="text" name="asal_bahan" class="form-control form-control-sm" required placeholder="Contoh: Grasse, Prancis">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Tanggal Masuk/Panen</label>
                    <input type="date" name="tanggal_masuk" class="form-control form-control-sm" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Deskripsi Tambahan</label>
                    <textarea name="deskripsi" class="form-control form-control-sm" rows="3" placeholder="Informasi ekstra kualitas bahan baku..."></textarea>
                </div>
            </div>
            <div class="mt-4 text-end">
                <a href="<?= base_url('dashboard/supplier'); ?>" class="btn btn-sm btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-sm btn-primary px-3">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>