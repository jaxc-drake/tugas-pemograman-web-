<?php

namespace App\Controllers;

use App\Models\Anggota as M_Anggota;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Anggota extends BaseController
{
    public function index()
    {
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

    public function input_data_anggota()
    {
        if (session()->get('ses_id') === "" or session()->get('ses_user') === "" or session()->get('ses_level') === "") {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        } else {
            echo view('Backend/Template/header');
            echo view('Backend/Template/sidebar');
            echo view('Backend/MasterAnggota/input-anggota');
            echo view('Backend/Template/footer');
        }
    }

    public function simpan_data_anggota()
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

        $modelAnggota = new M_Anggota();

        // Ambil data dari form
        $data = $this->request->getPost([
            'nama_anggota',
            'jenis_kelamin',
            'no_tlp',
            'alamat',
            'email',
            'password'
        ]);

        // Validasi sederhana
        if (in_array("", $data)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Isian tidak boleh kosong!');
        }

        // Cek email
        $cekEmail = $modelAnggota
            ->where('email', $data['email'])
            ->countAllResults();

        if ($cekEmail > 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email sudah terdaftar!');
        }

        // Auto number ID anggota
        $last = $modelAnggota->orderBy('id_anggota', 'DESC')->first();

        if (!$last) {
            $id = "AGT001";
        } else {
            $noUrut = (int)substr($last['id_anggota'], -3);
            $noUrut++;
            $id = "AGT" . sprintf("%03d", $noUrut);
        }

        // Data simpan
        $dataSimpan = [
            'id_anggota' => $id,
            'nama_anggota' => $data['nama_anggota'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'no_tlp' => $data['no_tlp'],
            'alamat' => $data['alamat'],
            'email' => $data['email'],
            'password_anggota' => password_hash($data['password'], PASSWORD_DEFAULT),
            'is_delete_anggota' => '0',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $modelAnggota->saveDataAnggota($dataSimpan);

        return redirect()->to(base_url('admin/master-data-anggota'))
            ->with('success', 'Data Anggota Berhasil Ditambahkan!');
    }

    public function edit_data_anggota()
    {
        $uri = service('uri');
        $idEdit = $uri->getSegment(3);

        $modelAnggota = new M_Anggota();

        $dataAnggota = $modelAnggota
            ->getDataAnggota(['sha1(id_anggota)' => $idEdit])
            ->getRowArray();

        // Kalau data tidak ditemukan
        if (!$dataAnggota) {
            return redirect()->to(base_url('admin/master-data-anggota'))
                ->with('error', 'Data tidak ditemukan!');
        }

        // Simpan ID ke session
        session()->set(['idUpdate' => $dataAnggota['id_anggota']]);

        $page = $uri->getSegment(2);

        $data = [
            'page' => $page,
            'web_title' => 'Edit Data Anggota',
            'data_anggota' => $dataAnggota
        ];

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterAnggota/edit-anggota', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function update_data_anggota()
    {
        $modelAnggota = new M_Anggota();

        $idUpdate = session()->get('idUpdate');

        // Ambil data dari form
        $data = $this->request->getPost([
            'nama_anggota',
            'jenis_kelamin',
            'no_tlp',
            'alamat',
            'email',
            'password'
        ]);

        // Validasi sederhana
        if (in_array("", $data)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Isian tidak boleh kosong!');
        }

        // Data update
        $dataUpdate = [
            'nama_anggota' => $data['nama_anggota'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'no_tlp' => $data['no_tlp'],
            'alamat' => $data['alamat'],
            'email' => $data['email'],
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Kalau password diisi → update
        if (!empty($data['password_anggota'])) {
            $dataUpdate['password'] = password_hash($data['password_anggota'], PASSWORD_DEFAULT);
        }

        $whereUpdate = ['id_anggota' => $idUpdate];

        // Update data
        $modelAnggota->updateDataAnggota($dataUpdate, $whereUpdate);

        // Hapus session
        session()->remove('idUpdate');

        return redirect()->to(base_url('admin/master-data-anggota'))
            ->with('success', 'Data Anggota Berhasil Diperbaharui!');
    }

    public function hapus_data_anggota()
    {
        $modelAnggota = new M_Anggota();

        $uri = service('uri');
        $idHapus = $uri->getSegment(3);

        $dataUpdate = [
            'is_delete_anggota' => '1',
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $whereUpdate = ['sha1(id_anggota)' => $idHapus];

        // Update (soft delete)
        $modelAnggota->updateDataAnggota($dataUpdate, $whereUpdate);

        return redirect()->to(base_url('admin/master-data-anggota'))
            ->with('success', 'Data Admin Berhasil Dihapus!');
    }

    public function master_data_anggota()
    {
        if (session()->get('ses_id') === "" or session()->get('ses_user') === "" or session()->get('ses_level') === "") {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        } else {
            $modelAnggota = new M_Anggota; // inisiasi

            $uri = service('uri');
            $pages = $uri->getSegment(2);
            $dataUser = $modelAnggota->getDataAnggota(['is_delete_anggota' => '0'])->getResultArray();

            $data['pages'] = $pages;
            $data['data_user'] = $dataUser;

            echo view('Backend/Template/header', $data);
            echo view('Backend/Template/sidebar', $data);
            echo view('Backend/MasterAnggota/master-data-anggota', $data);
            echo view('Backend/Template/footer', $data);
        }
    }
}
