<?php
include 'koneksi.php';
include 'cek_login.php';
include 'header.php';

$komunitas = $koneksi->query("SELECT * FROM communities");
?>
<h1>Komunitas</h1>
<p>Klik komunitas untuk masuk ke grup chat-nya.</p>
<div class="grid">
<?php while ($k = $komunitas->fetch_assoc()) { ?>
  <a class="kartu" href="<?= $k['link_grup'] ?>" target="_blank">
    <h3><?= $k['nama'] ?></h3>
    <p><?= $k['deskripsi'] ?></p>
    <span class="tombol kecil">Gabung grup</span>
  </a>
<?php } ?>
</div>
<?php include 'footer.php'; ?>
