<?php

namespace App\Controllers;

class TraceController extends BaseController
{
   // Pastikan di dalam Controller kamu seperti ini:
public function index($kode = null)
{
    // 1. Ambil info utama barang dari tabel distribusi
    $model = new \App\Models\DistributionBatchModel();
    $data['batch'] = $model->where('kode_distribusi', $kode)->first();

    // 2. AMBIL RIWAYAT (TIMELINE) DARI TABEL LOGS
    $db = \Config\Database::connect();
    $data['logs'] = $db->table('delivery_logs')
                       ->where('kode_distribusi', $kode)
                       ->orderBy('created_at', 'DESC') // Dari yang terbaru ke yang lama
                       ->get()->getResultArray();
                       
    // Coba hapus comment di bawah ini nanti untuk cek apakah data log sudah terambil
     //dd($data['logs']); 
                          
    return view('public/trace', $data);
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