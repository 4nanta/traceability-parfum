<div class="container mt-5">
    <h5>Riwayat Pengiriman: <?= $produk['kode_distribusi']; ?></h5>
    
    <div class="mt-4">
        <?php foreach ($logs as $log): ?>
            <div class="d-flex mb-3">
                <div class="text-center me-3">
                    <div class="rounded-circle bg-primary text-white" style="width: 30px; height: 30px;">•</div>
                    <div style="width: 2px; height: 50px; background: #ddd; margin: 0 auto;"></div>
                </div>
                <div>
                    <strong><?= ucfirst($log['status_pengiriman']); ?></strong>
                    <p class="text-muted small"><?= $log['created_at']; ?> - <?= $log['catatan']; ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>