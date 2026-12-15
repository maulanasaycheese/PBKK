<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\ProdukModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Produk extends BaseController
{
    public function index()
    {
        $list = (new ProdukModel())
            ->select('produk.*, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id')
            ->orderBy('produk.id', 'DESC')
            ->findAll();

        return view('admin/produk_index', [
            'title' => 'Kelola Menu | RasaKita Admin',
            'list'  => $list,
        ]);
    }

    public function create()
    {
        return view('admin/produk_form', [
            'title'    => 'Tambah Menu | RasaKita Admin',
            'produk'   => null,
            'kategori' => (new KategoriModel())->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama'         => 'required|min_length[3]|max_length[140]',
            'kategori_id'  => 'required|is_natural_no_zero',
            'jenis_sajian' => 'required|max_length[80]',
            'level_pedas'  => 'required|in_list[Tidak Pedas,Ringan,Sedang,Pedas]',
            'porsi_gram'   => 'required|integer|greater_than[0]',
            'bahan_utama'  => 'required|max_length[180]',
            'harga'        => 'required|integer|greater_than[0]',
            'stok'         => 'required|integer|greater_than_equal_to[0]',
            'deskripsi'    => 'required|min_length[10]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new ProdukModel();
        $data  = [
            'kategori_id'  => (int) $this->request->getPost('kategori_id'),
            'nama'         => trim((string) $this->request->getPost('nama')),
            'jenis_sajian' => trim((string) $this->request->getPost('jenis_sajian')),
            'level_pedas'  => (string) $this->request->getPost('level_pedas'),
            'porsi_gram'   => (int) $this->request->getPost('porsi_gram'),
            'bahan_utama'  => trim((string) $this->request->getPost('bahan_utama')),
            'harga'        => (int) $this->request->getPost('harga'),
            'stok'         => (int) $this->request->getPost('stok'),
            'deskripsi'    => trim((string) $this->request->getPost('deskripsi')),
            'is_aktif'     => $this->request->getPost('is_aktif') ? 1 : 0,
        ];
        $data['slug'] = $model->generateSlug($data['nama']);

        $file = $this->request->getFile('foto');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $this->validate(['foto' => 'is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto,2048]'])) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
            $folder = FCPATH . 'uploads/produk';
            if (! is_dir($folder)) {
                mkdir($folder, 0775, true);
            }
            $namaFoto = $file->getRandomName();
            $file->move($folder, $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $model->insert($data);

        return redirect()->to('/admin/produk')->with('success', 'Menu baru berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $produk = (new ProdukModel())->find($id);
        if (! $produk) {
            throw new PageNotFoundException('Produk tidak ditemukan.');
        }

        return view('admin/produk_form', [
            'title'    => 'Ubah Menu | RasaKita Admin',
            'produk'   => $produk,
            'kategori' => (new KategoriModel())->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $model  = new ProdukModel();
        $produk = $model->find($id);
        if (! $produk) {
            throw new PageNotFoundException('Produk tidak ditemukan.');
        }

        $rules = [
            'nama'         => 'required|min_length[3]|max_length[140]',
            'kategori_id'  => 'required|is_natural_no_zero',
            'jenis_sajian' => 'required|max_length[80]',
            'level_pedas'  => 'required|in_list[Tidak Pedas,Ringan,Sedang,Pedas]',
            'porsi_gram'   => 'required|integer|greater_than[0]',
            'bahan_utama'  => 'required|max_length[180]',
            'harga'        => 'required|integer|greater_than[0]',
            'stok'         => 'required|integer|greater_than_equal_to[0]',
            'deskripsi'    => 'required|min_length[10]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'kategori_id'  => (int) $this->request->getPost('kategori_id'),
            'nama'         => trim((string) $this->request->getPost('nama')),
            'jenis_sajian' => trim((string) $this->request->getPost('jenis_sajian')),
            'level_pedas'  => (string) $this->request->getPost('level_pedas'),
            'porsi_gram'   => (int) $this->request->getPost('porsi_gram'),
            'bahan_utama'  => trim((string) $this->request->getPost('bahan_utama')),
            'harga'        => (int) $this->request->getPost('harga'),
            'stok'         => (int) $this->request->getPost('stok'),
            'deskripsi'    => trim((string) $this->request->getPost('deskripsi')),
            'is_aktif'     => $this->request->getPost('is_aktif') ? 1 : 0,
        ];
        $data['slug'] = $model->generateSlug($data['nama'], $id);

        $file = $this->request->getFile('foto');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $this->validate(['foto' => 'is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto,2048]'])) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
            $folder = FCPATH . 'uploads/produk';
            if (! is_dir($folder)) {
                mkdir($folder, 0775, true);
            }
            $namaFoto = $file->getRandomName();
            $file->move($folder, $namaFoto);
            $data['foto'] = $namaFoto;
            if (! empty($produk['foto']) && is_file($folder . '/' . $produk['foto'])) {
                @unlink($folder . '/' . $produk['foto']);
            }
        }

        $model->update($id, $data);

        return redirect()->to('/admin/produk')->with('success', 'Data menu berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model  = new ProdukModel();
        $produk = $model->find($id);
        if ($produk) {
            $model->delete($id);
            if (! empty($produk['foto']) && is_file(FCPATH . 'uploads/produk/' . $produk['foto'])) {
                @unlink(FCPATH . 'uploads/produk/' . $produk['foto']);
            }
        }

        return redirect()->to('/admin/produk')->with('success', 'Menu berhasil dihapus.');
    }
}
