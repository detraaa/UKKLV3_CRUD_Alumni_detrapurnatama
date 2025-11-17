<?php
include 'koneksi.php';

$id = $_GET['id'];

// Ambil data dari database
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM alumni WHERE id_alumni='$id'"));
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Edit Data Alumni</h2>

<form method="POST">

    <input type="hidden" name="id_alumni" value="<?= $data['id_alumni'] ?>">

    <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap'] ?>" placeholder="Nama Lengkap" required>

    <input type="text" name="tahun_lulus" value="<?= $data['tahun_lulus'] ?>" placeholder="Tahun Lulus" required>

    <input type="text" name="jurusan" value="<?= $data['jurusan'] ?>" placeholder="Jurusan" required>

    <input type="text" name="pekerjaan_saat_ini" value="<?= $data['pekerjaan_saat_ini'] ?>" placeholder="Pekerjaan Saat Ini" required>

    <input type="text" name="nomor_telepon" value="<?= $data['nomor_telepon'] ?>" placeholder="Nomor Telepon" required>

    <input type="email" name="email" value="<?= $data['email'] ?>" placeholder="Email" required>

    <textarea name="alamat" placeholder="Alamat" required><?= $data['alamat'] ?></textarea>

    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {

    $id              = $_POST['id_alumni'];
    $nama_lengkap    = $_POST['nama_lengkap'];
    $tahun_lulus     = $_POST['tahun_lulus'];
    $jurusan         = $_POST['jurusan'];
    $pekerjaan       = $_POST['pekerjaan_saat_ini'];
    $telp            = $_POST['nomor_telepon'];
    $email           = $_POST['email'];
    $alamat          = $_POST['alamat'];

    $sql = "UPDATE alumni SET
                nama_lengkap='$nama_lengkap',
                tahun_lulus='$tahun_lulus',
                jurusan='$jurusan',
                pekerjaan_saat_ini='$pekerjaan',
                nomor_telepon='$telp',
                email='$email',
                alamat='$alamat'
            WHERE id_alumni='$id'";

    mysqli_query($koneksi, $sql);

    echo "<p>Data berhasil diupdate! <a href='index.php'>Kembali</a></p>";
}
?>

</body>
</html>
