<?php

namespace App\Models;

use CodeIgniter\Model;

class ProcessingBatchModel extends Model
{
    protected $table            = 'processing_batches';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['supplier_batch_id', 'user_id', 'kode_produksi', 'jenis_parfum', 'tanggal_produksi', 'pengemasan'];
    protected $useTimestamps    = false;
}