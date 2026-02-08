<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/form_login.php");
    exit;
}

$id_order = $_POST['id_order'];

$query = "DELETE FROM tbl_orders WHERE id_order = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id_order);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../views/order_service_admin.php?success=deleted");
} else {
    header("Location: ../views/order_service_admin.php?error=deleted");
}