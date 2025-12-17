const flashData = $('.flash-data').data('flashdata');

// popup jika berhasil
if (flashData) {
    if (flashData == 'false') {
        swal({
            title: 'Gagal!',
            text: 'Data gagal diproses',
            type: 'error'
        });
        
    } else{
        swal({
            title: 'Berhasil',
            text: 'Data berhasil ' + flashData,
            type: 'success'
        });
    }
}

// tombol acc
$('.tombol-acc').on('click', function (e) {
    e.preventDefault();
    const href = $(this).attr('href');

    swal({
        title: 'Apakah anda yakin?',
        text: "Perizinan akan diterima!",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, terima perizinan!'
    }, function () {
            document.location.href = href
})});

// tombol ditolak
$('.tombol-tolak').on('click', function (e) {
    e.preventDefault();
    const href = $(this).attr('href');

    swal({
        title: 'Apakah anda yakin?',
        text: "Perizinan akan ditolak!",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, tolak perizinan!'
    }, function () {
            document.location.href = href
})});