<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Rak as ModelsRak;

class Rak extends BaseController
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

    public function input_data_rak()
    {
        if (session()->get('ses_id') === "" || session()->get('ses_user') === "" || session()->get('ses_level') === "") {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        }

        echo view('Backend/Template/header');
        echo view('Backend/Template/sidebar');
        echo view('Backend/MasterRak/input-rak');
        echo view('Backend/Template/footer');
    }

    public function simpan_data_rak()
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

        $modelRak = new ModelsRak();

        // Ambil data dari form
        $data = $this->request->getPost(['nama_rak']);

        // Validasi sederhana
        if (in_array("", $data)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Isian tidak boleh kosong!');
        }

        // Cek nama rak duplikat
        $cekRak = $modelRak
            ->where('nama_rak', $data['nama_rak'])
            ->countAllResults();

        if ($cekRak > 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nama rak sudah terdaftar!');
        }

        // Auto number ID rak
        $last = $modelRak->orderBy('id_rak', 'DESC')->first();

        if (!$last) {
            $id = "RAK001";
        } else {
            $noUrut = (int)substr($last['id_rak'], -3);
            $noUrut++;
            $id = "RAK" . sprintf("%03d", $noUrut);
        }

        // Data simpan
        $dataSimpan = [
            'id_rak' => $id,
            'nama_rak' => $data['nama_rak'],
            'is_delete_rak' => '0',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $modelRak->saveDataRak($dataSimpan);

        return redirect()->to(base_url('admin/master-data-rak'))
            ->with('success', 'Data Rak Berhasil Ditambahkan!');
    }

    public function edit_data_rak()
    {
        $uri = service('uri');
        $idEdit = $uri->getSegment(3);

        $modelRak = new ModelsRak();

        $dataRak = $modelRak
            ->getDataRak(['sha1(id_rak)' => $idEdit])
            ->getRowArray();

        // Kalau data tidak ditemukan
        if (!$dataRak) {
            return redirect()->to(base_url('admin/master-data-rak'))
                ->with('error', 'Data tidak ditemukan!');
        }

        // Simpan ID ke session
        session()->set(['idUpdate' => $dataRak['id_rak']]);

        $page = $uri->getSegment(2);

        $data = [
            'page' => $page,
            'web_title' => 'Edit Data Rak',
            'data_rak' => $dataRak
        ];

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterRak/edit-rak', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function update_data_rak()
    {
        $modelRak = new ModelsRak();

        $idUpdate = session()->get('idUpdate');

        // Ambil data dari form
        $data = $this->request->getPost(['nama_rak']);

        // Validasi sederhana
        if (in_array("", $data)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Isian tidak boleh kosong!');
        }

        // Data update
        $dataUpdate = [
            'nama_rak'   => $data['nama_rak'],
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $whereUpdate = ['id_rak' => $idUpdate];

        // Update data
        $modelRak->updateDataRak($dataUpdate, $whereUpdate);

        // Hapus session
        session()->remove('idUpdate');

        return redirect()->to(base_url('admin/master-data-rak'))
            ->with('success', 'Data Rak Berhasil Diperbaharui!');
    }

    public function hapus_data_rak()
    {
        $modelRak = new ModelsRak();

        $uri = service('uri');
        $idHapus = $uri->getSegment(3);

        $dataUpdate = [
            'is_delete_rak' => '1',
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $whereUpdate = ['sha1(id_rak)' => $idHapus];

        $modelRak->updateDataRak($dataUpdate, $whereUpdate);

        return redirect()->to(base_url('admin/master-data-rak'))
            ->with('success', 'Data Rak Berhasil Dihapus!');
    }

    public function master_data_rak()
    {
        if (session()->get('ses_id') === "" || session()->get('ses_user') === "" || session()->get('ses_level') === "") {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        }

        $modelRak = new ModelsRak();

        $uri = service('uri');
        $pages = $uri->getSegment(2);
        $dataRak = $modelRak->getDataRak(['is_delete_rak' => '0'])->getResultArray();

        $data['pages'] = $pages;
        $data['data_rak'] = $dataRak;

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterRak/master-data-rak', $data);
        echo view('Backend/Template/footer', $data);
    }
}
