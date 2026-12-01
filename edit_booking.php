<?php
include 'koneksi.php';
include 'cek_login.php';
$id_user = $_SESSION['user_id'];
$id = (int) $_GET['id'];
$pesan = "";

// ambil data lama (hanya milik user yang login)
$b = $koneksi->query("SELECT * FROM bookings WHERE id=$id AND user_id=$id_user")->fetch_assoc();
if (!$b) {
    header("Location: booking.php");
    exit;
}

// UPDATE: simpan perubahan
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
        // cek bentrok, booking ini sendiri dikecualikan (id != $id)
        $cek = $koneksi->query("SELECT id FROM bookings
                                WHERE court_id=$court_id AND tanggal='$tanggal' AND id != $id
                                AND jam_mulai < '$selesai' AND jam_selesai > '$mulai'");
        if ($cek->num_rows > 0) {
            $pesan = "Jam tersebut sudah dibooking orang lain.";
        } else {
            $koneksi->query("UPDATE bookings SET court_id=$court_id, tanggal='$tanggal',
                             jam_mulai='$mulai', jam_selesai='$selesai', catatan='$catatan'
                             WHERE id=$id AND user_id=$id_user");
            header("Location: booking.php");
            exit;
        }
    }
}

$lapangan = $koneksi->query("SELECT * FROM courts ORDER BY olahraga, nama");
include 'header.php';
?>
<h1>Edit Booking</h1>
<?php if ($pesan) { ?><p class="error"><?= $pesan ?></p><?php } ?>
<form method="post" class="form">
  <label>Lapangan</label>
  <select name="court_id" required>
    <?php while ($l = $lapangan->fetch_assoc()) { ?>
      <option value="<?= $l['id'] ?>" <?= $l['id'] == $b['court_id'] ? 'selected' : '' ?>>
        <?= $l['olahraga'] ?> - <?= $l['nama'] ?>
      </option>
    <?php } ?>
  </select>
  <label>Tanggal</label>
  <input type="date" name="tanggal" value="<?= $b['tanggal'] ?>" required>
  <label>Jam mulai</label>
  <input type="time" name="jam_mulai" value="<?= substr($b['jam_mulai'], 0, 5) ?>" required>
  <label>Jam selesai</label>
  <input type="time" name="jam_selesai" value="<?= substr($b['jam_selesai'], 0, 5) ?>" required>
  <label>Catatan (opsional)</label>
  <input type="text" name="catatan" value="<?= htmlspecialchars($b['catatan']) ?>">
  <button type="submit" name="simpan">Simpan Perubahan</button>
  <a href="booking.php">Batal</a>
</form>
<?php include 'footer.php'; ?>
