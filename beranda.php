<?php 
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<body>
    <h1>Selamat Datang, <?php echo $_SESSION['nama']; ?>!</h1>
    <p>NIP Anda: <?php echo $_SESSION['nip']; ?></p>
    <a href="logout.php">Logout</a>
</body>
</html>