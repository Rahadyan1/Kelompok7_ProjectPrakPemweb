<?php
include 'koneksi.php';
include 'cek_login.php';
include 'header.php';

// hitung booking milik user yang login
$id_user = $_SESSION['user_id'];
$jumlah = $koneksi->query("SELECT COUNT(*) AS total FROM bookings WHERE user_id=$id_user")->fetch_assoc()['total'];
?>
<h1>Halo, <?= htmlspecialchars($_SESSION['user_nama']) ?>!</h1>
<p>Selamat datang di <b>Gelanggang</b>, platform komunitas olahraga. Di sini kamu bisa
   melihat lapangan yang tersedia, memesannya, dan bergabung dengan komunitas olahraga favoritmu.</p>
<p>Kamu punya <b><?= $jumlah ?></b> booking.</p>

<div class="kartu info-session">
  <b>Info Session</b><br>
  Masuk sebagai: <?= htmlspecialchars($_SESSION['user_nama']) ?> (ID <?= $_SESSION['user_id'] ?>)<br>
  Login sejak: pukul <?= $_SESSION['waktu_login'] ?> WIB<br>
  Sesi berakhir otomatis jika tidak aktif selama 30 menit.
</div>

<h2>Fitur</h2>
<div class="grid">
  <a class="kartu" href="jadwal.php">
    <h3>Jadwal Lapangan</h3>
    <p>Lihat lapangan yang tersedia dan jam yang sudah terisi.</p>
  </a>
  <a class="kartu" href="booking.php">
    <h3>Booking Lapangan</h3>
    <p>Tambah, ubah, dan hapus booking lapanganmu.</p>
  </a>
  <a class="kartu" href="komunitas.php">
    <h3>Komunitas</h3>
    <p>Gabung grup komunitas olahraga pilihanmu.</p>
  </a>
</div>
<?php include 'footer.php'; ?>
