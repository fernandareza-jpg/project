<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['id_user'];
$cust_name = trim($_POST['customer_name']);
$device = trim($_POST['device']);
$issue_type = $_POST['issue_type'];
$issue_detail = trim($_POST['issue_detail']);
$estimation = date('Y-m-d', strtotime('+3 days'));
$estimation_cost = $_POST['estimation_cost'];
$status = 'pending';

if (empty($cust_name) || empty($device) || empty($issue_type)) {
    header("Location: ../views/order_service_admin.php?error=empty");
    exit;
}

if ($issue_type === "Other" && empty($issue_detail)) {
    header("Location: ../views/order_service_admin.php?error=empty");
    exit;
}

$query = "INSERT INTO tbl_orders (id_user, customer_name , device , issue_type , issue_detail , estimation , estimation_cost , status) 
        VALUES (? , ? , ? , ? , ? , ? , ? , ?)";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param(
    $stmt,
    "isssssis",
    $user_id,
    $cust_name,
    $device,
    $issue_type,
    $issue_detail,
    $estimation,
    $estimation_cost,
    $status
);

switch ($issue_type) {
    case 'Screen Damage':
        $estimation_cost = 300000;
        break;
    case 'Battery Issue':
        $estimation_cost = 250000;
        break;
    case 'Charging Port':
        $estimation_cost = 150000;
        break;
    case 'Water Damage':
        $estimation_cost = 350000;
        break;
    case "Other":
        $estimation_cost = 0;
        break;
    default:
        $estimation_cost = 0;
}

if (
    preg_match('/^\d+$/', $cust_name) || !preg_match('/^[A-Za-z]/', $cust_name) ||
    preg_match('/^\d+$/', $device) || !preg_match('/^[A-Za-z]/', $device)
) {
    header("Location: ../views/order_service_admin.php?error=invalid_input");
    exit;
}

if ($issue_type === "Other") {
    if (
        empty($issue_detail) || preg_match('/^\d+$/', $issue_detail) ||
        !preg_match('/^[A-Za-z]/', $issue_detail)
    ) {
        header("Location: ../views/order_service_admin.php?error=invalid_input");
    }
}

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../views/order_service_admin.php?success=created");
} else {
    header("Location: ../views/order_service_admin.php?error=failed");
}
