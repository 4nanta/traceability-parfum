<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTraceabilityTables extends Migration
{
    public function up()
    {
        // 1. Tabel Users
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'username'   => ['type' => 'VARCHAR', 'constraint' => '50', 'unique' => true],
            'password'   => ['type' => 'VARCHAR', 'constraint' => '255'],
            'role'       => ['type' => 'ENUM', 'constraint' => ['admin', 'supplier', 'pengolah', 'distributor']],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true); // 'true' agar IF NOT EXISTS

        // 2. Tabel Supplier Batches (Hulu)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kode_batch'    => ['type' => 'VARCHAR', 'constraint' => '50', 'unique' => true],
            'nama_bahan'    => ['type' => 'VARCHAR', 'constraint' => '100'],
            'jenis_aroma'   => ['type' => 'VARCHAR', 'constraint' => '50'],
            'asal_bahan'    => ['type' => 'VARCHAR', 'constraint' => '100'],
            'tanggal_masuk' => ['type' => 'DATE'],
            'deskripsi'     => ['type' => 'TEXT', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('supplier_batches', true);

        // 3. Tabel Processing Batches (Pabrik)
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'supplier_batch_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kode_produksi'     => ['type' => 'VARCHAR', 'constraint' => '50', 'unique' => true],
            'jenis_parfum'      => ['type' => 'VARCHAR', 'constraint' => '100'],
            'tanggal_produksi'  => ['type' => 'DATE'],
            'pengemasan'        => ['type' => 'VARCHAR', 'constraint' => '100'],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('supplier_batch_id', 'supplier_batches', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('processing_batches', true);

        // 4. Tabel Distribution Batches (Hilir)
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'processing_batch_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kode_distribusi'     => ['type' => 'VARCHAR', 'constraint' => '50', 'unique' => true],
            'lokasi_tujuan'       => ['type' => 'VARCHAR', 'constraint' => '255'],
            'status_pengiriman'   => ['type' => 'ENUM', 'constraint' => ['Pending', 'Dikirim', 'Diterima'], 'default' => 'Pending'],
            'qr_code_string'      => ['type' => 'VARCHAR', 'constraint' => '255'],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('processing_batch_id', 'processing_batches', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('distribution_batches', true);
    }

    public function down()
    {
        // Untuk melakukan rollback jika diperlukan
        $this->forge->dropTable('distribution_batches', true);
        $this->forge->dropTable('processing_batches', true);
        $this->forge->dropTable('supplier_batches', true);
        $this->forge->dropTable('users', true);
    }
}