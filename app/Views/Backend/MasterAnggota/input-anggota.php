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
                        <h3>Input Anggota</h3>
                        <hr/>
                        <form action="<?= base_url('admin/simpan-anggota'); ?>" method="post">
                            <div class="form-group col-md-6">
                                <label>Nama Anggota</label>
                                <input type="text" class="form-control" name="nama_anggota" placeholder="Masukkan Nama Anggota"
                                       required="required">
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Jenis Kelamin</label>
                                <select class="form-control" name="jenis_kelamin" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>No Telpon</label>
                                <input type="number" class="form-control" name="no_tlp" placeholder="Masukkan No Telpon"
                                       required="required">
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Alamat</label>
                                <input type="text" class="form-control" name="alamat" placeholder="Masukkan Alamat"
                                       required="required">
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Email</label>
                                <input type="email" class="form-control" name="email" placeholder="Masukkan Email"
                                       required="required">
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Password</label>
                                <div style="position: relative;">
                                    <input type="password" class="form-control" id="password"
                                           name="password" placeholder="Masukkan Password Anggota" required>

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
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <button type="reset" class="btn btn-danger">Batal</button>
                            </div>
                            <div style="clear:both;"></div>

                        </form>
                    </div>
                </div>
            </div>
        </div><!--/.row-->
    </div>