<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Anggota as M_Anggota;
use App\Models\Peminjaman as M_Peminjaman;
use App\Models\Buku as M_Buku;


use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Label\LabelAlignment;
use Endroid\QrCode\Label\Font\OpenSans;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

class Peminjaman extends BaseController
{
    public function index()
    {
        //
    }

    public function data_transaksi_peminjaman()
    {
        if (session()->get('ses_id') === "" or session()->get('ses_user') === "" or session()->get('ses_level') === "") {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        } else {
            $modelPeminjaman = new M_Peminjaman();

            $uri = service('uri');
            $page = $uri->getSegment(2);

            $dataPeminjaman = $modelPeminjaman->getDataPeminjamanJoin()->getResultArray();

            $data['page'] = $page;
            $data['web_title'] = "Transaksi Peminjaman Buku";
            $data['data_peminjaman'] = $dataPeminjaman;

            echo view('Backend/Template/header', $data);
            echo view('Backend/Template/sidebar', $data);
            echo view('Backend/MasterPeminjaman/master-data-peminjaman', $data);
            echo view('Backend/Template/footer', $data);
        }
    }

    public function detail_peminjaman()
    {
        if (session()->get('ses_id') === "" or session()->get('ses_user') === "" or session()->get('ses_level') === "") {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to(base_url('admin/login-admin'));
        } else {
            $modelPeminjaman = new M_Peminjaman();

            $uri = service('uri');
            $page = $uri->getSegment(2);
            $idDetail = $uri->getSegment(3);

            // Ambil semua data lalu filter manual pakai sha1
            $semuaPeminjaman = $modelPeminjaman->getDataPeminjamanJoin()->getResultArray();

            $dataPeminjaman = null;
            foreach ($semuaPeminjaman as $row) {
                if (sha1($row['no_peminjaman']) === $idDetail) {
                    $dataPeminjaman = $row;
                    break;
                }
            }

            if (!$dataPeminjaman) {
                session()->setFlashdata('error', 'Data tidak ditemukan!');
                return redirect()->to(base_url('admin/data-transaksi-peminjaman'));
            }

            $dataDetail = $modelPeminjaman->getDataDetail([
                'tbl_detail_peminjaman.no_peminjaman' => $dataPeminjaman['no_peminjaman']
            ])->getResultArray();

            $data['page'] = $page;
            $data['web_title'] = "Detail Peminjaman";
            $data['data_peminjaman'] = $dataPeminjaman;
            $data['data_detail'] = $dataDetail;

            echo view('Backend/Template/header', $data);
            echo view('Backend/Template/sidebar', $data);
            echo view('Backend/MasterPeminjaman/detail-peminjaman', $data);
            echo view('Backend/Template/footer', $data);
        }
    }

    public function peminjaman_step1()
    {
        $uri = service('uri');
        $page = $uri->getSegment(2);

        $data['page'] = $page;
        $data['web_title'] = "Transaksi Peminjaman";

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterPeminjaman/Transaksi/peminjaman-step-1', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function peminjaman_step2()
    {
        $modelAnggota = new M_Anggota();
        $modelBuku = new M_Buku();
        $modelPeminjaman = new M_Peminjaman();

        $uri = service('uri');
        $page = $uri->getSegment(2);

        if ($this->request->getPost('id_anggota')) {
            $idAnggota = $this->request->getPost('id_anggota');
            session()->set(['idAgt' => $idAnggota]);
        } else {
            $idAnggota = session()->get('idAgt');
        }

        // Cek apakah anggota masih punya transaksi yang belum diselesaikan
        $cekPeminjaman = $modelPeminjaman->getDataPeminjaman([
            'id_anggota' => $idAnggota,
            'status_transaksi' => 'Berjalan'
        ])->getNumRows();

        if ($cekPeminjaman > 0) {
            session()->setFlashdata('error', 'Transaksi Tidak Dapat Dilakukan, Masih Ada Transaksi Peminjaman yang Belum Diselesaikan!!');
            return redirect()->back();
        } else {
            $dataAnggota = $modelAnggota->getDataAnggota(['id_anggota' => $idAnggota])->getRowArray();

            // Hanya tampilkan buku yang belum dihapus
            $dataBuku = $modelBuku->getDataBukuJoin(['tbl_buku.is_delete_buku' => '0'])->getResultArray();

            $jumlahTemp = $modelPeminjaman->getDataTemp(['tbl_temp_peminjaman.id_anggota' => $idAnggota])->getNumRows();
            $data['jumlahTemp'] = $jumlahTemp;

            // Mengambil data keseluruhan buku dari table buku di database
            $dataTemp = $modelPeminjaman->getDataTempJoin(['tbl_temp_peminjaman.id_anggota' => $idAnggota])->getResultArray();

            $data['page'] = $page;
            $data['web_title'] = "Transaksi Peminjaman";
            $data['dataAnggota'] = $dataAnggota;
            $data['dataBuku'] = $dataBuku;
            $data['dataTemp'] = $dataTemp;

            echo view('Backend/Template/header', $data);
            echo view('Backend/Template/sidebar', $data);
            echo view('Backend/MasterPeminjaman/Transaksi/peminjaman-step-2', $data);
            echo view('Backend/Template/footer', $data);
        }
    }

    public function simpan_temp_pinjam()
    {
        $modelPeminjaman = new M_Peminjaman();
        $modelBuku = new M_Buku();

        $uri = service('uri');
        $idBuku = $uri->getSegment(3);
        $dataBuku = $modelBuku->getDataBuku(['sha1(id_buku)' => $idBuku])->getRowArray();

        $adaTemp = $modelPeminjaman->getDataTemp(['sha1(id_buku)' => $idBuku])->getNumRows();
        $adaBerjalan = $modelPeminjaman->getDataPeminjaman([
            'id_anggota' => session()->get('idAgt'),
            'status_transaksi' => 'Berjalan'
        ])->getNumRows();

        if ($adaTemp) {
            session()->setFlashdata('error', 'Satu Anggota Hanya Bisa Meminjam 1 Buku dengan Judul yang Sama!');
            return redirect()->back();

        } elseif ($adaBerjalan) {
            session()->setFlashdata('error', 'Masih ada transaksi peminjaman yang belum diselesaikan, silakan selesaikan peminjaman sebelumnya terlebih dahulu!');
            return redirect()->back();

        } else {
            $dataSimpanTemp = [
                'id_anggota' => session()->get('idAgt'),
                'id_buku' => $dataBuku['id_buku'],
                'jumlah_temp' => '1'
            ];
            $modelPeminjaman->saveDataTemp($dataSimpanTemp);

            $stok = $dataBuku['jumlah_eksemplar'] - 1;
            $dataUpdate = [
                'jumlah_eksemplar' => $stok
            ];
            $modelBuku->updateDataBuku($dataUpdate, ['sha1(id_buku)' => $idBuku]);

            session()->setFlashdata('success', 'Buku Berhasil Ditambahkan ke Keranjang!');
            return redirect()->to(base_url('admin/peminjaman-step-2'));
        }
    }

    public function hapus_peminjaman()
    {
        $modelPeminjaman = new M_Peminjaman();
        $modelBuku = new M_Buku();

        $uri = service('uri');
        $idBuku = $uri->getSegment(3);
        $dataBuku = $modelBuku->getDataBuku(['sha1(id_buku)' => $idBuku])->getRowArray();

        $modelPeminjaman->hapusDataTemp([
            'sha1(id_buku)' => $idBuku,
            'id_anggota' => session()->get('idAgt')
        ]);

        $stok = $dataBuku['jumlah_eksemplar'] + 1;
        $dataUpdate = [
            'jumlah_eksemplar' => $stok
        ];
        $modelBuku->updateDataBuku($dataUpdate, ['sha1(id_buku)' => $idBuku]);

        session()->setFlashdata('success', 'Buku Berhasil Dihapus dari Keranjang!');
        return redirect()->to(base_url('admin/peminjaman-step-2'));
    }

    public function simpan_transaksi_peminjaman()
    {
        $modelPeminjaman = new M_Peminjaman();

        $idPeminjaman = date("ymdHis");
        $time_sekarang = time();
        $kembali = date("Y-m-d", strtotime("+7 days", $time_sekarang));
        $jumlahPinjam = $modelPeminjaman->getDataTemp(['id_anggota' => session()->get('idAgt')])->getNumRows();

        // Generate QR Code
        $namaQR = "qr_" . $idPeminjaman . ".png";

        $builder = new Builder(
            writer: new PngWriter(),
            writerOptions: [],
            validateResult: false,
            data: $idPeminjaman,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            labelText: $idPeminjaman,
            labelFont: new OpenSans(20),
            labelAlignment: LabelAlignment::Center,
            logoPath: FCPATH . 'Assets/logo_ubsi.png',
            logoResizeToWidth: 50,
            logoPunchoutBackground: true,
        );

        $result = $builder->build();
        $result->saveToFile(FCPATH . 'Assets/qr_code/' . $namaQR);

        // Data simpan peminjaman
        $dataSimpan = [
            'no_peminjaman' => $idPeminjaman,
            'id_anggota' => session()->get('idAgt'),
            'tgl_pinjam' => date("Y-m-d"),
            'total_pinjam' => $jumlahPinjam,
            'id_admin' => '-',
            'status_transaksi' => 'Berjalan',
            'status_ambil_buku' => 'Sudah Diambil',
            'qr_code' => $namaQR,
        ];
        $modelPeminjaman->saveDataPeminjaman($dataSimpan);

        // Simpan detail peminjaman
        $dataTemp = $modelPeminjaman->getDataTemp(['id_anggota' => session()->get('idAgt')])->getResultArray();
        foreach ($dataTemp as $sementara) {
            $simpanDetail = [
                'no_peminjaman' => $idPeminjaman,
                'id_buku' => $sementara['id_buku'],
                'status_pinjam' => 'Sedang Dipinjam',
                'perpanjangan' => '2',
                'tgl_kembali' => $kembali
            ];
            $modelPeminjaman->saveDataDetail($simpanDetail);
        }

        // Hapus data temp dan session
        $modelPeminjaman->hapusDataTemp(['id_anggota' => session()->get('idAgt')]);
        session()->remove('idAgt');

        session()->setFlashdata('success', 'Data Peminjaman Buku Berhasil Disimpan!');
        return redirect()->to(base_url('admin/data-transaksi-peminjaman'));
    }
}
