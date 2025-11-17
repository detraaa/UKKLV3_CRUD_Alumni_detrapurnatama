<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Tambah Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>Tambah Data Alumni</h2>

    <form method="POST">
        <input type="text" name="id_alumni" placeholder="ID Alumni" required>
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
        <input type="text" name="tahun_lulus" placeholder="Tahun Lulus" required>
        <input type="text" name="jurusan" placeholder="Jurusan" required>
        <input type="text" name="pekerjaan_saat_ini" placeholder="Pekerjaan Saat Ini" required>
        <input type="text" name="nomor_telepon" placeholder="Nomor Telepon" required>
        <input type="email" name="email" placeholder="Email" required>
        <textarea name="alamat" placeholder="Alamat" required></textarea>
        <button type="submit" name="submit">Simpan</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {

        $id_alumni = $_POST['id_alumni'];
        $nama_lengkap = $_POST['nama_lengkap'];
        $tahun_lulus = $_POST['tahun_lulus'];
        $jurusan = $_POST['jurusan'];
        $pekerjaan_saat_ini = $_POST['pekerjaan_saat_ini'];
        $nomor_telepon = $_POST['nomor_telepon'];
        $email = $_POST['email'];
        $alamat = $_POST['alamat'];

        // PENTING!! gunakan $koneksi
        $sql = "INSERT INTO alumni 
            (id_alumni, nama_lengkap, tahun_lulus, jurusan, pekerjaan_saat_ini, nomor_telepon, email, alamat)
            VALUES 
            ('$id_alumni', '$nama_lengkap', '$tahun_lulus', '$jurusan', '$pekerjaan_saat_ini', '$nomor_telepon', '$email', '$alamat')";

        mysqli_query($conn, $sql);

        echo "<script>alert('Data berhasil disimpan!'); window.location='index.php';</script>";
    }
    ?>
</body>

</html>