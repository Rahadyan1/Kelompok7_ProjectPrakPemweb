<?php
session_start();
session_destroy();   // hapus semua data login
header("Location: login.php");
