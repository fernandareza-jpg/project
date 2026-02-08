<?php
session_start();
include "../config/koneksi.php";

$email = trim($_POST['email']);
$password = $_POST['password'];

if (empty($email) || empty($password)) {
    header("Location: ../auth/form_login.php?error=empty");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM tbl_users WHERE email='$email' LIMIT 1");

if (mysqli_num_rows($query) === 0) {
    header("Location: ../auth/form_login.php?error=notfound");
    exit;
}

$user = mysqli_fetch_assoc($query);

if (!password_verify($password, $user['password'])) {
    header("Location: ../auth/form_login.php?error=wrongpass");
    exit;
}

// session 
$_SESSION['login'] = true;
$_SESSION['id_user'] = $user['id_user'];
$_SESSION['name'] = $user['name'];
$_SESSION['email'] = $user['email'];
$_SESSION['role'] = $user['role'];

if ($user['role'] === 'admin') {
    header("Location: ../views/dashboard_admin.php");
} else {
    header("Location: ../views/dashboard_user.php");
}
exit;