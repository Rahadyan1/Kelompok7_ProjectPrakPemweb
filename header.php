<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gelanggang</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php if (isset($_SESSION['user_id'])) { ?>
<nav>
  <b class="logo">Gelanggang</b>
  <a href="dashboard.php">Dashboard</a>
  <a href="jadwal.php">Jadwal Lapangan</a>
  <a href="booking.php">Booking Lapangan</a>
  <a href="komunitas.php">Komunitas</a>
  <span class="kanan">
    <?= htmlspecialchars($_SESSION['user_nama']) ?> |
    <a href="logout.php">Keluar</a>
  </span>
</nav>
<?php } ?>
<div class="isi">
