<?php
session_start();
require 'koneksi3.php';

if (isset($_POST['login'])) {
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $password = $_POST['password'];

    $query = "SELECT * FROM user_login WHERE nip = '$nip'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password (asumsi menggunakan password_hash di database)
        if ($password === $row['password']) {
            $_SESSION['login'] = true;
            $_SESSION['nip'] = $row['nip'];
            $_SESSION['nama'] = $row['nama'];
            
            header("Location: IndexSipena.php");
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Kepegawaian</title>
</head>
<body>
    <h2>Login Pegawai</h2>
    <?php if(isset($error)) : ?>
        <p style="color: red;">NIP atau Password Salah!</p>
    <?php endif; ?>

    <form action="" method="post">
        <ul>
            <li>
                <label for="nip">NIP :</label>
                <input type="text" name="nip" id="nip" required>
            </li>
            <li>
                <label for="password">Password :</label>
                <input type="password" name="password" id="password" required>
            </li>
            <li>
                <button type="submit" name="login">Login</button>
            </li>
        </ul>
    </form>
</body>
</html>