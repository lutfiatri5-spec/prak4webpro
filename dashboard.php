<?php
session_start();

if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}
?>

<h2>Selamat datang, <?php echo $_SESSION["email"]; ?></h2>

<br><br>
<a href="index.php">Masuk ke CRUD Mahasiswa</a>
<br><br>
<a href="logout.php">Logout</a>