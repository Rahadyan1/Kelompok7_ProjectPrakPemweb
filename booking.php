<?php
include 'koneksi.php';
include 'cek_login.php';
$id_user = $_SESSION['user_id'];

// DELETE
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $koneksi->query("DELETE FROM bookings WHERE id=$id AND user_id=$id_user");
    header("Location: booking.php");
    exit;
}

// READ
$data = $koneksi->query("SELECT bookings.*, courts.nama AS lapangan, courts.harga
                         FROM bookings JOIN courts ON courts.id = bookings.court_id
                         WHERE bookings.user_id=$id_user
                         ORDER BY tanggal DESC, jam_mulai");
include 'header.php';
?>
<h1>Booking Lapangan</h1>
<a class="tombol" href="tambah_booking.php">+ Tambah Booking</a>
<br><br>
<table>
  <tr><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Catatan</th><th>Aksi</th></tr>
  <?php if ($data->num_rows == 0) { ?>
    <tr><td colspan="5">Belum ada booking.</td></tr>
  <?php } ?>
  <?php while ($b = $data->fetch_assoc()) { ?>
  <tr>
    <td><?= $b['lapangan'] ?></td>
    <td><?= date('d-m-Y', strtotime($b['tanggal'])) ?></td>
    <td><?= substr($b['jam_mulai'], 0, 5) ?> - <?= substr($b['jam_selesai'], 0, 5) ?></td>
    <td><?= htmlspecialchars($b['catatan']) ?></td>
    <td>
      <a class="tombol kecil" href="edit_booking.php?id=<?= $b['id'] ?>">Edit</a>
      <a class="tombol kecil merah" href="booking.php?hapus=<?= $b['id'] ?>"
         onclick="return confirm('Yakin hapus booking ini?')">Hapus</a>
    </td>
  </tr>
  <?php } ?>
</table>
<?php include 'footer.php'; ?>
