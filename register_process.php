<?php
session_start();
include "../config/koneksi.php";

$username = trim($_POST['name']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$role = 'user';

if (empty($username) || empty($email) || empty($password)) {
    header("Location: ../auth/form_register.php?error=empty");
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$check = mysqli_query(
    $conn,
    "SELECT * FROM tbl_users WHERE name='$username' OR email='$email'"
);

if (!$check) {
    die(mysqli_error($conn));
}

if (mysqli_num_rows($check) > 0) {
    header("Location: ../auth/form_register.php?error=exists");
    exit;
}

$query = "INSERT INTO tbl_users (name, email , password, role)
        VALUES ('$username' , '$email' , '$hashedPassword' , '$role')";

if (mysqli_query($conn, $query)) {
    $user_id = mysqli_insert_id($conn);

    $_SESSION['user_id'] = $user_id;
    $_SESSION['name'] = $username;
    $_SESSION['email'] = $email;
    $_SESSION['role'] = $role;

    header("Location: ../index.php");
    exit;
}
