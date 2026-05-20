<?php
session_start();
include 'koneksi.php';

// Ambil input
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $password === '') {
    header('Location: login.php?error=1');
    exit;
}

// Cek apakah tabel users ada dan coba ambil user
$user = null;
$checkTable = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if ($checkTable && mysqli_num_rows($checkTable) > 0) {
    $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $id, $dbuser, $dbpass);
        if (mysqli_stmt_fetch($stmt)) {
            $user = [ 'id' => $id, 'username' => $dbuser, 'password' => $dbpass ];
        }
        mysqli_stmt_close($stmt);
    }
}

$authenticated = false;
// Jika user ditemukan di tabel users
if ($user) {
    // jika tersimpan dengan password_hash
    if (password_verify($password, $user['password'])) {
        $authenticated = true;
    } else {
        // fallback, cek plain text (tidak disarankan) untuk kompatibilitas
        if ($password === $user['password']) {
            $authenticated = true;
        }
    }
} else {
    // Jika tidak ada tabel users atau user tidak ditemukan, izinkan default admin/admin
    if ($username === 'admin' && $password === 'admin') {
        $authenticated = true;
        $user = [ 'id' => 0, 'username' => 'admin' ];
    }
}

if ($authenticated) {
    // Set session
    $_SESSION['username'] = $user['username'];
    if (isset($user['id'])) $_SESSION['user_id'] = $user['id'];
    header('Location: index.php');
    exit;
} else {
    header('Location: login.php?error=1');
    exit;
}
