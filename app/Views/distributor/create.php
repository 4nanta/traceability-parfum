<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>
<div class="card col-md-8 mx-auto">
    <div class="card-header bg-white fw-bold text-warning">Form Pengiriman & Jembatan QR Code</div>
    <div class="card-body">
        <form action="<?= base_url('dashboard/distributor/store'); ?>" method="POST">
            <?= csrf_field(); ?>
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label small fw-bold text-success">Pilih Batch Produk Parfum Yang Siap Dikirim</label>
                    <select name="processing_batch_id" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Produk Hasil Peracikan Pabrik --</option>
                        <?php foreach ($processing_batches as $pb) : ?>
                            <option value="<?= $pb['id']; ?>"><?= $pb['kode_produksi']; ?> - <?= $pb['jenis_parfum']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Kode Resi / Distribusi</label>
                    <input type="text" name="kode_distribusi" class="form-control form-control-sm" required placeholder="Contoh: TRC-SVRN-001">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Lokasi Toko Tujuan / Hub</label>
                    <input type="text" name="lokasi_tujuan" class="form-control form-control-sm" required placeholder="Contoh: Official Store SVRN, Bandung">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Status Awal Logistik</label>
                    <select name="status_pengiriman" class="form-select form-select-sm" required>
                        <option value="pending">Pending (Persiapan)</option>
                        <option value="dikirim">Dikirim (Kurir Logistik)</option>
                        <option value="diterima">Diterima di Toko</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 text-end">
                <a href="<?= base_url('dashboard/distributor'); ?>" class="btn btn-sm btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-sm btn-warning text-dark fw-bold px-3">Generate QR & Simpan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>