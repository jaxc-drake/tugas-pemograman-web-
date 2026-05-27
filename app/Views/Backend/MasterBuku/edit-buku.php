<div class="row">
    <div class="col-sm-offset-3 col-lg-10 col-lg-offset-2 main">

        <div class="row">
            <ol class="breadcrumb">
                <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
                <li>Master Data Buku</li>
                <li class="active">Edit Data Buku</li>
            </ol>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <h3>Edit Buku</h3>

                        <form action="<?= base_url('admin/update-data-buku'); ?>" method="post"
                              enctype="multipart/form-data">

                            <div class="form-group col-md-6">
                                <label>Judul Buku</label>
                                <input type="text" class="form-control" name="judul_buku"
                                       value="<?= esc($data_buku['judul_buku']); ?>"
                                       placeholder="Masukkan Judul Buku" required>
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Pengarang</label>
                                <input type="text" class="form-control" name="pengarang"
                                       value="<?= esc($data_buku['pengarang']); ?>"
                                       placeholder="Masukkan Nama Pengarang" required>
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Penerbit</label>
                                <input type="text" class="form-control" name="penerbit"
                                       value="<?= esc($data_buku['penerbit']); ?>"
                                       placeholder="Masukkan Nama Penerbit" required>
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Tahun</label>
                                <input type="text" class="form-control" name="tahun"
                                       value="<?= esc($data_buku['tahun']); ?>"
                                       placeholder="Masukkan Tahun" required>
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Jumlah Eksemplar</label>
                                <input type="text" class="form-control" name="jumlah_eksemplar"
                                       value="<?= esc($data_buku['jumlah_eksemplar']); ?>"
                                       placeholder="Masukkan Jumlah Eksemplar" required>
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Kategori Buku</label>
                                <select class="form-control" name="id_kategori" required>
                                    <option value="" disabled>-- Pilih Kategori --</option>
                                    <?php foreach ($data_kategori as $kat) : ?>
                                        <option value="<?= $kat['id_kategori'] ?>"
                                                <?= $kat['id_kategori'] == $data_buku['id_kategori'] ? 'selected' : '' ?>>
                                            <?= $kat['nama_kategori'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Keterangan</label>
                                <input type="text" class="form-control" name="keterangan"
                                       value="<?= esc($data_buku['keterangan']); ?>"
                                       placeholder="Masukkan Keterangan">
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <label>Rak</label>
                                <select class="form-control" name="id_rak" required>
                                    <option value="" disabled>-- Pilih Rak --</option>
                                    <?php foreach ($data_rak as $rak) : ?>
                                        <option value="<?= $rak['id_rak'] ?>"
                                                <?= $rak['id_rak'] == $data_buku['id_rak'] ? 'selected' : '' ?>>
                                            <?= $rak['nama_rak'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div style="clear:both;"></div>

                            <div class="form-group col-md-6">
                                <br>
                                <img id="preview_cover"
                                     src="<?= base_url('Assets/CoverBuku/' . $data_buku['cover_buku']); ?>"
                                     style="width:100%; height:400px; object-fit:cover; margin-bottom:8px; border-radius:4px; border:1px solid #ddd;">
                                <label>Cover Buku</label>
                                <input type="file" class="form-control" name="cover_buku"
                                       accept=".jpg,.jpeg,.png" onchange="previewCover(event)">
                                <small class="text-muted">Format file yang diizinkan : jpg, jpeg, png Maksimal ukuran 5MB</small>
                            </div>
                            <div style="clear:both;"></div>

                            <script>
                                function previewCover(event) {
                                    const file = event.target.files[0];
                                    const preview = document.getElementById('preview_cover');
                                    if (file) {
                                        preview.src = URL.createObjectURL(file);
                                    }
                                }
                            </script>

                            <div class="form-group col-md-6">
                                <iframe id="preview_ebook"
                                        src="<?= base_url('Assets/E-Book/' . $data_buku['e_book']); ?>"
                                        style="width:100%; height:400px; margin-top:8px; border:1px solid #ddd; border-radius:4px;">
                                </iframe>
                                <label>E-Book</label>
                                <br>
                                <small class="text-muted">File saat ini : <?= $data_buku['e_book']; ?></small>
                                <input type="file" class="form-control" name="e_book" accept=".pdf"
                                       onchange="previewEbook(event)">
                                <small class="text-muted">Format file yang diizinkan : pdf Maksimal ukuran 10MB.
                                    Kosongkan jika tidak ingin mengubah.</small>
                                <br>

                            </div>
                            <div style="clear:both;"></div>

                            <script>
                                function previewEbook(event) {
                                    const file = event.target.files[0];
                                    const preview = document.getElementById('preview_ebook');
                                    if (file) {
                                        preview.src = URL.createObjectURL(file);
                                    }
                                }
                            </script>

                            <div class="form-group col-md-6">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="<?= base_url('admin/master-data-buku'); ?>">
                                    <button type="button" class="btn btn-danger">Batal</button>
                                </a>
                            </div>
                            <div style="clear:both;"></div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewCover(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview_cover');
        if (file) {
            preview.src = URL.createObjectURL(file);
        }
    }
</script>