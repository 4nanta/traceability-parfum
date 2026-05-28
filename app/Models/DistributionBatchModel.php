<?php

namespace App\Models;

use CodeIgniter\Model;

class DistributionBatchModel extends Model
{
    protected $table            = 'distribution_batches';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['processing_batch_id', 'user_id', 'kode_distribusi', 'lokasi_tujuan', 'status_pengiriman', 'qr_code_string'];
    protected $useTimestamps    = false;
}