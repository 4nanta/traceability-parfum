<?php

namespace App\Controllers;

use App\Models\SupplierBatchModel;
use App\Models\ProcessingBatchModel;
use App\Models\DistributionBatchModel;

class DashboardController extends BaseController
{
    public function index()
{
    $supplierModel = new SupplierBatchModel();
    $pabrikModel   = new ProcessingBatchModel();
    $distroModel   = new DistributionBatchModel();
    
    // Tambahkan koneksi database untuk menghitung status
    $db = \Config\Database::connect();

    $data = [
        'title'     => 'Dashboard - Traceability',
        'count_sup' => $supplierModel->countAllResults(),
        'count_prc' => $pabrikModel->countAllResults(),
        'count_dst' => $distroModel->countAllResults(),
        
        // Tambahkan baris ini:
        'count_pending'  => $db->table('distribution_batches')->where('status_pengiriman', 'Pending')->countAllResults(),
        'count_dikirim'  => $db->table('distribution_batches')->where('status_pengiriman', 'Dikirim')->countAllResults(),
        'count_diterima' => $db->table('distribution_batches')->where('status_pengiriman', 'Diterima')->countAllResults(),
    ];

    return view('dashboard/index', $data);
}
}