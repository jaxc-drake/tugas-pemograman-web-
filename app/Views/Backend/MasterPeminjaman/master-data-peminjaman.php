<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li>Transaksi</li>
            <li class="active">Data Peminjaman</li>
        </ol>
    </div><!-- /.row -->

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <h3>Transaksi Peminjaman Buku</h3>
                    <hr />
                    <table data-toggle="table" data-show-refresh="true" data-show-toggle="true"
                           data-show-columns="true" data-search="true" data-pagination="true"
                           data-sort-name="name" data-sort-order="desc">
                        <thead>
                        <tr>
                            <th data-sortable="true">No Peminjaman</th>
                            <th data-sortable="true">Nama Anggota</th>
                            <th data-sortable="true">Tanggal Peminjaman</th>
                            <th data-sortable="true">Total Buku Yang Dipinjam</th>
                            <th data-sortable="true">Status Transaksi</th>
                            <th data-sortable="true">Status Ambil Buku</th>
                            <th data-sortable="true">Opsi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($data_peminjaman as $data) : ?>
                            <tr>
                                <td data-sortable="true"><?= $data['no_peminjaman']; ?></td>
                                <td data-sortable="true"><?= $data['nama_anggota']; ?></td>
                                <td data-sortable="true"><?= $data['tgl_pinjam']; ?></td>
                                <td data-sortable="true"><?= $data['total_pinjam']; ?></td>
                                <td data-sortable="true">
                                    <?php if ($data['status_transaksi'] == 'Berjalan') : ?>
                                        <span class="badge bg-warning">Berjalan</span>
                                    <?php else : ?>
                                        <span class="badge bg-success">Selesai</span>
                                    <?php endif; ?>
                                </td>
                                <td data-sortable="true">
                                    <?php if ($data['status_ambil_buku'] == 'Belum Diambil') : ?>
                                        <span class="badge bg-danger">Belum Diambil</span>
                                    <?php else : ?>
                                        <span class="badge bg-success">Sudah Diambil</span>
                                    <?php endif; ?>
                                </td>
                                <td data-sortable="true">
                                    <a href="<?= base_url('admin/detail-peminjaman/' . sha1($data['no_peminjaman'])); ?>">
                                        <button type="button" class="btn btn-sm btn-primary">Lihat Detail</button>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div><!-- /.row -->
</div>