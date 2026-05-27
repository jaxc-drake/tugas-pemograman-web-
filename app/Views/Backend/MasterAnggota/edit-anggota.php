<div class="row">
    <div class="col-sm-offset-3 col-lg-10 col-lg-offset-2 main">

        <div class="row">
            <ol class="breadcrumb">
                <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
                <li>Master Data Anggota</li>
                <li class="active">Input Data Anggota</li>
            </ol>
        </div><!--/.row-->

        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <h3>Edit Anggota</h3>

                        <form action="<?= base_url('admin/update-anggota'); ?>" method="post">

                            <div class="form-group col-md-6">
                                <label>Nama Anggota</label>
                                <input type="text" class="form-control"
                                       name="nama_anggota"
                                       value="<?= esc($data_anggota['nama_anggota']); ?>"
                                       onkeypress="return goodchars(event,'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890-_ ',this)"
                                       placeholder="Masukkan nama anggota"
                                       required>
                            </div>

                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Jenis Kelamin</label>
                                <select class="form-control" name="jenis_kelamin" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="2" <?= ($data_anggota['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>
                                        Laki-Laki
                                    </option>
                                    <option value="3" <?= ($data_anggota['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>
                                        Perempuan
                                    </option>
                                </select>
                            </div>

                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>No telpon</label>
                                <input type="number" class="form-control" name="no_tlp"
                                       placeholder="Masukkan no telp"
                                       value="<?= $data_anggota['no_tlp']; ?>"
                                       required>
                            </div>

                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Alamat</label>
                                <input type="text" class="form-control" name="alamat"
                                       placeholder="Masukkan Alamat"
                                       value="<?= $data_anggota['alamat']; ?>"
                                       required>
                            </div>

                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Email</label>
                                <input type="email" class="form-control" name="email"
                                       placeholder="Masukkan Email"
                                       value="<?= $data_anggota['email']; ?>"
                                       required>
                            </div>

                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Password</label>
                                <div style="position: relative;">
                                    <input type="password" class="form-control" id="password"
                                           name="password" placeholder="Masukkan Password Anggota" required value="<?= $data_anggota['password_anggota']; ?>">

                                    <span onclick="togglePassword()"
                                          style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer;">
                                    👁
                                    </span>
                                </div>
                            </div>

                            <div style="clear:both;"></div>

                            <script>
                                function togglePassword() {
                                    var input = document.getElementById("password");
                                    if (input.type === "password") {
                                        input.type = "text";
                                    } else {
                                        input.type = "password";
                                    }
                                }
                            </script>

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