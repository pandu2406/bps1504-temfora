    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="card shadow mb-4">
                <div class="card-body">

                    <?php echo form_open('SuratMasuk/form', 'id="myForm"'); ?>
                    <div id="generate_error" class="alert alert-danger" style="display: none;" role="alert">

                    </div>
                    <div class="form-group row">
                        <div class="form-group col-md-6">
                            <label for="tanggalTerima">Tanggal Terima</label>
                            <div class="input-group date">
                                <input id="tanggalTerima" type="date" class="form-control" name="tanggal_terima" max="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <small id="tanggal_error" class='text-danger'></small>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="tanggalSurat">Tanggal Surat</label>
                            <div class="input-group date">
                                <input id="tanggalSurat" type="date" class="form-control" name="tanggal_surat" required>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="nomorSuratMasuk">Nomor Surat Masuk</label>
                            <input type="text" class="form-control" id="nomorSuratMasuk" placeholder="Nomor surat masuk" name="nomor_surat_masuk" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="pengirim">Pengirim</label>
                            <input type="text" class="form-control" id="pengirim" placeholder="Pengirim" name="pengirim" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="form-group col-md-12">
                            <label for="perihal">Perihal</label>
                            <textarea class="form-control" id="perihal" name="perihal" placeholder="Perihal" rows="2" required></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="form-group col-md-6">
                            <label for="ditugaskanKe">Ditugaskan ke</label>
                            <input type="text" class="form-control" id="ditugaskanKe" placeholder="Ditugaskan ke" name="ditugaskan_ke" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="disposisi">Disposisi</label>
                            <input type="text" class="form-control" id="disposisi" placeholder="Disposisi" name="disposisi" required>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group">
                        <label for="nomorAgenda">Nomor Agenda/Registrasi</label>
                        <div class="input-group">
                            <input type=" text" class="form-control" id="nomorAgenda" placeholder="" name="nomor_agenda" placeholder="Nomor agenda/registrasi" required readonly>
                            <button type="button" class="btn btn-primary btn-clipboard mr-1 shadow btn-sm" id="generate">Generate</button>
                        </div>
                        <small id="generate_error" class='text-danger'></small>
                    </div>
                    <div class="form-group">
                        <button type="submit" id="submit" name="submit" class="btn btn-primary float-right">
                            Submit
                        </button>
                    </div>
                    <?php echo form_close(); ?>
                </div>
            </div>
            <script>
                function getCurrentDate() {
                    const today = new Date();
                    const year = today.getFullYear();
                    const month = String(today.getMonth() + 1).padStart(2, '0'); // Tambahkan '0' di depan jika bulan < 10
                    const day = String(today.getDate()).padStart(2, '0'); // Tambahkan '0' di depan jika tanggal < 10

                    return `${year}-${month}-${day}`;
                }

                var buttonGenerate = document.getElementById("generate");
                buttonGenerate.addEventListener("click", function() {
                    var generateAlert = document.getElementById("generate_error");
                    $("#tanggal_error").text("");
                    generateAlert.style.display = "none";

                    var tanggal = document.getElementById("tanggalTerima").value;

                    // nilai input tanggal
                    var tanggalPilihan = tanggal;

                    // Dapatkan tanggal saat ini
                    var tanggalSaatIni = getCurrentDate();

                    if (tanggal != "") {
                        if (tanggalPilihan > tanggalSaatIni) {
                            $("#tanggal_error").text("Anda tidak bisa memilih tanggal yang akan datang");
                            document.getElementById("tanggalTerima").focus();
                        } else {
                            $.ajax({
                                type: "GET",
                                url: "<?php echo base_url('SuratMasuk/generate_nomor'); ?>",
                                dataType: "json",
                                success: function(response) {
                                    var no_surat_generate = document.getElementById("nomorAgenda");
                                    no_surat_generate.value = response.no_generate;
                                },
                                error: function(xhr, status, error) {
                                    // Tanggapan jika terjadi kesalahan dalam permintaan
                                    console.error(error);
                                }
                            });
                        }

                    } else {
                        var generateAlert = document.getElementById("generate_error");
                        generateAlert.style.display = "block";
                        $("#generate_error").text("Pastikan semua isian tidak kosong");
                    }
                });

                document.addEventListener("DOMContentLoaded", function() {
                    const form = document.getElementById("myForm");

                    form.addEventListener("submit", function(event) {
                        const inputNomor = document.getElementById("nomorAgenda");

                        if (inputNomor.value === "") {
                            event.preventDefault(); // Mencegah pengiriman formulir
                            var generateAlert = document.getElementById("generate_error");
                            generateAlert.style.display = "block";
                            $("#generate_error").text("Pastikan Anda telah generate nomor agenda/registrasi");
                        }
                    });
                });
            </script>

            <?= $this->session->flashdata('notif_update') ?>