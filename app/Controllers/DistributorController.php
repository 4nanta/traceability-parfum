<?php

namespace App\Controllers;

use App\Models\DistributionBatchModel;
use App\Models\ProcessingBatchModel;

class DistributorController extends BaseController
{
    protected $distroModel;
    protected $pabrikModel;

    public function __construct()
    {
        $this->distroModel = new DistributionBatchModel();
        $this->pabrikModel = new ProcessingBatchModel();
    }

    public function index()
    {
        // JOIN ke tabel pabrik untuk tahu varian parfum apa yang dikirim
        $batches = $this->distroModel->select('distribution_batches.*, processing_batches.kode_produksi, processing_batches.jenis_parfum')
                                     ->join('processing_batches', 'processing_batches.id = distribution_batches.processing_batch_id')
                                     ->findAll();

        $data = [
            'title'   => 'Data Distribusi & QR Code',
            'batches' => $batches
        ];
        return view('distributor/index', $data);
    }

    public function create()
    {
        $data = [
            'title'            => 'Tambah Log Distribusi baru',
            'processing_batches' => $this->pabrikModel->findAll() // Untuk dropdown select produk pabrik
        ];
        return view('distributor/create', $data);
    }

    public function store()
    {
        $kode_distribusi = $this->request->getPost('kode_distribusi');
        
        // Jembatan pelacakan: QR Code akan mengarah ke halaman publik pelacakan produk
        // Alamat URL ini yang akan di-scan oleh konsumen nantinya
        $qr_url = base_url('trace/' . $kode_distribusi);

        $this->distroModel->save([
            'processing_batch_id' => $this->request->getPost('processing_batch_id'),
            'user_id'             => session()->get('id'),
            'kode_distribusi'     => $kode_distribusi, // Menyesuaikan nama kolom typo di database: kode_distributi
            'lokasi_tujuan'       => $this->request->getPost('lokasi_tujuan'),
            'status_pengiriman'   => $this->request->getPost('status_pengiriman'),
            'qr_code_string'      => $qr_url
        ]);

        $db = \Config\Database::connect();
    $db->table('delivery_logs')->insert([
        'kode_distribusi'   => $this->request->getPost('kode_distribusi'),
        'status_pengiriman' => 'Pending',
        'catatan'           => 'Barang telah didaftarkan dan menunggu pengiriman'
        ]);

        return redirect()->to('/dashboard/distributor')->with('success', 'Data distribusi dan QR Code berhasil dibuat.');
    }

    public function edit($id)
    {
        $data = [
            'title'              => 'Edit Log Distribusi',
            'batch'              => $this->distroModel->find($id),
            'processing_batches' => $this->pabrikModel->findAll()
        ];
        return view('distributor/edit', $data);
    }

    public function update($id)
    {
        $kode_distribusi = $this->request->getPost('kode_distribusi');
        $qr_url = base_url('trace/' . $kode_distribusi);

        $this->distroModel->update($id, [
            'processing_batch_id' => $this->request->getPost('processing_batch_id'),
            'kode_distributi'     => $kode_distribusi,
            'lokasi_tujuan'       => $this->request->getPost('lokasi_tujuan'),
            'status_pengiriman'   => $this->request->getPost('status_pengiriman'),
            'qr_code_string'      => $qr_url
        ]);

        return redirect()->to('/dashboard/distributor')->with('success', 'Data distribusi berhasil diperbarui.');
    }

    public function delete($id)
{
    // 1. Ambil data batch dulu untuk dapat kode_distribusi-nya
    $batch = $this->distroModel->find($id);
    
    if ($batch) {
        $kode = $batch['kode_distribusi'];

        // 2. Hapus log perjalanannya dulu di tabel delivery_logs
        $db = \Config\Database::connect();
        $db->table('delivery_logs')->where('kode_distribusi', $kode)->delete();

        // 3. Baru hapus data utama di tabel distribution_batches
        $this->distroModel->delete($id);
    }

    return redirect()->back()->with('success', 'Data dan riwayat perjalanan berhasil dihapus!');
}

    public function updateStatus($id)
{
    // 1. Ambil data pengiriman berdasarkan ID
    $batch = $this->distroModel->find($id);

    // 2. Simpan log baru ke tabel delivery_logs
    $db = \Config\Database::connect();
    $db->table('delivery_logs')->insert([
        'kode_distribusi'   => $batch['kode_distribusi'],
        'status_pengiriman' => $this->request->getPost('status_pengiriman'),
        'catatan'           => 'Status diubah ke ' . $this->request->getPost('status_pengiriman')
    ]);

    // 3. Update juga tabel utama agar status terakhir terlihat di dashboard
    $this->distroModel->update($id, [
        'status_pengiriman' => $this->request->getPost('status_pengiriman')
    ]);

    return redirect()->back()->with('success', 'Status berhasil diupdate dan log tersimpan!');
}

}