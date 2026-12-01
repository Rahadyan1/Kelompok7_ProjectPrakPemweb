<?php
// Dipasang di halaman yang wajib login
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
