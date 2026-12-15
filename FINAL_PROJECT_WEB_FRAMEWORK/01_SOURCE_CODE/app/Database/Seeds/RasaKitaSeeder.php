<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RasaKitaSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->ignore(true)->insertBatch([
            ['nama' => 'Admin RasaKita', 'username' => 'admin', 'no_hp' => '081234510001', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'role' => 'admin', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Dimas Saputra', 'username' => 'pembeli', 'no_hp' => '081234560103', 'password' => password_hash('pembeli123', PASSWORD_DEFAULT), 'role' => 'pembeli', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('kategori')->ignore(true)->insertBatch([
            ['nama' => 'Makanan Berat', 'slug' => 'makanan-berat', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Camilan', 'slug' => 'camilan', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Minuman', 'slug' => 'minuman', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('produk')->ignore(true)->insertBatch([
            [
                'kategori_id' => 1, 'nama' => 'Nasi Goreng Kampung', 'slug' => 'nasi-goreng-kampung',
                'jenis_sajian' => 'Makanan Utama', 'level_pedas' => 'Sedang', 'porsi_gram' => 350,
                'bahan_utama' => 'Nasi, ayam, telur, kecap, bawang', 'harga' => 28000, 'stok' => 18,
                'deskripsi' => 'Nasi goreng khas dengan ayam suwir, telur, acar, dan kerupuk.', 'foto' => null,
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kategori_id' => 1, 'nama' => 'Ayam Geprek Sambal Bawang', 'slug' => 'ayam-geprek-sambal-bawang',
                'jenis_sajian' => 'Makanan Utama', 'level_pedas' => 'Pedas', 'porsi_gram' => 400,
                'bahan_utama' => 'Ayam, sambal bawang, nasi', 'harga' => 32000, 'stok' => 14,
                'deskripsi' => 'Ayam krispi digeprek dengan sambal bawang pedas dan nasi hangat.', 'foto' => null,
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kategori_id' => 1, 'nama' => 'Mie Goreng Jawa', 'slug' => 'mie-goreng-jawa',
                'jenis_sajian' => 'Makanan Utama', 'level_pedas' => 'Ringan', 'porsi_gram' => 300,
                'bahan_utama' => 'Mie, ayam, sayuran, kecap', 'harga' => 25000, 'stok' => 12,
                'deskripsi' => 'Mie goreng Jawa manis gurih dengan ayam dan sayuran segar.', 'foto' => null,
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kategori_id' => 2, 'nama' => 'Tahu Crispy Sambal Matah', 'slug' => 'tahu-crispy-sambal-matah',
                'jenis_sajian' => 'Camilan', 'level_pedas' => 'Sedang', 'porsi_gram' => 180,
                'bahan_utama' => 'Tahu, sambal matah, daun jeruk', 'harga' => 18000, 'stok' => 22,
                'deskripsi' => 'Tahu krispi dengan sambal matah segar dan aroma daun jeruk.', 'foto' => null,
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kategori_id' => 2, 'nama' => 'Kentang Goreng Keju', 'slug' => 'kentang-goreng-keju',
                'jenis_sajian' => 'Camilan', 'level_pedas' => 'Tidak Pedas', 'porsi_gram' => 200,
                'bahan_utama' => 'Kentang, keju, parsley', 'harga' => 22000, 'stok' => 16,
                'deskripsi' => 'Kentang goreng renyah dengan taburan keju dan parsley.', 'foto' => null,
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'kategori_id' => 3, 'nama' => 'Es Teh Lemon', 'slug' => 'es-teh-lemon',
                'jenis_sajian' => 'Minuman Dingin', 'level_pedas' => 'Tidak Pedas', 'porsi_gram' => 300,
                'bahan_utama' => 'Teh, lemon, gula aren', 'harga' => 12000, 'stok' => 30,
                'deskripsi' => 'Teh segar dengan lemon dan gula aren, cocok untuk menemani makanan.', 'foto' => null,
                'is_aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        $this->db->table('orders')->ignore(true)->insert([
            'invoice' => 'RK-20261215-0001',
            'user_id' => 2,
            'nama_penerima' => 'Dimas Saputra',
            'no_hp' => '081234560103',
            'alamat_pengiriman' => 'Jl. Mulyosari Utara No. 7, Surabaya',
            'subtotal' => 60000,
            'ongkir' => 0,
            'total' => 60000,
            'status' => 'selesai',
            'bukti_bayar' => null,
            'nomor_resi' => 'RASA-0001',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->db->table('order_items')->ignore(true)->insertBatch([
            ['order_id' => 1, 'produk_id' => 1, 'nama_produk' => 'Nasi Goreng Kampung', 'catatan_porsi' => 'Porsi Regular', 'harga' => 28000, 'qty' => 1, 'subtotal' => 28000],
            ['order_id' => 1, 'produk_id' => 4, 'nama_produk' => 'Tahu Crispy Sambal Matah', 'catatan_porsi' => 'Porsi Regular', 'harga' => 18000, 'qty' => 1, 'subtotal' => 18000],
            ['order_id' => 1, 'produk_id' => 6, 'nama_produk' => 'Es Teh Lemon', 'catatan_porsi' => 'Standar', 'harga' => 12000, 'qty' => 1, 'subtotal' => 12000],
        ]);
    }
}
