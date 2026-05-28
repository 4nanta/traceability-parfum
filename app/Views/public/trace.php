<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at top right, #eef2ff, #f8fafc);
            min-height: 100vh;
            font-family: sans-serif;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .timeline-dot {
            width: 15px;
            height: 15px;
            background: #0d6efd;
            border-radius: 50%;
        }
        .timeline { border-left: 2px solid #dee2e6; margin-left: 7px; }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-dark">Track & Trace</h2>
                    <p class="text-muted">Status perjalanan produk Anda</p>
                </div>

                <div class="timeline position-relative ps-4">
                    <?php if (!empty($logs)) : ?>
                        <?php foreach ($logs as $t) : ?>
                            <div class="timeline-item pb-4 position-relative">
                                <div class="timeline-dot position-absolute start-0 translate-middle-x"></div>
                                <div class="glass-card p-4">
                                    <h6 class="fw-bold mb-1 text-primary"><?= esc($t['status_pengiriman']); ?></h6>
                                    <small class="text-muted"><?= esc($t['created_at']); ?></small>
                                    <p class="mt-2 mb-0 small"><?= esc($t['catatan']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="alert alert-warning text-center">
                            Data perjalanan tidak ditemukan.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</body>
</html>