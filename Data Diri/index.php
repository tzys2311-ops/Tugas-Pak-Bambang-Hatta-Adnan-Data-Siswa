<?php
include "koneksi.php";

// Simpan Data
if (isset($_POST['simpan'])) {

    $nik      = $_POST['nik'];
    $nama     = $_POST['nama'];
    $jurusan  = $_POST['jurusan'];

    $query = mysqli_query($conn, "INSERT INTO siswa(nik,nama,jurusan)
                                  VALUES('$nik','$nama','$jurusan')");

    if($query){
        echo "<script>
                alert('Data berhasil disimpan');
                window.location='index.php';
              </script>";
    }else{
        echo "Gagal menyimpan data";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Data Siswa</h2>

    <form method="POST">

        <div class="mb-3">
            <label>NIK</label>
            <input type="text" name="nik" class="form-control" placeholder="Masukkan NIK" required>
        </div>

        <div class="mb-3">
            <label>Nama Mahasiswa</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama" required>
        </div>

        <div class="mb-3">
            <label>Jurusan</label>
            <select name="jurusan" class="form-select" required>
                <option value="">Pilih Jurusan</option>
                <option value="RPL">RPL</option>
                <option value="TKJ">TKJ</option>
                <option value="DKV">DKV</option>
            </select>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <button type="reset" class="btn btn-secondary">Reset</button>

    </form>

    <hr>

    <table class="table table-bordered">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jurusan</th>
            </tr>
        </thead>

        <tbody>

        <?php

        $no = 1;

        $data = mysqli_query($conn, "SELECT * FROM siswa");

        while($row = mysqli_fetch_assoc($data)){

        ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nik'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['jurusan'] ?></td>
        </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>