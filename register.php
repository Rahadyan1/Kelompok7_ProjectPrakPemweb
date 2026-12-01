<?php
include 'koneksi.php';
session_start();
$pesan = "";

if (isset($_POST['daftar'])) {
    $nama     = $koneksi->real_escape_string($_POST['nama']);
    $email    = $koneksi->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // cek apakah email sudah dipakai
    $cek = $koneksi->query("SELECT id FROM users WHERE email='$email'");

    if ($cek->num_rows > 0) {
        $pesan = "Email sudah terdaftar.";
    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter.";
    } else {
        // password disimpan dalam bentuk hash, bukan teks asli
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $koneksi->query("INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$hash')");
        header("Location: login.php?daftar=sukses");
        exit;
    }
}
include 'header.php';
?>
<div class="kotak-login">
  <h2>Daftar Akun</h2>
  <?php if ($pesan) { ?><p class="error"><?= $pesan ?></p><?php } ?>
  <form method="post">
    <label>Nama</label>
    <input type="text" name="nama" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit" name="daftar">Daftar</button>
  </form>
  <p>Sudah punya akun? <a href="login.php">Masuk</a></p>
</div>
<?php include 'footer.php'; ?>
