<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Kategori as M_Kategori;

class Kategori extends BaseController
{
    public function index()
    {
        //
    }

    public function dashboard()
    {
        if (session()->get('ses_id') == "" or session()->get('ses_user') == "" or session()->get('ses_level') == "") {
            session()->setFlashdata('error', 'Anda Belum Login');
            return redirect()->to(base_url('admin/login-admin'));
        } else {
            echo view('Backend/Template/header');
            echo view('Backend/Template/sidebar');
            echo view('Backend/Login/dashboard_admin');
            echo view('Backend/Template/footer');
        }
    }

    public function input_data_kategori()
    {
        if (session()->get('ses_id') === "" or session()->get('ses_user') === "" or session()->get('ses_level') === "") {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        } else {
            echo view('Backend/Template/header');
            echo view('Backend/Template/sidebar');
            echo view('Backend/MasterKategori/input-kategori');
            echo view('Backend/Template/footer');
        }
    }

    public function simpan_data_kategori()
    {
        // Cek login
        if (
            session()->get('ses_id') === "" ||
            session()->get('ses_user') === "" ||
            session()->get('ses_level') === ""
        ) {
            return redirect()->to(base_url('admin/login-admin'))
                ->with('error', 'Silakan login terlebih dahulu!');
        }

        $modelKategori = new M_Kategori();

        // Ambil data dari form
        $data = $this->request->getPost([
            'nama_kategori',
        ]);

        // Validasi sederhana
        if (in_array("", $data)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Isian tidak boleh kosong!');
        }

        // Auto number ID kategori
        $last = $modelKategori->orderBy('id_kategor', 'DESC')->first();

        if (!$last) {
            $id = "KTG001";
        } else {
            $noUrut = (int)substr($last['id_kategor'], -3);
            $noUrut++;
            $id = "KTG" . sprintf("%03d", $noUrut);
        }

        // Data simpan
        $dataSimpan = [
            'id_kategor'    => $id,
            'nama_kategori'  => $data['nama_kategori'],
            'is_delete_katagori' => '0',
            'created_at'     => date('Y-m-d H:i:s'),
            'update_at'     => date('Y-m-d H:i:s'),
        ];

        $modelKategori->saveDataKategori($dataSimpan);

        return redirect()->to(base_url('admin/master-data-kategori'))
            ->with('success', 'Data Kategori Berhasil Ditambahkan!');
    }

    public function edit_data_kategori()
    {
        $uri = service('uri');
        $idEdit = $uri->getSegment(3);

        $modelKategori = new M_Kategori();

        $dataKategori = $modelKategori
            ->getDataKategori(['sha1(id_kategor)' => $idEdit])
            ->getRowArray();

        // Kalau data tidak ditemukan
        if (!$dataKategori) {
            return redirect()->to(base_url('admin/master-data-kategori'))
                ->with('error', 'Data tidak ditemukan!');
        }

        // Simpan ID ke session
        session()->set(['idUpdate' => $dataKategori['id_kategor']]);

        $page = $uri->getSegment(2);

        $data = [
            'page'          => $page,
            'web_title'     => 'Edit Data Kategori',
            'data_kategori' => $dataKategori
        ];

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterKategori/edit-kategori', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function update_data_kategori()
    {
        $modelKategori = new M_Kategori();

        $idUpdate = session()->get('idUpdate');

        // Ambil data dari form
        $data = $this->request->getPost([
            'nama_kategori',
        ]);

        // Validasi sederhana
        if (in_array("", $data)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Isian tidak boleh kosong!');
        }

        // Data update
        $dataUpdate = [
            'nama_kategori' => $data['nama_kategori'],
            'update_at'    => date('Y-m-d H:i:s'),
        ];

        $whereUpdate = ['id_kategor' => $idUpdate];

        // Update data
        $modelKategori->updateDataKategori($dataUpdate, $whereUpdate);

        // Hapus session
        session()->remove('idUpdate');

        return redirect()->to(base_url('admin/master-data-kategori'))
            ->with('success', 'Data Kategori Berhasil Diperbaharui!');
    }

    public function hapus_data_kategori()
    {
        $modelKategori = new M_Kategori();

        $uri = service('uri');
        $idHapus = $uri->getSegment(3);

        $dataUpdate = [
            'is_delete_katagori' => '1',
            'update_at'         => date('Y-m-d H:i:s'),
        ];

        $whereUpdate = ['sha1(id_kategor)' => $idHapus];

        // Update (soft delete)
        $modelKategori->updateDataKategori($dataUpdate, $whereUpdate);

        return redirect()->to(base_url('admin/master-data-kategori'))
            ->with('success', 'Data Kategori Berhasil Dihapus!');
    }

    public function master_data_kategori()
    {
        if (session()->get('ses_id') === "" or session()->get('ses_user') === "" or session()->get('ses_level') === "") {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        } else {
            $modelKategori = new M_Kategori; // inisiasi

            $uri = service('uri');
            $pages = $uri->getSegment(2);
            $dataKategori = $modelKategori->getDataKategori(['is_delete_katagori' => '0'])->getResultArray();

            $data['pages'] = $pages;
            $data['data_kategori'] = $dataKategori;

            echo view('Backend/Template/header', $data);
            echo view('Backend/Template/sidebar', $data);
            echo view('Backend/MasterKategori/master-data-kategori', $data);
            echo view('Backend/Template/footer', $data);
        }
    }
}
