<?php
include 'koneksi.php';

$nim = $nama = $jurusan = "";
$error = "";

if (isset($_POST['simpan'])) {
  $nim = $_POST['nim'];
  $nama = $_POST['nama'];
  $jurusan = $_POST['jurusan'];

  // cek NIM sudah ada atau belum
  $cek = mysqli_query($conn, "SELECT nim FROM mahasiswa WHERE nim='$nim'");
  if (mysqli_num_rows($cek) > 0) {
    $error = "NIM sudah terdaftar!";
  } else {
    mysqli_query($conn, "INSERT INTO mahasiswa (nim, nama, jurusan) VALUES ('$nim', '$nama', '$jurusan')");
    header("Location: index.php?pesan=tambah");
    exit;
  }
}

$judul = "Tambah Mahasiswa";
include 'header.php';
?>
<h2>Tambah Mahasiswa</h2>

<?php if ($error != "") { ?>
  <div class="alert error"><?= $error ?></div>
<?php } ?>

<form method="post">
  <label>NIM</label>
  <input type="text" name="nim" value="<?= $nim ?>" required>

  <label>Nama</label>
  <input type="text" name="nama" value="<?= $nama ?>" required>

  <label>Jurusan</label>
  <input type="text" name="jurusan" value="<?= $jurusan ?>" required>

  <br><br>
  <button type="submit" name="simpan" class="btn">Simpan</button>
  <a href="index.php">Batal</a>
</form>

<?php include 'footer.php'; ?>
