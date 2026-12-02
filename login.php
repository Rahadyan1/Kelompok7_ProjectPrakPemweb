<?php
include 'koneksi.php';
session_start();


if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
$pesan = "";

if (isset($_POST['masuk'])) {
    $email    = $koneksi->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $hasil = $koneksi->query("SELECT * FROM users WHERE email='$email'");
    $user  = $hasil->fetch_assoc();

    // cocokkan password yang diketik dengan hash di database
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);  
        $_SESSION['user_id']        = $user['id'];
        $_SESSION['user_nama']      = $user['nama'];
        $_SESSION['waktu_login']    = date('H:i');   
        $_SESSION['aktif_terakhir'] = time();        
        header("Location: dashboard.php");
        exit;
    }
    $pesan = "Email atau password salah.";
}
include 'header.php';
?>
<div class="kotak-login">
  <h2>Masuk ke Gelanggang</h2>
  <?php if (isset($_GET['daftar'])) { ?><p class="sukses">Akun berhasil dibuat, silakan masuk.</p><?php } ?>
  <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'timeout') { ?><p class="error">Sesi berakhir karena tidak aktif. Silakan masuk lagi.</p><?php } ?>
  <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'logout') { ?><p class="sukses">Kamu berhasil keluar.</p><?php } ?>
  <?php if ($pesan) { ?><p class="error"><?= $pesan ?></p><?php } ?>
  <form method="post">
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit" name="masuk">Masuk</button>
  </form>
  <p>Belum punya akun? <a href="register.php">Daftar</a></p>
</div>
<?php include 'footer.php'; ?>
