<?php
include 'koneksi.php';
include 'cek_login.php';
$id_user = $_SESSION['user_id'];
$pesan = "";

// CREATE
if (isset($_POST['simpan'])) {
    $court_id = (int) $_POST['court_id'];
    $tanggal  = $koneksi->real_escape_string($_POST['tanggal']);
    $mulai    = $koneksi->real_escape_string($_POST['jam_mulai']);
    $selesai  = $koneksi->real_escape_string($_POST['jam_selesai']);
    $catatan  = $koneksi->real_escape_string($_POST['catatan']);

    $court = $koneksi->query("SELECT * FROM courts WHERE id=$court_id")->fetch_assoc();

    if ($tanggal < date('Y-m-d')) {
        $pesan = "Tanggal tidak boleh di masa lalu.";
    } elseif ($mulai >= $selesai) {
        $pesan = "Jam selesai harus lebih besar dari jam mulai.";
    } elseif ($mulai < substr($court['jam_buka'], 0, 5) || $selesai > substr($court['jam_tutup'], 0, 5)) {
        $pesan = "Di luar jam buka lapangan.";
    } else {
        // cek bentrok
        $cek = $koneksi->query("SELECT id FROM bookings
                                WHERE court_id=$court_id AND tanggal='$tanggal'
                                AND jam_mulai < '$selesai' AND jam_selesai > '$mulai'");
        if ($cek->num_rows > 0) {
            $pesan = "Jam tersebut sudah dibooking orang lain.";
        } else {
            $koneksi->query("INSERT INTO bookings (user_id, court_id, tanggal, jam_mulai, jam_selesai, catatan)
                             VALUES ($id_user, $court_id, '$tanggal', '$mulai', '$selesai', '$catatan')");
            header("Location: booking.php");
            exit;
        }
    }
}

$lapangan = $koneksi->query("SELECT * FROM courts ORDER BY olahraga, nama");
$pilih   = $_POST['court_id'] ?? ($_GET['court_id'] ?? '');
$tanggal = $_POST['tanggal']  ?? ($_GET['tanggal']  ?? date('Y-m-d'));
include 'header.php';
?>
<h1>Tambah Booking</h1>
<?php if ($pesan) { ?><p class="error"><?= $pesan ?></p><?php } ?>
<form method="post" class="form">
  <label>Lapangan</label>
  <select name="court_id" required>
    <?php while ($l = $lapangan->fetch_assoc()) { ?>
      <option value="<?= $l['id'] ?>" <?= $l['id'] == $pilih ? 'selected' : '' ?>>
        <?= $l['olahraga'] ?> - <?= $l['nama'] ?> (Rp <?= number_format($l['harga'], 0, ',', '.') ?>/jam)
      </option>
    <?php } ?>
  </select>
  <label>Tanggal</label>
  <input type="date" name="tanggal" value="<?= $tanggal ?>" required>
  <label>Jam mulai</label>
  <input type="time" name="jam_mulai" value="<?= $_POST['jam_mulai'] ?? '08:00' ?>" required>
  <label>Jam selesai</label>
  <input type="time" name="jam_selesai" value="<?= $_POST['jam_selesai'] ?? '09:00' ?>" required>
  <label>Catatan (opsional)</label>
  <input type="text" name="catatan" value="<?= htmlspecialchars($_POST['catatan'] ?? '') ?>">
  <button type="submit" name="simpan">Simpan</button>
  <a href="booking.php">Batal</a>
</form>
<?php include 'footer.php'; ?>
