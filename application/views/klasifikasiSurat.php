    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
<div class="card shadow mb-4">
    <div class="card-body">
    <div class="row">
    <div class="col-sm-12">
        <!-- Zero config.table start -->
        <!-- Data Klasifikasi Surat-->
            <div class="card-header" style="border-bottom: none;">
                <h5>  </h5>
            </div>
            <div class="card-block">
                <div class="dt-responsive table-responsive">
                    <table id="tabel_klasifikasisurat" class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Klasifikasi</th>
                                <th>Klasifikasi</th>
                                <th>Kode Subklasifikasi</th>
                                <th>Subklasifikasi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            for ($i = 0; $i < count($klasifikasi); $i++) {
                                // code...  <?php
                            ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= $klasifikasi[$i]->kode_klasifikasi ?></td>
                                    <td><?= $klasifikasi[$i]->klasifikasi ?></td>
                                    <td><?= $klasifikasi[$i]->kode_sub ?></td>
                                    <td><?= $klasifikasi[$i]->sub_klasifikasi ?></td>
                                </tr>
                            <?php  } ?>
                        </tbody>
                    </table>
                </div>
            </div>
    <!-- Zero config.table end -->
</div>
</div>
</div>
</div>

<script>    
    $.fn.dataTable.moment('D-M-YYYY');
    $('#tabel_klasifikasisurat').DataTable({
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
</script>