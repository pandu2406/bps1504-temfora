    <!-- Main content -->
    <div class="flash-data" data-flashdata="<?= $this->session->flashdata('notif_update') ?>">
        <?php if ($this->session->flashdata('notif_update')) : ?>
            <?php echo $this->session->flashdata('notif_update'); ?>
        <?php endif; ?>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card shadow mb-4">
                <div class="card-body">

                    <?php echo form_open_multipart('Dokumentasi/form'); ?>
                    <div class="form-group row">
                        <div class="form-group col-md-6">
                            <label for="jenis_surat">Jenis Surat</label>
                            <select id="jenis_surat" class="form-control" placeholder="Pilih jenis surat..." name="jenis_surat" required>
                                <option value="" disabled selected>Pilih jenis surat ...</option>
                                <option value="keluar">Surat Keluar</option>
                                <option value="masuk">Surat Masuk</option>
                                <option value="SPK">SPK</option>
                                <option value="SK">SK</option>
                                <option value="BAST">BAST</option>
                                <option value="SOP">SOP</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="form-group col-md-6">
                            <label for="nomor_surat">Nomor Surat</label>
                            <input type="text" class="form-control" id="nomor_surat" placeholder="Nomor surat" name="nomor_surat" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="form-group col-md-6">
                            <div id="input_tahun"></div>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group">
                        <label for="nama_file">Unggah File</label>
                        <input type="file" name="nama_file" class="form-control" id="nama_file" required>
                        <small id="helpBlock" class="form-text text-muted">
                            Tipe file PDF dan ukuran maksimum 2 MB
                        </small>
                    </div>
                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-primary float-right">
                            Submit
                        </button>
                    </div>
                    <?php echo form_close(); ?>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    var selectElement = document.getElementById("jenis_surat");
                    selectElement.addEventListener("change", function() {
                        $("#input_tahun").empty();
                        var selectedValue = selectElement.value;
                        if (selectedValue == 'masuk') {
                            $("#input_tahun").append(`
                            <label for="tahun">Tahun Surat Masuk</label>
                            <input type="text" class="form-control" id="tahun" placeholder="Tahun surat masuk" name="tahun" required>
                    `);
                        }
                    });
                });
            </script>

            <?php
            if (isset($_SESSION['notif_update'])) {
                unset($_SESSION['notif_update']);
            }
            ?>