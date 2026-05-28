<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplierBatchModel extends Model
{
    protected $table            = 'supplier_batches';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['user_id', 'kode_batch', 'nama_bahan', 'jenis_aroma', 'asal_bahan', 'tanggal_masuk', 'deskripsi'];
    protected $useTimestamps    = false;
}