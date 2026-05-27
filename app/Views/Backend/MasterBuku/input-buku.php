<div class="row">
    <div class="col-sm-offset-3 col-lg-10 col-lg-offset-2 main">

        <div class="row">
            <ol class="breadcrumb">
                <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
                <li>Master Data Buku</li>
                <li class="active">Input Data Buku</li>
            </ol>
        </div><!--/.row-->

        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <h3>Input Buku</h3>
                        <hr/>
                        <form action="<?= base_url('admin/simpan-data-buku'); ?>" method="post"
                              enctype="multipart/form-data">
                            <div class="form-group col-md-6">
                                <label>Judul Buku</label>
                                <input type="text" class="form-control" name="judul_buku"
                                       placeholder="Masukkan Judul Buku"
                                       required="required">
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Pengarang</label>
                                <input type="text" class="form-control" name="pengarang"
                                       placeholder="Masukkan Nama Pengarang"
                                       required="required">
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Penerbit</label>
                                <input type="text" class="form-control" name="penerbit"
                                       placeholder="Masukkan Nama Penerbit"
                                       required="required">
                            </div>
                            <div style="clear:both;"></div>


                            <div class="form-group col-md-6">
                                <label>Tahun</label>
                                <input type="text" class="form-control" name="tahun"
                                       placeholder="Masukkan Tahun"
                                       required="required">
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Jumlah Eksemplar</label>
                                <input type="text" class="form-control" name="jumlah_eksemplar"
                                       placeholder="Masukkan Jumlah Eksemplar"
                                       required="required">
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Kategori Buku</label>
                                <select class="form-control" name="id_kategori" required="required">
                                    <option value="" disabled selected>-- Pilih Kategori --</option>
                                    <?php foreach ($data_kategori as $kat) : ?>
                                        <option value="<?= $kat['id_kategori'] ?>">
                                            <?= $kat['nama_kategori'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Keterangan</label>
                                <input type="text" class="form-control" name="keterangan"
                                       placeholder="Masukkan Keterangan">
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Rak</label>
                                <select class="form-control" name="id_rak" required="required">
                                    <option value="" disabled selected>-- Pilih Rak --</option>
                                    <?php foreach ($data_rak as $rak) : ?>
                                        <option value="<?= $rak['id_rak'] ?>">
                                            <?= $rak['nama_rak'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Cover Buku</label>
                                <input type="file" class="form-control" name="cover_buku" accept=".jpg,.jpeg,.png"
                                       onchange="previewCover(event)">
                                <small class="text-muted">Format file yang diizinkan : jpg, jpeg, png Maksimal ukuran
                                    5MB</small>
                                <br>
                                <img id="preview_cover" src="#" alt="Preview Cover"
                                     style="display:none; width:100%; height:400px; object-fit:cover; margin-top:8px; border-radius:4px; border:1px solid #ddd;">
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>E-Book</label>
                                <input type="file" class="form-control" name="e_book" accept=".pdf"
                                       onchange="previewEbook(event)">
                                <small class="text-muted">Format file yang diizinkan : pdf Maksimal ukuran 10 MB</small>
                                <br>
                                <iframe id="preview_ebook"
                                        style="display:none; width:100%; height:400px; margin-top:8px; border:1px solid #ddd; border-radius:4px;">
                                </iframe>
                            </div>
                            <div style="clear:both;"></div>

                            <script>
                                function previewCover(event) {
                                    const file = event.target.files[0];
                                    const preview = document.getElementById('preview_cover');
                                    if (file) {
                                        preview.src = URL.createObjectURL(file);
                                        preview.style.display = 'block';
                                    } else {
                                        preview.src = '#';
                                        preview.style.display = 'none';
                                    }
                                }

                                function previewEbook(event) {
                                    const file = event.target.files[0];
                                    const preview = document.getElementById('preview_ebook');
                                    if (file) {
                                        preview.src = URL.createObjectURL(file);
                                        preview.style.display = 'block';
                                    } else {
                                        preview.src = '';
                                        preview.style.display = 'none';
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