<div class="row">
    <div class="col-sm-offset-3 col-lg-10 col-lg-offset-2 main">

        <div class="row">
            <ol class="breadcrumb">
                <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
                <li>Master Data Rak Buku</li>
                <li class="active">Input Data Rak Buku</li>
            </ol>
        </div><!--/.row-->

        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <h3>Edit Rak Buku</h3>

                        <form action="<?= base_url('admin/update-rak'); ?>" method="post">

                            <div class="form-group col-md-6">
                                <label>Nama Rak</label>
                                <input type="text" class="form-control"
                                       name="nama_rak"
                                       value="<?= esc($data_rak['nama_rak']); ?>"
                                       onkeypress="return goodchars(event,'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890-_ ',this)"
                                       placeholder="Masukkan nama anggota"
                                       required>
                            </div>

                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="<?= base_url('admin/master-anggota'); ?>">
                                    <button type="button" class="btn btn-danger">Batal</button>
                                </a>
                            </div>

                            <div style="clear:both;"></div>

                        </form>
                    </div>
                </div>
            </div>
        </div><!--/.row-->
    </div>