<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/form_login.php");
    exit;

}
$query = "SELECT customer_name, device, status FROM tbl_orders ORDER BY id_order DESC LIMIT 3";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("query error" . mysqli_error($conn));
}

$qTotal = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_orders");
$totalService = mysqli_fetch_assoc($qTotal)['total'];

$qPending = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_orders WHERE status = 'pending'");
$pending = mysqli_fetch_assoc($qPending)['total'];

$qProgress = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_orders WHERE status = 'in progress'");
$progress = mysqli_fetch_assoc($qProgress)['total'];

$qCompleted = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_orders WHERE status = 'completed'");
$completed = mysqli_fetch_assoc($qCompleted)['total'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard Admin</title>
    <!-- link css -->
    <link rel="stylesheet" href="../css/dashboard_admin.css">
    <!-- link bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="layout">
        sidebar
        <aside class="sidebar">
            <div class="sidebar-brand">
                <i class="bi bi-phone"></i>
                <span class="text-brand">Service HP</span>
            </div>
            <ul class="sidebar-menu top">
                <li class="active">
                    <a href="dashboard_admin.php">
                        <i class="bi bi-house-fill"></i>
                        <span class="text">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="order_service_admin.php">
                        <i class="bi bi-cart"></i>
                        <span class="text">Order Service</span>
                    </a>
                </li>
                <li>
                    <a href="../auth/form_login.php">
                        <i class="bi bi-box-arrow-left"></i>
                        <span class="text">Logout</span>
                    </a>
                </li>
            </ul>
        </aside>

        <section class="content">
            <nav>
                <div class="navbar-left">
                    <i class="bi bi-list"></i>
                    <form action="#">
                        <!-- <div class="form-input">
                            <input type="search" placeholder="Search....">
                            <button type="submit" class="search-btn"><i class="bi bi-search"></i></button>
                        </div> -->
                    </form>
                </div>
                <div class="navbar-right">
                    <!-- profile menu -->
                    <a href="#" class="profile" id="profileIcon">
                        <img src="https://placehold.co/600x400/png" alt="profile">
                    </a>
                    <div class="profile-name">
                        <p><?= htmlspecialchars($_SESSION['name']) ?> </p>
                    </div>
                    <!-- <div class="profile-menu" id="profileMenu">
                        <ul>
                            <li><a href="#">My Profile</a></li>
                            <li><a href="#">Settings</a></li>
                            <li><a href="#">Log Out</a></li>
                        </ul>
                    </div> -->
                </div>
            </nav>

            <!-- main -->
            <main>
                <div class="head-title">
                    <div class="left">
                        <h1>Dashboard</h1>
                        <div class="left-content">
                            <ul class="breadcrumb">
                                <li>
                                    <a href="#">Dashboard</a>
                                </li>
                                <li><i class='bi bi-chevron-right'></i></li>
                                <li>
                                    <a class="active" href="#">Home</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- card -->
                <div class="container-card">
                    <div class="card-order">
                        <span class="card-title">Total Service</span>
                        <span class="card-value"><?= $totalService ?></span>
                    </div>
                    <div class="card-order">
                        <span class="card-title">Pending</span>
                        <span class="card-value"><?= $pending ?></span>
                    </div>
                    <div class="card-order">
                        <span class="card-title">In Progress</span>
                        <span class="card-value"><?= $progress ?></span>
                    </div>
                    <div class="card-order">
                        <span class="card-title">Completed</span>
                        <span class="card-value"><?= $completed ?></span>
                    </div>
                </div>
                <!-- table -->
                <div class="table-data">
                    <div class="order">
                        <div class="head">
                            <h3>New Orders</h3>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>name</th>
                                    <th>Device</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td>
                                            <?= htmlspecialchars($row['customer_name']) ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($row['device']) ?>
                                        </td>
                                        <td><span class="status completed"><?= htmlspecialchars($row['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </section>
    </div>

    <!-- link js -->
    <script src="../js/dashboard_admin.js"></script>
</body>

</html>