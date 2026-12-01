<?php
include 'koneksi.php';
include 'cek_login.php';
include 'header.php';

// tanggal dari filter, kalau kosong pakai hari ini
$tanggal = isset($_GET['tanggal']) ? $koneksi->real_escape_string($_GET['tanggal']) : date('Y-m-d');

$lapangan = $koneksi->query("SELECT * FROM courts ORDER BY olahraga, nama");
?>
<h1>Jadwal Lapangan</h1>
<form method="get" class="filter">
  Tanggal: <input type="date" name="tanggal" value="<?= $tanggal ?>">
  <button type="submit">Tampilkan</button>
</form>

<div class="grid">
<?php while ($l = $lapangan->fetch_assoc()) {
    // ambil jam yang sudah dibooking di lapangan ini pada tanggal tsb
    $id_lap = $l['id'];
    $terisi = $koneksi->query("SELECT jam_mulai, jam_selesai FROM bookings
                               WHERE court_id=$id_lap AND tanggal='$tanggal' ORDER BY jam_mulai");
?>
  <div class="kartu">
    <h3><?= $l['nama'] ?></h3>
    <p><?= $l['olahraga'] ?> | <?= $l['lokasi'] ?></p>
    <p>Buka <?= substr($l['jam_buka'], 0, 5) ?> - <?= substr($l['jam_tutup'], 0, 5) ?></p>
    <p>Rp <?= number_format($l['harga'], 0, ',', '.') ?> / jam</p>

    <?php if ($terisi->num_rows == 0) { ?>
      <p class="sukses">Tersedia seharian</p>
    <?php } else { ?>
      <p class="error">Sudah dibooking:</p>
      <?php while ($t = $terisi->fetch_assoc()) { ?>
        <span class="jam"><?= substr($t['jam_mulai'], 0, 5) ?> - <?= substr($t['jam_selesai'], 0, 5) ?></span>
      <?php } ?>
    <?php } ?>
    <br><br>
    <a class="tombol" href="tambah_booking.php?court_id=<?= $l['id'] ?>&tanggal=<?= $tanggal ?>">Booking</a>
  </div>
<?php } ?>
</div>
<?php include 'footer.php'; ?>
