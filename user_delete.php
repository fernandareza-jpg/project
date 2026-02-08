<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$id_order = $_POST['id_order'] ?? null;

if (!$id_order) {
    header("Location: ../views/dashboard_user.php?error=invalid");
    exit;
}

$query = "DELETE FROM tbl_orders 
          WHERE id_order = ? AND id_user = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $id_order, $id_user);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../views/dashboard_user.php?success=cancelled");
} else {
    header("Location: ../views/dashboard_user.php?error=failed");
}
if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$id_order = $_POST['id_order'] ?? null;

if (!$id_order) {
    header("Location: ../views/dashboard_user.php?error=invalid");
    exit;
}

/*
  USER hanya boleh menghapus order miliknya sendiri
*/
$query = "DELETE FROM tbl_orders 
          WHERE id_order = ? AND id_user = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $id_order, $id_user);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../views/dashboard_user.php?success=cancelled");
} else {
    header("Location: ../views/dashboard_user.php?error=failed");
}