<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/form_login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$query = "SELECT * FROM tbl_orders WHERE id_user = ? ORDER BY id_order DESC LIMIT 1";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    die("query error" . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard User</title>
    <!-- link css -->
    <link rel="stylesheet" href="../css/dashboard_user.css">
    <!-- link icon bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="layout">

        <!-- sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <i class="bi bi-phone"></i>
                <span class="text-brand">Service HP</span>
            </div>
            <ul class="sidebar-menu top">
                <li class="active">
                    <a href="dashboard_user.php">
                        <i class="bi bi-house-fill"></i>
                        <span class="text">Dashboard</span>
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
                    <h2>Welcome!</h2>
                </div>
                <div class="navbar-right">
                    <!-- profile menu -->
                    <a href="#" class="profile" id="profileIcon">
                        <img src="https://placehold.co/600x400/png" alt="profile">
                    </a>
                    <div class="profile-name">
                        <p><?= htmlspecialchars($_SESSION['name']) ?></p>
                    </div>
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
                <!-- table -->
                <div class="table-data">
                    <section class="request-service">
                        <div class="header-text">
                            <h3>Service Request</h3>
                        </div>
                        <form action="../process/user_create.php" method="POST" class="add-body">
                            <div class="form-group">
                                <label for="">Customer Name</label>
                                <div class="input-wrapper">
                                    <small id="nameError"
                                        style="color: red; display: none; text-transform: capitalize;">names cannot
                                        contain numbers</small>
                                    <input type="text" placeholder="Input Name" name="customer_name" id="fname"
                                        required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">Device</label>
                                <div class="input-wrapper">
                                    <small id="deviceError" style="color:red; display: none; ">The device must not
                                        be numbered.</small>
                                    <input type="text" placeholder="Input Device" name="device" id="fdevice" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">Issue Type</label>
                                <select id="addSelect" name="issue_type" required>
                                    <option value="">-- Select Issue Type --</option>
                                    <option value="Screen Damage">Screen Damage</option>
                                    <option value="Battery Issue">Battery Issue</option>
                                    <option value="Charging Port">Charging Port</option>
                                    <option value="Water Damage">Water Damage</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="form-group" id="otherAdd" style="display: none;">
                                <label for="fother">Other Issue</label>
                                <div class="input-wrapper">
                                    <small id="otherError"
                                        style="color: red; display: none; text-transform: capitalize;">details must
                                        not be numbers</small>
                                    <input type="text" placeholder="Describe the Issue" name="issue_detail" id="fother">
                                </div>
                            </div>
                            <button type="submit" class="btn-submit">Submit Request</button>

                        </form>
                    </section>

                    <div class="service-status">
                        <div class="header-text">
                            <h2>Service Status</h2>
                        </div>
                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Device</th>
                                        <th>Estimation</th>
                                        <th>Cost</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $today = date("Y-m-d");
                                    while ($row = mysqli_fetch_assoc($result)):
                                        ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['customer_name']) ?></td>
                                            <td><?= htmlspecialchars($row['device']) ?></td>
                                            <td> <?= date('d-m-Y', strtotime($row['estimation'])) ?></td>
                                            <td>Rp
                                                <?= number_format($row['estimation_cost'], 0, ',', '.') ?>
                                            </td>
                                            <td><span class="status">
                                                    <?= htmlspecialchars($row['status']) ?>
                                                </span></td>
                                            <td> <button type="button" class="btn-cancel"
                                                    data-id="<?= $row['id_order'] ?>">cancel</button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                                <!-- cancel order -->
                                <div class="delete-overlay" id="popUpDeleteOrder">
                                    <div class="delete">
                                        <form action="../process/user_delete.php" method="POST">
                                            <input type="hidden" name="id_order" id="del_id">
                                            <div class="delete-text">
                                                <h3>Are you sure want to cancel?</h3>
                                                <button type="button" class="close-delete" id="closeDelete"><i
                                                        class="bi bi-x-circle"></i></button>
                                            </div>
                                            <div class="delete-footer">
                                                <button type="button" class="btn-No" id="cancel-delete">No</button>
                                                <button type="submit" class="btn-Yes">Yes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </section>
    </div>

    <!-- js -->
    <script src="../js/dashboard_user.js"></script>
</body>

</html>