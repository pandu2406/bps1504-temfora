    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="card shadow mb-4">
                <div class="card-body">

                    <?php echo form_open('SuratKeluar/form', 'id="myForm"'); ?>
                    <div id="generate_error" class="alert alert-danger" style="display: none;" role="alert">

                    </div>
                    <div class="form-group row">
                        <div class="form-group col-md-6">
                            <label for="tanggal">Tanggal Surat</label>
                            <div class="input-group date">
                                <input id="tanggal" type="date" class="form-control" name="tanggal" min="" max="<?php echo date('Y-m-d'); ?>" onchange="update()" required>
                            </div>
                            <small id="tanggal_error" class='text-danger'></small>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="derajatSurat">Derajat Surat</label>
                            <select id="derajatSurat" class="form-control" placeholder="Pilih derajat surat..." name="derajat_surat" onchange="update()" required>
                                <option value="" disabled selected>Pilih derajat surat ...</option>
                                <option value="B">B</option>
                                <option value="T">T</option>
                                <option value="R">R</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="form-group col-md-6">
                            <label for="klasifikasiSurat">Klasifikasi</label>
                            <select id="klasifikasiSurat" class="form-control" placeholder="Pilih klasifikasi surat..." name="klasifikasi" onchange="getSub()" required>
                                <option value="" disabled selected>Pilih klasifikasi surat ...</option>
                                <?php
                                for ($i = 0; $i < count($klasifikasi); $i++) {
                                ?>
                                    <option value="<?php echo $klasifikasi[$i]->kode_klasifikasi ?>"><?php echo $klasifikasi[$i]->kode_klasifikasi . ' - ' . $klasifikasi[$i]->klasifikasi ?></option>
                                <?php  } ?>
                            </select>
                            <small id="klasifikasiHelpBlock" class="form-text text-muted">
                                Lihat daftar klasifikasi selengkapnya <a href="klasifikasiSurat" class="text-primary" style="text-decoration-line: underline;" target="_blank">disini</a>
                            </small>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="subklasifikasiSurat">Subklasifikasi</label>
                            <select id="subklasifikasiSurat" class="form-control" placeholder="Pilih subklasifikasi surat..." name="sub_klasifikasi" required>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="form-group col-md-6">
                            <label for="alamatPenerima">Alamat Penerima</label>
                            <textarea class="form-control" id="alamatPenerima" name="alamat_penerima" placeholder="Alamat penerima" rows="1" required></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="form-group col-md-12">
                            <label for="perihal">Perihal</label>
                            <textarea class="form-control" id="perihal" name="perihal" placeholder="Perihal" rows="2" required></textarea>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group">
                        <label for="inputNomorSurat">Nomor Surat</label>
                        <div class="input-group">
                            <button type="button" class="btn btn-primary btn-clipboard mr-1 shadow btn-sm" id="generate">Generate</button>
                            <input type=" text" class="form-control" id="inputNomorSurat" placeholder="" name="nomor_surat_keluar" placeholder="Nomor surat" required readonly>
                            <input type="hidden" id="no_urut" name="no_urut" value="">
                            <input type="hidden" id="sub_no_urut" name="sub_no_urut" value="">
                            <button type="button" class="copyClipboard btn btn-info btn-clipboard ml-1 shadow btn-sm" id="copyClipboard" data-clipboard-action="copy" data-clipboard-target="#inputNomorSurat">Copy</button>
                        </div>
                        <small id="HelpBlock" class="form-text text-muted">
                            Salin nomor surat keluar dan input dalam draft surat keluar yang sudah disiapkan
                        </small>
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
                $(document).ready(function() {

                    new ClipboardJS('.copyClipboard');

                });

                function getCurrentDate() {
                    const today = new Date();
                    const year = today.getFullYear();
                    const month = String(today.getMonth() + 1).padStart(2, '0'); // Tambahkan '0' di depan jika bulan < 10
                    const day = String(today.getDate()).padStart(2, '0'); // Tambahkan '0' di depan jika tanggal < 10

                    return `${year}-${month}-${day}`;
                }

                function update() {
                    document.getElementById("inputNomorSurat").value = '';
                }

                var minDate;

                function setMinDate() {
                    // Mendapatkan tanggal hari ini
                    var today = new Date();

                    // Menghitung tanggal 10 hari yang lalu
                    var tenDaysAgo = new Date();
                    tenDaysAgo.setDate(today.getDate() - 365);

                    var tanggalInput = document.getElementById("tanggal");
                    var formattedDate = tenDaysAgo.toISOString().split('T')[0];
                    tanggalInput.min = formattedDate;
                    minDate = formattedDate;
                }

                // Memanggil fungsi setMinDate
                setMinDate();

                var buttonGenerate = document.getElementById("generate");
                buttonGenerate.addEventListener("click", generate);

                function generate() {
                    var generateAlert = document.getElementById("generate_error");
                    $("#tanggal_error").text("");
                    generateAlert.style.display = "none";

                    var tanggal = document.getElementById("tanggal").value;
                    var derajat = document.getElementById("derajatSurat").value;
                    var kode_klasif = document.getElementById("klasifikasiSurat").value;
                    var element_subklasif = document.getElementById("subklasifikasiSurat");
                    var no_surat_generate = document.getElementById("inputNomorSurat");

                    // Nilai input tanggal
                    var tanggalPilihan = tanggal;

                    // Dapatkan tanggal saat ini
                    var tanggalSaatIni = getCurrentDate();

                    if ((tanggal == "") || (derajat == "") || (kode_subklasif == "")) {
                        generateAlert.style.display = "block";
                        $("#generate_error").text("Pastikan semua isian tidak kosong");
                    } else if (tanggalPilihan > tanggalSaatIni) {
                        $("#tanggal_error").text("Anda tidak bisa memilih tanggal yang akan datang");
                        document.getElementById("tanggal").focus();
                    } else if (tanggalPilihan < minDate) {
                        $("#tanggal_error").text("Anda tidak bisa memilih tanggal lebih dari 10 hari yang lalu");
                        document.getElementById("tanggal").focus();
                    } else {
                        var selectedOption = element_subklasif.options[element_subklasif.selectedIndex];
                        var kode_subklasif = selectedOption.getAttribute("kode-subklasif");
                        var dataToCtrl = {
                            tgl: tanggal,
                            drjt: derajat,
                            kd_klasif: kode_klasif,
                            kd_subklasif: kode_subklasif
                        };
                        $.ajax({
                            type: "POST",
                            url: "<?php echo site_url('SuratKeluar/generate_nomor'); ?>", // URL endpoint
                            data: dataToCtrl,
                            dataType: 'json',
                            success: function(response) {
                                // Tindakan setelah permintaan berhasil
                                var no_surat = document.getElementById("no_urut");
                                var sub_no_surat = document.getElementById("sub_no_urut");
                                no_surat_generate.value = response.response.no_generate;
                                no_surat.value = response.response.no_urut;
                                sub_no_surat.value = response.response.sub_no_urut;
                            },
                            error: function(xhr, status, error) {
                                // Tindakan jika terjadi kesalahan
                                console.error(error);
                            }
                        });
                    }
                }

                function getSub() {
                    var kode_klasifikasi = document.getElementById('klasifikasiSurat').value;
                    var subklasifikasi = document.getElementById('subklasifikasiSurat');

                    var dataToCtrl = {
                        kode: kode_klasifikasi
                    };
                    $.ajax({
                        type: "POST",
                        url: "<?php echo site_url('SuratKeluar/find_sub'); ?>", // URL endpoint
                        data: dataToCtrl,
                        dataType: 'json',
                        success: function(response) {

                            var data_sub_klasif = response.response[0];
                            subklasifikasi.innerHTML = '';
                            for (var i = 0; i < data_sub_klasif.length; i++) {

                                var option = document.createElement('option');
                                option.value = data_sub_klasif[i].id_sub_klasifikasi;
                                option.text = data_sub_klasif[i].kode_sub + ' - ' + data_sub_klasif[i].sub_klasifikasi;
                                option.setAttribute("kode-subklasif", data_sub_klasif[i].kode_sub);

                                // Menambahkan opsi ke dalam elemen <select>
                                subklasifikasi.appendChild(option);
                            }

                        },
                        error: function(xhr, status, error) {
                            // Tindakan jika terjadi kesalahan
                            console.error(error);
                        }
                    });
                    update();
                }

                document.addEventListener("DOMContentLoaded", function() {
                    const form = document.getElementById("myForm");

                    form.addEventListener("submit", function(event) {
                        const inputNomor = document.getElementById("inputNomorSurat");

                        if (inputNomor.value === "") {
                            event.preventDefault(); // Mencegah pengiriman formulir
                            var generateAlert = document.getElementById("generate_error");
                            generateAlert.style.display = "block";
                            $("#generate_error").text("Pastikan Anda telah generate nomor surat");
                        }
                    });
                });
            </script>

            <?= $this->session->flashdata('notif_update') ?>