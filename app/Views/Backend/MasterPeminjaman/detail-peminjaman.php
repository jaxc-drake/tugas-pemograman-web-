<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li>Transaksi</li>
            <li><a href="<?= base_url('admin/data-transaksi-peminjaman'); ?>">Data Peminjaman</a></li>
            <li class="active">Detail Peminjaman</li>
        </ol>
    </div><!-- /.row -->

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <h3>Detail Peminjaman Buku</h3>
                    <hr />

                    <!-- Info Peminjaman -->
                    <div class="form-group col-md-6">
                        <label>No Peminjaman</label>
                        <p><?= $data_peminjaman['no_peminjaman']; ?></p>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nama Anggota</label>
                        <p><?= $data_peminjaman['nama_anggota']; ?></p>
                    </div>
                    <div style="clear:both;"></div>

                    <div class="form-group col-md-6">
                        <label>Tanggal Pinjam</label>
                        <p><?= $data_peminjaman['tgl_pinjam']; ?></p>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Total Buku Dipinjam</label>
                        <p><?= $data_peminjaman['total_pinjam']; ?></p>
                    </div>
                    <div style="clear:both;"></div>

                    <div class="form-group col-md-6">
                        <label>Status Transaksi</label>
                        <p>
                            <?php if ($data_peminjaman['status_transaksi'] == 'Berjalan') : ?>
                                <span class="badge bg-warning">Berjalan</span>
                            <?php else : ?>
                                <span class="badge bg-success">Selesai</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Status Ambil Buku</label>
                        <p>
                            <?php if ($data_peminjaman['status_ambil_buku'] == 'Belum Diambil') : ?>
                                <span class="badge bg-danger">Belum Diambil</span>
                            <?php else : ?>
                                <span class="badge bg-success">Sudah Diambil</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div style="clear:both;"></div>

                    <div class="form-group col-md-6">
                        <label>QR Code</label>
                        <br>
                        <img src="<?= base_url('Assets/qr_code/' . $data_peminjaman['qr_code']); ?>"
                             style="width:150px; height:150px; object-fit:cover;">
                    </div>
                    <div style="clear:both;"></div>

                    <hr />
                    <h4>Daftar Buku Dipinjam</h4>
                    <table data-toggle="table" data-show-refresh="true" data-show-toggle="true"
                           data-show-columns="true" data-search="true" data-pagination="true">
                        <thead>
                        <tr>
                            <th data-sortable="true">#</th>
                            <th data-sortable="true">Judul Buku</th>
                            <th data-sortable="true">Pengarang</th>
                            <th data-sortable="true">Penerbit</th>
                            <th data-sortable="true">Status Pinjam</th>
                            <th data-sortable="true">Sisa Perpanjangan</th>
                            <th data-sortable="true">Tanggal Kembali</th>
                            <th data-sortable="true">Opsi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $no = 0; foreach ($data_detail as $detail) : ?>
                            <tr>
                                <td><?= $no = $no + 1; ?></td>
                                <td><?= $detail['judul_buku']; ?></td>
                                <td><?= $detail['pengarang']; ?></td>
                                <td><?= $detail['penerbit']; ?></td>
                                <td>
                                    <?php if ($detail['status_pinjam'] == 'Sedang Dipinjam') : ?>
                                        <span class="badge bg-warning">Sedang Dipinjam</span>
                                    <?php else : ?>
                                        <span class="badge bg-success">Sudah Dikembalikan</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $detail['perpanjangan']; ?></td>
                                <td><?= $detail['tgl_kembali']; ?></td>
                                <td>
                                    <?php if ($detail['status_pinjam'] == 'Sedang Dipinjam') : ?>
                                        <a href="#" onclick="doKembali('<?= sha1($detail['id_buku']); ?>', '<?= sha1($data_peminjaman['no_peminjaman']); ?>')">
                                            <button type="button" class="btn btn-sm btn-success">Kembalikan</button>
                                        </a>
                                    <?php else : ?>
                                        <button type="button" class="btn btn-sm btn-default" disabled>Sudah Dikembalikan</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>

                    <br>
                    <a href="<?= base_url('admin/data-transaksi-peminjaman'); ?>">
                        <button type="button" class="btn btn-danger">Kembali</button>
                    </a>

                </div>
            </div>
        </div>
    </div><!-- /.row -->
</div>

<script type="text/javascript">
    function doKembali(idBuku, noPeminjaman) {
        swal({
            title: "Kembalikan Buku?",
            text: "Buku ini akan ditandai sebagai sudah dikembalikan!",
            icon: "warning",
            buttons: {
                cancel: "Batal",
                confirm: {
                    text: "Ya, Kembalikan!",
                    value: true,
                    className: "btn-success"
                }
            },
            dangerMode: false,
        }).then(ok => {
            if (ok) {
                window.location.href = '<?= base_url(); ?>/admin/kembalikan-buku/' + idBuku + '/' + noPeminjaman;
            } else {
                $(this).removeAttr('disabled');
            }
        });
    }

    // Tampilkan flashdata success jika ada
    <?php if (session()->getFlashdata('success')) : ?>
    swal({
        title: "Berhasil!",
        text: "<?= session()->getFlashdata('success'); ?>",
        icon: "success",
        button: "OK",
    });
    <?php endif; ?>

    // Tampilkan flashdata error jika ada
    <?php if (session()->getFlashdata('error')) : ?>
    swal({
        title: "Gagal!",
        text: "<?= session()->getFlashdata('error'); ?>",
        icon: "error",
        button: "OK",
    });
    <?php endif; ?>
</script>