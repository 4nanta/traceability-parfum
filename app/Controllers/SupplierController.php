<?php

namespace App\Controllers;

use App\Models\SupplierBatchModel;

class SupplierController extends BaseController
{
    protected $supplierModel;

    public function __construct()
    {
        $this->supplierModel = new SupplierBatchModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Data Bahan Baku Supplier',
            'batches' => $this->supplierModel->findAll()
        ];
        return view('supplier/index', $data);
    }

    public function create()
    {
        return view('supplier/create', ['title' => 'Tambah Batch Bahan']);
    }

    public function store()
    {
        $this->supplierModel->save([
            'user_id'       => session()->get('id'),
            'kode_batch'    => $this->request->getPost('kode_batch'),
            'nama_bahan'    => $this->request->getPost('nama_bahan'),
            'jenis_aroma'   => $this->request->getPost('jenis_aroma'),
            'asal_bahan'    => $this->request->getPost('asal_bahan'),
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
            'deskripsi'     => $this->request->getPost('deskripsi')
        ]);

        return redirect()->to('/dashboard/supplier')->with('success', 'Data batch bahan baku berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Batch Bahan',
            'batch' => $this->supplierModel->find($id)
        ];
        return view('supplier/edit', $data);
    }

    public function update($id)
    {
        $this->supplierModel->update($id, [
            'kode_batch'    => $this->request->getPost('kode_batch'),
            'nama_bahan'    => $this->request->getPost('nama_bahan'),
            'jenis_aroma'   => $this->request->getPost('jenis_aroma'),
            'asal_bahan'    => $this->request->getPost('asal_bahan'),
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
            'deskripsi'     => $this->request->getPost('deskripsi')
        ]);

        return redirect()->to('/dashboard/supplier')->with('success', 'Data batch berhasil diperbarui.');
    }

    public function delete($id)
    {
        try {
            $this->supplierModel->delete($id);
            return redirect()->to('/dashboard/supplier')->with('success', 'Data berhasil dihapus.');
        } catch (\Exception $e) {
            // Menangkap error foreign key restrict agar data berantai aman
            return redirect()->to('/dashboard/supplier')->with('error', 'Gagal dihapus! Data ini sudah digunakan pada proses peracikan pabrik.');
        }
    }
}