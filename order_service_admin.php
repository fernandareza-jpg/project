<?php
session_start();
include "../config/koneksi.php";
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/form_login.php");
    exit;
}

$query = "SELECT * FROM tbl_orders ORDER BY id_order DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("query error" . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Order Service</title>
    <!-- link css -->
    <link rel="stylesheet" href="../css/order_service.css">
    <!-- link bootstrap -->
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
                        <p>
                            <?= htmlspecialchars($_SESSION['name']) ?>
                        </p>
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
                                    <a class="active" href="#">Order Service</a>
                                </li>
                            </ul>
                            <div class="button-add">
                                <button type="submit" class="add-items" id="btnAddOrder"><i
                                        class="bi bi-cloud-plus"></i> add
                                    orders</button>
                            </div>
                        </div>
                        <!-- pop up add -->
                        <div class="add-overlay" id="popAddOrder">
                            <div class="add">
                                <div class="add-header">
                                    <h3>Add Order Service</h3>
                                    <button class="add-close" id="closeAdd"><i class="bi bi-x-circle"></i></button>
                                </div>
                                <form action="../process/order_create.php" method="POST" class="add-body">
                                    <div class="form-group">
                                        <label for="fname">Customer Name</label>
                                        <small id="nameError"
                                            style="color: red; display: none; text-transform: capitalize;">names cannot
                                            contain numbers</small>
                                        <input type="text" name="customer_name" id="fname" placeholder="Input name"
                                            required>
                                    </div>
                                    <div class="form-group">
                                        <label for="fdevice">Device</label>
                                        <small id="deviceError" style="color:red; display: none; ">The device must not
                                            be numbered.</small>
                                        <input type="text" name="device" id="fdevice" placeholder="Input Device"
                                            required>
                                    </div>
                                    <div class="form-group" id="addOrder">
                                        <label for="fissue">Issue Type</label>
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
                                        <small id="otherError"
                                            style="color: red; display: none; text-transform: capitalize;">details must
                                            not be numbers</small>
                                        <input type="text" name="issue_detail" placeholder="Describe the Issue"
                                            id="fother">
                                    </div>
                                    <div class="add-footer">
                                        <button type="button" class="btn-cancel" id="cancel-btn">Cancel</button>
                                        <button type="submit" class="btn-submit">Save Order</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-data">
                    <div class="order">
                        <div class="head">
                            <h3>Recent Orders</h3>
                            <!-- <i class='bi bi-search'></i>
                            <i class='bi bi-filter'></i> -->
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Name</th>
                                    <th>Device</th>
                                    <th>Issue Type</th>
                                    <th>Estimation</th>
                                    <th>Cost</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $today = date("Y-m-d");
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)):
                                    $status = $row['status'];
                                    $statusClass = 'pending';
                                    if ($row['estimation'] <= $today) {
                                        $status = 'completed';
                                        $statusClass = 'completed';
                                    }
                                    ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td>
                                            <?= htmlspecialchars($row['customer_name']) ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($row['device']) ?>
                                        </td>
                                        <td>
                                            <?php
                                            if ($row['issue_type'] === 'Other') {
                                                echo htmlspecialchars($row['issue_type']) .
                                                    ' - ' .
                                                    htmlspecialchars($row['issue_detail']);
                                            } else {
                                                echo htmlspecialchars($row['issue_type']);
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?= date('d-m-Y', strtotime($row['estimation'])) ?>
                                        </td>
                                        <td>Rp <?= number_format($row['estimation_cost'], 0, ',', '.') ?></td>
                                        <td><span class="status <?= $statusClass ?>">
                                                <?= $status ?>
                                            </span>
                                        </td>
                                        <td class="icon-action">
                                            <button type="button" class="btn-update" data-id="<?= $row['id_order'] ?>"
                                                data-name="<?= htmlspecialchars($row['customer_name']) ?>"
                                                data-device="<?= htmlspecialchars($row['device']) ?>"
                                                data-issue_type="<?= htmlspecialchars($row['issue_type']) ?>"
                                                data-issue_detail="<?= htmlspecialchars($row['issue_detail']) ?>"
                                                data-cost="<?= htmlspecialchars($row['estimation_cost']) ?>"
                                                data-status="<?= htmlspecialchars($row['status']) ?>">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button type="button" class="btn-delete" data-id="<?= $row['id_order'] ?>">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                            <!-- edit overlay -->
                            <div class="update-overlay" id="popUpdateOrder">
                                <div class="update">
                                    <div class="update-header">
                                        <h3>Update Order Service</h3>
                                        <button class="close-update" id="closeUpdate"><i
                                                class="bi bi-x-circle"></i></button>
                                    </div>
                                    <form action="../process/order_update.php" class="update-body" method="POST">
                                        <input type="hidden" name="id_order" id="upd_id">

                                        <div class="form-group">
                                            <label>Customer Name</label>
                                            <input type="text" name="customer_name" id="upd_name"
                                                placeholder="Input name" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Device</label>
                                            <input type="text" name="device" id="upd_device" placeholder="Input Device"
                                                required>
                                        </div>
                                        <div class="form-group" id="updateOrder">
                                            <label>Issue Type</label>
                                            <select id="updateSelect" name="issue_type" required>
                                                <option value="">-- Select Issue Type --</option>
                                                <option value="Screen Damage">Screen Damage</option>
                                                <option value="Battery Issue">Battery Issue</option>
                                                <option value="Charging Port">Charging Port</option>
                                                <option value="Water Damage">Water Damage</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>
                                        <div class="form-group" id="otherupdate" style="display: none;">
                                            <label for="fother">Other Issue</label>
                                            <input type="text" placeholder="Describe the Issue" id="upd_detail"
                                                name="issue_detail">
                                        </div>
                                        <div class="form-group">
                                            <label for="cost_update">Estimation Cost</label>
                                            <input type="text" name="estimation_cost" id="cost_update" min="0" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select name="status" id="upd_status" required>
                                                <option value="">-- Select Status --</option>
                                                <option value="pending">pending</option>
                                                <option value="in progress">in progress</option>
                                                <option value="completed">completed</option>
                                            </select>
                                        </div>
                                        <div class="update-footer">
                                            <button type="button" class="btn-cancel" id="cancel-update">Cancel</button>
                                            <button type="submit" class="btn-submit">Update Order</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!-- delete overlay -->
                            <div class="delete-overlay" id="popUpDeleteOrder">
                                <div class="delete">
                                    <form action="../process/order_delete.php" method="POST">
                                        <input type="hidden" name="id_order" id="del_id">
                                        <div class="delete-text">
                                            <h3>Are you sure want to delete?</h3>
                                            <button type="button" class="close-delete" id="closeDelete"><i
                                                    class="bi bi-x-circle"></i></button>
                                        </div>
                                        <div class="delete-footer">
                                            <button type="button" class="btn-cancel" id="cancel-delete">Cancel</button>
                                            <button type="submit" class="btn-submit">Delete Order</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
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