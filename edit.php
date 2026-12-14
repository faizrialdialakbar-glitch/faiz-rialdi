<?php
include 'koneksi.php';

$nim = $_GET['nim'];

if (isset($_POST['update'])) {
  $nama = $_POST['nama'];
  $jurusan = $_POST['jurusan'];
  mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama', jurusan='$jurusan' WHERE nim='$nim'");
  header("Location: index.php?pesan=edit");
  exit;
}

$d = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'"));

$judul = "Edit Mahasiswa";
include 'header.php';
?>
<h2>Edit Mahasiswa</h2>

<form method="post">
  <label>NIM</label>
  <input type="text" value="<?= $d['nim'] ?>" disabled>

  <label>Nama</label>
  <input type="text" name="nama" value="<?= $d['nama'] ?>" required>

  <label>Jurusan</label>
  <input type="text" name="jurusan" value="<?= $d['jurusan'] ?>" required>

  <br><br>
  <button type="submit" name="update" class="btn">Update</button>
  <a href="index.php">Batal</a>
</form>

<?php include 'footer.php'; ?>
