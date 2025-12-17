<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-lg-4 col-6">
                <!-- small box -->
                <div class="small-box shadow" style="background-color: #022d53; color: #fff;">
                    <div class="inner">
                        <h3> <?php echo count($surat_keluar) ?></h3>

                        <p>Total Surat Keluar</p>
                    </div>
                    <div class="icon">
                        <i class="far fa-paper-plane"></i>
                    </div>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-4 col-6">
                <!-- small box -->
                <div class="small-box shadow" style="background-color: #0459a6; color: #fff;">
                    <div class="inner">
                        <h3><?php echo count($surat_masuk) ?></h3>

                        <p>Total Surat Masuk</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-envelope-open-text"></i>
                    </div>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-4 col-6">
                <!-- small box -->
                <div class="small-box shadow" style="background-color: #0786f9; color: #fff;">
                    <div class="inner">
                        <h3><?php echo $surat_lainnya ?></h3>

                        <p>Total Surat Lainnya</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-mail-bulk"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.row -->

        <!-- Main row -->
        <div class="row">
            <!-- Left col -->
            <section class="col-12">
                <!-- Custom tabs (Charts with tabs)-->
                <div class="card shadow">
                    <div class=" row card-header">
                        <div class="col">
                            <h5 style="color: #023059;"><strong>Daftar Nomor Surat</strong></h5>
                        </div>
                        <div class="col-2">
                            <div class="card-tools">
                                <select id="select" name="select" class="form-control form-control-primary">
                                    <option value="keluar">Surat Keluar</option>
                                    <option value="masuk">Surat Masuk</option>
                                    <option value="spk">SPK</option>
                                    <option value="sk">SK</option>
                                    <option value="bast">BAST</option>
                                    <option value="sop">SOP</option>
                                </select>
                            </div>
                        </div>

                    </div><!-- /.card-header -->
                    <div class="card-body">
                        <div id="daftar-container">
                            <div class="tab-content p-0">
                                <div class="dt-responsive table-responsive">
                                    <table id="simpletable" class="table table-striped table-bordered table-hover">
                                    </table>
                                    <div id="info_kosong"></div>
                                </div>
                            </div>
                        </div>
                    </div><!-- /.card-body -->
                </div>
                <!-- /.card -->
            </section>
        </div>
        <div id="modal-dokum" class="modal modal-xl fade" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-full modal-xl mx-auto">
                <div class="modal-content">
                    <div class="modal-header" style="background-color:#023059;">
                        <h5 class="modal-title" id="modal-title" style="color:white;"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true"><i class="fa fa-times" style="color:white;"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div id="dokum-kosong">

                        </div>
                        <div class="row holds-the-iframe">
                            <iframe id="iframe-doc" src="" style="width:100%; height: 85vh" class="my-auto"></iframe>
                        </div>
                        <div id="iframe-kosong">

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.row (main row) -->

        <script>
            var table;
            $(document).ready(function() {
                load_surat_keluar();
                load_dokum();
                var selectElement = document.getElementById("select");
                selectElement.addEventListener("change", function() {
                    var selectedValue = selectElement.value;
                    if (selectedValue == 'masuk') {
                        load_surat_masuk();
                    } else if (selectedValue == 'spk') {
                        load_surat_spk();
                    } else if (selectedValue == 'sk') {
                        load_surat_sk();
                    } else if (selectedValue == 'bast') {
                        load_surat_bast();
                    } else if (selectedValue == 'sop') {
                        load_surat_sop();
                    } else {
                        load_surat_keluar();
                    }
                    load_dokum();
                });
            });

            function load_dokum() {
                $('.dokum-surat').click(function() {
                    file = $(this).attr('data-file');
                    nama = $(this).attr('data-nama');
                    if (file == '') {
                        document.getElementById('dokum-kosong').innerHTML = "<h5>Dokumentasi surat belum tersedia</5>";
                        $("#iframe-doc").attr("src", "");
                    } else {
                        $("#iframe-doc").attr("src", "<?= base_url() ?>assets/file_surat/" + file);
                        document.getElementById('dokum-kosong').innerHTML = "";
                    }

                    $("#modal-title").html(nama);
                    $("#modal-dokum").modal('show');
                });
            }

            function date_format_id(date) {
                const options = {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                };

                let tanggal = new Date(date);
                tanggal = tanggal.toLocaleString(['ban', 'id'], options);
                return tanggal;
            }

            function element_search() {
                table = $('#simpletable').DataTable({
                    "aaSorting": [],
                    "language": {
                        "lengthMenu": "Menampilkan _MENU_ data per halaman",
                        "zeroRecords": "Tidak ada data",
                        "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                        "infoEmpty": "Tidak ada data tersedia",
                        "infoFiltered": "(Disaring dari _MAX_ data total)",
                        "decimal": "",
                        "emptyTable": "Tidak ada data",
                        "loadingRecords": "Memuat...",
                        "processing": "Memproses...",
                        "search": "Pencarian:",
                        "paginate": {
                            "first": "Pertama",
                            "last": "Terakhir",
                            "next": "Selanjutnya",
                            "previous": "Sebelumnya"
                        },
                        "aria": {
                            "sortAscending": ": klik untuk mengurutkan A-Z",
                            "sortDescending": ": klik untuk mengurutkan Z-A"
                        }
                    }
                });
            }

            //menampilkan daftar surat masuk dalam bentuk table
            function load_surat_keluar() {
                if ($.fn.DataTable.isDataTable('#simpletable')) {
                    table.destroy();
                    $('#simpletable').empty();
                    $("#info_kosong").empty();
                }

                if (<?php echo count($surat_keluar) ?> == 0) {
                    $("#info_kosong").append(`
                        <div class="tab-content p-0" style="display: grid; place-items: center;">
                            <h6 class='text-muted font-italic'>Tidak ada data surat keluar yang ditemukan</h6>
                            <div class='row'>
                                <img src="<?= base_url() ?>/assets/img/not-found.svg" alt="" width="350">
                            </div>
                        </div>
                    `);
                } else {
                    $("#simpletable").append(`
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th> 
                                <th>No Surat</th>
                                <th>Perihal</th> 
                                <th>Penerima</th>
                                <th>Dokumentasi</th>
                            </tr> 
                        </thead>
                        <tbody>
                    <?php
                    for ($i = 0; $i < count($surat_keluar); $i++) {
                    ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td>${date_format_id('<?= date("Y-m-d", strtotime($surat_keluar[$i]->tanggal_surat)) ?>')}</td>
                                <td><?= $surat_keluar[$i]->no_surat_keluar_generate ?></td>
                                <td><?= $surat_keluar[$i]->perihal ?></td>
                                <td><?= $surat_keluar[$i]->alamat_penerima ?></td>
                                <td><div class="btn btn-sm btn-primary mr-2 dokum-surat text-center" style="cursor:pointer" data-nama="<?php echo $surat_keluar[$i]->no_surat_keluar_generate; ?>" data-file="<?= $surat_keluar[$i]->nama_file ?>"><i class="fa fa-eye mx-auto"></i></div></td>
                            </tr>
                    <?php  } ?>
                        </tbody>
                    `);
                }

                element_search();

            }

            function load_surat_masuk() {
                if ($.fn.DataTable.isDataTable('#simpletable')) {
                    table.destroy();
                    $('#simpletable').empty();
                    $("#info_kosong").empty();
                }
                if (<?php echo count($surat_masuk) ?> == 0) {
                    $("#info_kosong").append(`
                        <div class="tab-content p-0" style="display: grid; place-items: center;">
                            <h6 class='text-muted font-italic'>Tidak ada data surat masuk yang ditemukan</h6>
                            <div class='row'>
                                <img src="<?= base_url() ?>/assets/img/not-found.svg" alt="" width="350">
                            </div>
                        </div>
                    `);
                } else {
                    $("#simpletable").append(`
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal Terima</th> 
                                            <th>No Agenda/Registrasi</th>
                                            <th>Perihal</th> 
                                            <th>Pengirim</th>
                                            <th>Dokumentasi</th>
                                        </tr> 
                                    </thead
                                <tbody>
                    <?php
                    for ($i = 0; $i < count($surat_masuk); $i++) {
                    ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td>${date_format_id('<?= date("Y-m-d", strtotime($surat_masuk[$i]->tanggal_terima)) ?>')}</td>
                                    <td><?= $surat_masuk[$i]->nomor_agenda_generate ?></td>
                                    <td><?= $surat_masuk[$i]->perihal ?></td>
                                    <td><?= $surat_masuk[$i]->pengirim ?></td>
                                    <td><div class="btn btn-sm btn-primary mr-2 dokum-surat text-center" style="cursor:pointer" data-nama="<?php echo $surat_masuk[$i]->nomor_agenda_generate; ?>" data-file="<?= $surat_masuk[$i]->nama_file ?>"><i class="fa fa-eye mx-auto"></i></div></td>
                                </tr>
                    <?php  } ?>
                                    </tbody>
                    `);
                }
                element_search();
            }

            function load_surat_spk() {
                if ($.fn.DataTable.isDataTable('#simpletable')) {
                    table.destroy();
                    $('#simpletable').empty();
                    $("#info_kosong").empty();
                }
                if (<?php echo count($surat_spk) ?> == 0) {
                    $("#info_kosong").append(`
                        <div class="tab-content p-0" style="display: grid; place-items: center;">
                            <h6 class='text-muted font-italic'>Tidak ada data SPK yang ditemukan</h6>
                            <div class='row'>
                                <img src="<?= base_url() ?>/assets/img/not-found.svg" alt="" width="350">
                            </div>
                        </div>
                    `);
                } else {
                    $("#simpletable").append(`
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th> 
                                            <th>No Surat</th>
                                            <th>Perihal</th> 
                                            <th>Dokumentasi</th>
                                        </tr> 
                                    </thead
                                <tbody>
                    <?php
                    for ($i = 0; $i < count($surat_spk); $i++) {
                    ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td>${date_format_id('<?= date("Y-m-d", strtotime($surat_spk[$i]->tanggal)) ?>')}</td>
                                    <td><?= $surat_spk[$i]->no_surat_SPK_generate ?></td>
                                    <td><?= $surat_spk[$i]->perihal ?></td>
                                    <td><div class="btn btn-sm btn-primary mr-2 dokum-surat text-center" style="cursor:pointer" data-nama="<?php echo $surat_spk[$i]->no_surat_SPK_generate; ?>" data-file="<?= $surat_spk[$i]->nama_file ?>"><i class="fa fa-eye mx-auto"></i></div></td>
                                </tr>
                    <?php  } ?>
                                    </tbody>
                    `);
                }
                element_search();
            }

            function load_surat_sk() {
                if ($.fn.DataTable.isDataTable('#simpletable')) {
                    table.destroy();
                    $('#simpletable').empty();
                    $("#info_kosong").empty();
                }
                if (<?php echo count($surat_sk) ?> == 0) {
                    $("#info_kosong").append(`
                        <div class="tab-content p-0" style="display: grid; place-items: center;">
                            <h6 class='text-muted font-italic'>Tidak ada data SK yang ditemukan</h6>
                            <div class='row'>
                                <img src="<?= base_url() ?>/assets/img/not-found.svg" alt="" width="350">
                            </div>
                        </div>
                    `);
                } else {
                    $("#simpletable").append(`
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th> 
                                            <th>No Surat</th>
                                            <th>Perihal</th>
                                            <th>Dokumentasi</th> 
                                        </tr> 
                                    </thead
                                <tbody>
                    <?php
                    for ($i = 0; $i < count($surat_sk); $i++) {
                    ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td>${date_format_id('<?= date("Y-m-d", strtotime($surat_sk[$i]->tanggal)) ?>')}</td>
                                    <td><?= $surat_sk[$i]->no_surat_SK_generate ?></td>
                                    <td><?= $surat_sk[$i]->perihal ?></td>
                                    <td><div class="btn btn-sm btn-primary mr-2 dokum-surat text-center" style="cursor:pointer" data-nama="<?php echo $surat_sk[$i]->no_surat_SK_generate; ?>" data-file="<?= $surat_sk[$i]->nama_file ?>"><i class="fa fa-eye mx-auto"></i></div></td>
                                </tr>
                    <?php  } ?>
                                    </tbody>
                    `);
                }
                element_search();
            }

            function load_surat_bast() {
                if ($.fn.DataTable.isDataTable('#simpletable')) {
                    table.destroy();
                    $('#simpletable').empty();
                    $("#info_kosong").empty();
                }
                if (<?php echo count($surat_bast) ?> == 0) {
                    $("#info_kosong").append(`
                        <div class="tab-content p-0" style="display: grid; place-items: center;">
                            <h6 class='text-muted font-italic'>Tidak ada data BAST yang ditemukan</h6>
                            <div class='row'>
                                <img src="<?= base_url() ?>/assets/img/not-found.svg" alt="" width="350">
                            </div>
                        </div>
                    `);
                } else {
                    $("#simpletable").append(`
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th> 
                                            <th>No Surat</th>
                                            <th>Perihal</th>
                                            <th>Dokumentasi</th> 
                                        </tr> 
                                    </thead
                                <tbody>
                    <?php
                    for ($i = 0; $i < count($surat_bast); $i++) {
                    ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td>${date_format_id('<?= date("Y-m-d", strtotime($surat_bast[$i]->tanggal)) ?>')}</td>
                                    <td><?= $surat_bast[$i]->no_surat_BAST_generate ?></td>
                                    <td><?= $surat_bast[$i]->perihal ?></td>
                                    <td><div class="btn btn-sm btn-primary mr-2 dokum-surat text-center" style="cursor:pointer" data-nama="<?php echo $surat_bast[$i]->no_surat_BAST_generate; ?>" data-file="<?= $surat_bast[$i]->nama_file ?>"><i class="fa fa-eye mx-auto"></i></div></td>
                                </tr>
                    <?php  } ?>
                                    </tbody>
                    `);
                }
                element_search();
            }

            function load_surat_sop() {
                if ($.fn.DataTable.isDataTable('#simpletable')) {
                    table.destroy();
                    $('#simpletable').empty();
                    $("#info_kosong").empty();
                }
                if (<?php echo count($surat_sop) ?> == 0) {
                    $("#info_kosong").append(`
                        <div class="tab-content p-0" style="display: grid; place-items: center;">
                            <h6 class='text-muted font-italic'>Tidak ada data SOP yang ditemukan</h6>
                            <div class='row'>
                                <img src="<?= base_url() ?>/assets/img/not-found.svg" alt="" width="350">
                            </div>
                        </div>
                    `);
                } else {
                    $("#simpletable").append(`
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th> 
                                            <th>No Surat</th>
                                            <th>Perihal</th> 
                                            <th>Dokumentasi</th>
                                        </tr> 
                                    </thead
                                <tbody>
                    <?php
                    for ($i = 0; $i < count($surat_sop); $i++) {
                    ?> 
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td>${date_format_id('<?= date("Y-m-d", strtotime($surat_sop[$i]->tanggal)) ?>')}</td>
                                    <td><?= $surat_sop[$i]->no_surat_SOP_generate ?></td>
                                    <td><?= $surat_sop[$i]->perihal ?></td>
                                    <td><div class="btn btn-sm btn-primary mr-2 dokum-surat text-center" style="cursor:pointer" data-nama="<?php echo $surat_sop[$i]->no_surat_SOP_generate; ?>" data-file="<?= $surat_sop[$i]->nama_file ?>"><i class="fa fa-eye mx-auto"></i></div></td>
                                </tr>
                    <?php  } ?>
                                    </tbody>
                    `);
                }
                element_search();
            }
        </script>
        <?= $this->session->flashdata('notif_update') ?>