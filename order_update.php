<?php
session_start();
include "../config/koneksi.php";

$id_order = $_POST['id_order'];
$cust_name = $_POST['customer_name'];
$device = $_POST['device'];
$issue_type = $_POST['issue_type'];
$issue_detail = $_POST['issue_detail'];
$estimation_cost = $_POST['estimation_cost'];
$status = $_POST['status'];

$query = "UPDATE tbl_orders SET customer_name=?, device=? , issue_type=? , issue_detail=? , estimation_cost=? , status=? WHERE id_order=?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ssssisi", $cust_name, $device, $issue_type, $issue_detail, $estimation_cost, $status, $id_order);

if ($estimation_cost < 0) {
    header("Location: ../views/order_service_admin.php?error=invalid_cost");
    exit;
}

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../views/order_service_admin.php?success=updated");
} else {
    header("Location: ../views/order_service_admin.php?error=updated");
}