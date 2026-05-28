<?php

namespace App\Controllers;

use App\Models\ProcessingBatchModel;
use App\Models\SupplierBatchModel;

class PengolahController extends BaseController
{
    protected $pabrikModel;
    protected $supplierModel;

    public function __construct()
    {
        $this->pabrikModel   = new ProcessingBatchModel();
        $this->supplierModel = new SupplierBatchModel();
    }

    public function index()
    {
        // QUERY JOIN: Menghubungkan batch pabrik dengan batch asal bahan baku supplier
        $batches = $this->pabrikModel->select('processing_batches.*, supplier_batches.kode_batch as hulu_kode, supplier_batches.nama_bahan as hulu_bahan')
                                     ->join('supplier_batches', 'supplier_batches.id = processing_batches.supplier_batch_id')
                                     ->findAll();

        $data = [
            'title'   => 'Data Peracikan Pabrik (Pengolah)',
            'batches' => $batches
        ];
        return view('pengolah/index', $data);
    }

    public function create()
    {
        $data = [
            'title'            => 'Tambah Batch Produksi Parfum',
            'supplier_batches' => $this->supplierModel->findAll() // Mengambil data supplier untuk dropdown select
        ];
        return view('pengolah/create', $data);
    }

    public function store()
    {
        $this->pabrikModel->save([
            'supplier_batch_id' => $this->request->getPost('supplier_batch_id'),
            'user_id'           => session()->get('id'),
            'kode_produksi'     => $this->request->getPost('kode_produksi'),
            'jenis_parfum'      => $this->request->getPost('jenis_parfum'),
            'tanggal_produksi'  => $this->request->getPost('tanggal_produksi'),
            'pengemasan'        => $this->request->getPost('pengemasan')
        ]);

        return redirect()->to('/dashboard/pengolah')->with('success', 'Data transformasi produksi berhasil dicatat.');
    }

    public function edit($id)
    {
        $data = [
            'title'            => 'Edit Data Produksi',
            'batch'            => $this->pabrikModel->find($id),
            'supplier_batches' => $this->supplierModel->findAll()
        ];
        return view('pengolah/edit', $data);
    }

    public function update($id)
    {
        $this->pabrikModel->update($id, [
            'supplier_batch_id' => $this->request->getPost('supplier_batch_id'),
            'kode_produksi'     => $this->request->getPost('kode_produksi'),
            'jenis_parfum'      => $this->request->getPost('jenis_parfum'),
            'tanggal_produksi'  => $this->request->getPost('tanggal_produksi'),
            'pengemasan'        => $this->request->getPost('pengemasan')
        ]);

        return redirect()->to('/dashboard/pengolah')->with('success', 'Data produksi berhasil diperbarui.');
    }

    public function delete($id)
    {
        try {
            $this->pabrikModel->delete($id);
            return redirect()->to('/dashboard/pengolah')->with('success', 'Data produksi berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->to('/dashboard/pengolah')->with('error', 'Gagal dihapus! Data produksi ini sudah digunakan oleh entitas logistik/distributor.');
        }
    }
}