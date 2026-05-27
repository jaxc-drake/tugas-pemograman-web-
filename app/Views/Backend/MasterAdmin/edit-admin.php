<div class="row">
    <div class="col-sm-offset-3 col-lg-10 col-lg-offset-2 main">

        <div class="row">
            <ol class="breadcrumb">
                <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
                <li>Master Data Admin</li>
                <li class="active">Input Data Admin</li>
            </ol>
        </div><!--/.row-->

        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <h3>Edit Admin</h3>

                        <form action="<?= base_url('admin/update-admin'); ?>" method="post">

                            <div class="form-group col-md-6">
                                <label>Nama Admin</label>
                                <input type="text" class="form-control" name="nama"
                                       placeholder="Masukkan Nama Admin"
                                       value="<?= $data_admin['nama_admin']; ?>"
                                       required>
                            </div>

                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Username Admin</label>
                                <input type="text" class="form-control"
                                       name="username"
                                       value="<?= $data_admin['username_admin']; ?>"
                                       readonly
                                       onkeypress="return goodchars(event,'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890-_ ',this)"
                                       placeholder="Masukkan Username Pengguna"
                                       required>
                            </div>

                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Akses Level</label>
                                <select class="form-control" name="level" required>
                                    <option value="">-- Pilih Level --</option>
                                    <option value="2" <?= ($data_admin['akses_level'] == '2') ? 'selected' : ''; ?>>
                                        Superadmin
                                    </option>
                                    <option value="3" <?= ($data_admin['akses_level'] == '3') ? 'selected' : ''; ?>>
                                        Admin
                                    </option>
                                </select>
                            </div>

                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="<?= base_url('admin/master-admin'); ?>">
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