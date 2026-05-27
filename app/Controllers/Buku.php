<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Buku as M_Buku;
use App\Models\Kategori as M_Kategori;
use App\Models\Rak as M_Rak;

class Buku extends BaseController
{
    public function index()
    {
        //
    }

    public function input_data_buku()
    {
        if (session()->get('ses_id') === "" or session()->get('ses_user') === "" or session()->get('ses_level') === "") {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        } else {
            $modelKategori = new M_Kategori();
            $modelRak = new M_Rak();

            $uri = service('uri');
            $page = $uri->getSegment(2);

            $data['page'] = $page;
            $data['web_title'] = "Input Data Buku";
            $data['data_kategori'] = $modelKategori->getDataKategori(['is_delete_katagori' => '0'])->getResultArray();
            $data['data_rak'] = $modelRak->getDataRak(['is_delete_rak' => '0'])->getResultArray();

            echo view('Backend/Template/header', $data);
            echo view('Backend/Template/sidebar', $data);
            echo view('Backend/MasterBuku/input-buku', $data);
            echo view('Backend/Template/footer', $data);
        }
    }


    public function simpan_data_buku()
    {
        // Cek login
        if (
            session()->get('ses_id') === "" ||
            session()->get('ses_user') === "" ||
            session()->get('ses_level') === ""
        ) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        }

        $modelBuku = new M_Buku();

        $judulBuku = $this->request->getPost('judul_buku');
        $pengarang = $this->request->getPost('pengarang');
        $penerbit = $this->request->getPost('penerbit');
        $tahun = $this->request->getPost('tahun');
        $jumlahEksemplar = $this->request->getPost('jumlah_eksemplar');
        $kategoriBuku = $this->request->getPost('id_kategori');
        $keterangan = $this->request->getPost('keterangan');
        $rak = $this->request->getPost('id_rak');

        // Validasi file cover
        if (!$this->validate([
            'cover_buku' => 'uploaded[cover_buku]|max_size[cover_buku,5120]|ext_in[cover_buku,jpg,jpeg,png]',
        ])) {
            session()->setFlashdata('error', 'Format file yang diizinkan : jpg, jpeg, png dengan maksimal ukuran 5 MB');
            return redirect()->to('/admin/input-data-buku')->withInput();
        }

        // Validasi file e-book
        if (!$this->validate([
            'e_book' => 'uploaded[e_book]|max_size[e_book,10240]|ext_in[e_book,pdf]',
        ])) {
            session()->setFlashdata('error', 'Format file yang diizinkan : pdf dengan maksimal ukuran 10 MB');
            return redirect()->to('/admin/input-data-buku')->withInput();
        }

        // Upload cover buku
        $coverBuku = $this->request->getFile('cover_buku');
        $ext1 = $coverBuku->getClientExtension();
        $namaFile1 = "Cover-Buku-" . date("ymdHis") . "." . $ext1;
        $coverBuku->move('Assets/CoverBuku', $namaFile1);

        // Upload e-book
        $eBook = $this->request->getFile('e_book');
        $ext2 = $eBook->getClientExtension();
        $namaFile2 = "E-Book-" . date("ymdHis") . "." . $ext2;
        $eBook->move('Assets/E-Book', $namaFile2);

        // Auto number ID buku
        $hasil = $modelBuku->autoNumber()->getRowArray();
        if (!$hasil) {
            $id = "BKU001";
        } else {
            $kode = $hasil['id_buku'];
            $noUrut = (int)substr($kode, -3);
            $noUrut++;
            $id = "BKU" . sprintf("%03d", $noUrut);
        }

        $dataSimpan = [
            'id_buku' => $id,
            'judul_buku' => ucwords($judulBuku),
            'pengarang' => ucwords($pengarang),
            'penerbit' => ucwords($penerbit),
            'tahun' => $tahun,
            'jumlah_eksemplar' => $jumlahEksemplar,
            'id_kategori' => $kategoriBuku,
            'keterangan' => $keterangan,
            'id_rak' => $rak,
            'cover_buku' => $namaFile1,
            'e_book' => $namaFile2,
            'is_delete_buku' => '0',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $modelBuku->saveDataBuku($dataSimpan);

        session()->setFlashdata('success', 'Data Buku Berhasil Diperbaharui!');
        return redirect()->to(base_url('admin/master-data-buku'))
            ->with('success', 'Data Buku Berhasil Ditambahkan!');
    }

    public function edit_data_buku()
    {
        $uri = service('uri');
        $idEdit = $uri->getSegment(3);

        $modelBuku = new M_Buku();
        $modelKategori = new M_Kategori();
        $modelRak = new M_Rak();

        $dataBuku = $modelBuku
            ->getDataBuku(['sha1(id_buku)' => $idEdit])
            ->getRowArray();

        // Kalau data tidak ditemukan
        if (!$dataBuku) {
            return redirect()->to(base_url('admin/master-data-buku'))
                ->with('error', 'Data tidak ditemukan!');
        }

        // Simpan ID ke session
        session()->set(['idUpdate' => $dataBuku['id_buku']]);

        $page = $uri->getSegment(2);

        $data = [
            'page' => $page,
            'web_title' => 'Edit Data Buku',
            'data_buku' => $dataBuku,
            'data_kategori' => $modelKategori->getDataKategori(['is_delete_katagori' => '0'])->getResultArray(),
            'data_rak' => $modelRak->getDataRak(['is_delete_rak' => '0'])->getResultArray(),
        ];

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterBuku/edit-buku', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function update_data_buku()
    {
        $modelBuku = new M_Buku();

        $idUpdate = session()->get('idUpdate');

        $judulBuku = $this->request->getPost('judul_buku');
        $pengarang = $this->request->getPost('pengarang');
        $penerbit = $this->request->getPost('penerbit');
        $tahun = $this->request->getPost('tahun');
        $jumlahEksemplar = $this->request->getPost('jumlah_eksemplar');
        $kategoriBuku = $this->request->getPost('id_kategori');
        $keterangan = $this->request->getPost('keterangan');
        $rak = $this->request->getPost('id_rak');

        // Ambil data lama untuk file
        $dataLama = $modelBuku->getDataBuku(['id_buku' => $idUpdate])->getRowArray();

        // Handle upload cover buku
        $coverBuku = $this->request->getFile('cover_buku');
        if ($coverBuku->isValid() && !$coverBuku->hasMoved()) {

            // Validasi hanya jika file baru dipilih
            if ($coverBuku->getSize() > 5120 * 1024) {
                session()->setFlashdata('error', 'Maksimal ukuran cover : 5 MB');
                return redirect()->back()->withInput();
            }
            if (!in_array($coverBuku->getClientExtension(), ['jpg', 'jpeg', 'png'])) {
                session()->setFlashdata('error', 'Format file cover yang diizinkan : jpg, jpeg, png');
                return redirect()->back()->withInput();
            }

            // Hapus file lama
            if (file_exists('Assets/CoverBuku/' . $dataLama['cover_buku'])) {
                unlink('Assets/CoverBuku/' . $dataLama['cover_buku']);
            }

            $ext1 = $coverBuku->getClientExtension();
            $namaFile1 = "Cover-Buku-" . date("ymdHis") . "." . $ext1;
            $coverBuku->move('Assets/CoverBuku', $namaFile1);

        } else {
            // Tidak ada file baru, pakai file lama
            $namaFile1 = $dataLama['cover_buku'];
        }

        // Handle upload e-book
        $eBook = $this->request->getFile('e_book');
        if ($eBook->isValid() && !$eBook->hasMoved()) {

            // Validasi hanya jika file baru dipilih
            if ($eBook->getSize() > 10240 * 1024) {
                session()->setFlashdata('error', 'Maksimal ukuran e-book : 10 MB');
                return redirect()->back()->withInput();
            }
            if ($eBook->getClientExtension() !== 'pdf') {
                session()->setFlashdata('error', 'Format file e-book yang diizinkan : pdf');
                return redirect()->back()->withInput();
            }

            // Hapus file lama
            if (file_exists('Assets/E-Book/' . $dataLama['e_book'])) {
                unlink('Assets/E-Book/' . $dataLama['e_book']);
            }

            $ext2 = $eBook->getClientExtension();
            $namaFile2 = "E-Book-" . date("ymdHis") . "." . $ext2;
            $eBook->move('Assets/E-Book', $namaFile2);

        } else {
            // Tidak ada file baru, pakai file lama
            $namaFile2 = $dataLama['e_book'];
        }

        $dataUpdate = [
            'judul_buku' => ucwords($judulBuku),
            'pengarang' => ucwords($pengarang),
            'penerbit' => ucwords($penerbit),
            'tahun' => $tahun,
            'jumlah_eksemplar' => $jumlahEksemplar,
            'id_kategori' => $kategoriBuku,
            'keterangan' => $keterangan,
            'id_rak' => $rak,
            'cover_buku' => $namaFile1,
            'e_book' => $namaFile2,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $modelBuku->updateDataBuku($dataUpdate, ['id_buku' => $idUpdate]);

        session()->remove('idUpdate');
        session()->setFlashdata('success', 'Data Buku Berhasil Diperbaharui!');
        return redirect()->to(base_url('admin/master-data-buku'));
    }

    public function hapus_data_buku()
    {
        // Cek login
        if (
            session()->get('ses_id') === "" ||
            session()->get('ses_user') === "" ||
            session()->get('ses_level') === ""
        ) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        }

        $modelBuku = new M_Buku();

        $uri = service('uri');
        $idHapus = $uri->getSegment(3);

        // Ambil data buku untuk hapus file lama
        $dataHapus = $modelBuku->getDataBuku(['sha1(id_buku)' => $idHapus])->getRowArray();

        // Hapus file cover dan e-book lama
        if ($dataHapus) {
            if (file_exists('Assets/CoverBuku/' . $dataHapus['cover_buku'])) {
                unlink('Assets/CoverBuku/' . $dataHapus['cover_buku']);
            }
            if (file_exists('Assets/E-Book/' . $dataHapus['e_book'])) {
                unlink('Assets/E-Book/' . $dataHapus['e_book']);
            }
        }

        // Soft delete
        $dataUpdate = [
            'is_delete_buku' => '1',
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $modelBuku->updateDataBuku($dataUpdate, ['sha1(id_buku)' => $idHapus]);

        session()->setFlashdata('success', 'Data Buku Berhasil Dihapus!');
        return redirect()->to(base_url('admin/master-data-buku'));
    }

    public function master_data_buku()
    {
        if (session()->get('ses_id') === "" or session()->get('ses_user') === "" or session()->get('ses_level') === "") {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        } else {
            $modelBuku = new M_Buku();

            $dataBuku = $modelBuku->getDataBukuJoin(['tbl_buku.is_delete_buku' => '0'])->getResultArray();

            $uri = service('uri');
            $page = $uri->getSegment(2);

            $data['page'] = $page;
            $data['web_title'] = "Master Data Buku";
            $data['data_buku'] = $dataBuku;

            echo view('Backend/Template/header', $data);
            echo view('Backend/Template/sidebar', $data);
            echo view('Backend/MasterBuku/master-data-buku', $data);
            echo view('Backend/Template/footer', $data);
        }
    }
}
