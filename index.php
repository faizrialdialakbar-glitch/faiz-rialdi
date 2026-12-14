<?php
include 'koneksi.php';
$judul = "Data Mahasiswa";
include 'header.php';

$data = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY nim");

$daftar_pesan = [
  'tambah' => 'Data berhasil ditambahkan.',
  'edit'   => 'Data berhasil diubah.',
  'hapus'  => 'Data berhasil dihapus.'
];
?>
<h2>Data Mahasiswa</h2>

<?php if (isset($_GET['pesan']) && isset($daftar_pesan[$_GET['pesan']])) { ?>
  <div class="alert"><?= $daftar_pesan[$_GET['pesan']] ?></div>
<?php } ?>

<a href="tambah.php" class="btn">+ Tambah Mahasiswa</a>

<table>
  <tr>
    <th>No</th><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Aksi</th>
  </tr>
  <?php
  $no = 1;
  while ($d = mysqli_fetch_assoc($data)) { ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $d['nim'] ?></td>
      <td><?= $d['nama'] ?></td>
      <td><?= $d['jurusan'] ?></td>
      <td>
        <a href="edit.php?nim=<?= $d['nim'] ?>" class="btn btn-edit">Edit</a>
        <a href="hapus.php?nim=<?= $d['nim'] ?>" class="btn btn-hapus" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
      </td>
    </tr>
  <?php } ?>
</table>

<?php include 'footer.php'; ?>
