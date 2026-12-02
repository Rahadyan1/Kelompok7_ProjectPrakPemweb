<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$batas_waktu = 1800;   
if (time() - $_SESSION['aktif_terakhir'] > $batas_waktu) {
    session_unset();
    session_destroy();
    header("Location: login.php?pesan=timeout");
    exit;
}
$_SESSION['aktif_terakhir'] = time();   
