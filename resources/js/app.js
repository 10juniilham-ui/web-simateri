$(document).ready(function () {
    // 1. Pratinjau Nama Mahasiswa
    $('#nama').on('keyup', function () {
        let nama = $(this).val();
        if (nama === '') {
            $('#previewNama').text('-');
        } else {
            $('#previewNama').text(nama);
        }
    });

    // 2. Mengambil data Program Studi dari route '/data-program-studi'
    if ($('#program_studi').length) {
        $.get('/data-program-studi', function (data) {
            data.forEach(function (prodi) {
                $('#program_studi').append(
                    `<option value="${prodi}">${prodi}</option>`
                );
            });
        });
    }

    // 3. Mencegah form terkirim sebelum fitur simpan dibuat
    $('#formMahasiswa').on('submit', function (event) {
        event.preventDefault();
        alert('Form berhasil diuji. Fitur penyimpanan akan dibuat pada materi CRUD.');
    });
});