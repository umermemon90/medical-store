<?php
session_start();
include '../config/dp.php';

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    mysqli_begin_transaction($conn);

    try {
        mysqli_query($conn, "DELETE FROM sale_items WHERE sale_id = $delete_id");
        mysqli_query($conn, "DELETE FROM sales WHERE id = $delete_id");

        mysqli_commit($conn);
        $_SESSION['success'] = "Bill #$delete_id deleted!";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['error'] = "Delete failed!";
    }

    header("Location: manage_bills.php");
    exit;
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = "";

if ($search != "") {
    $search_escaped = mysqli_real_escape_string($conn, $search);
    $where = "WHERE customer_name LIKE '%$search_escaped%'";
}

$query = "SELECT id, customer_name, sale_date FROM sales $where ORDER BY sale_date DESC";
$result = mysqli_query($conn, $query);
$bills = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Manage Bills | Medical Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/manage_bills.css">
</head>

<body>

    <div class="app-wrapper">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <div class="container-fluid px-0">
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h4 class="mb-0 text-dark fw-bold"><i class="fas fa-file-invoice text-success me-2"></i> All
                            Bills</h4>
                    </div>
                    <div class="card-body">
                        <form method="GET" class="mb-4">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-5">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Search by customer name..."
                                        value="<?= htmlspecialchars($search) ?>">
                                </div>
                                <div class="col-md-auto">
                                    <button type="submit" class="btn btn-primary px-3">
                                        <i class="fas fa-search me-1"></i> Search
                                    </button>
                                    <a href="manage_bills.php" class="btn btn-secondary px-3">
                                        <i class="fas fa-sync-alt me-1"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>

                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show">
                                <?= $_SESSION['success'];
                                unset($_SESSION['success']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <?= $_SESSION['error'];
                                unset($_SESSION['error']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center mb-0">
                                <thead>
                                    <tr>
                                        <th>Bill ID</th>
                                        <th>Customer Name</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($bills) > 0): ?>
                                        <?php foreach ($bills as $bill): ?>
                                            <tr>
                                                <td><span class="fw-bold text-secondary">#<?= $bill['id'] ?></span></td>
                                                <td class="text-start text-dark fw-semibold">
                                                    <?= htmlspecialchars($bill['customer_name']) ?></td>
                                                <td><?= date('d-m-Y h:i A', strtotime($bill['sale_date'])) ?></td>
                                                <td>
                                                    <div class="action-btns-gap">
                                                        <a href="../billing/print_bill.php?id=<?= $bill['id'] ?>"
                                                            class="btn btn-info btn-sm text-white" target="_blank"
                                                            title="View Bill">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="edit_bill.php?id=<?= $bill['id'] ?>"
                                                            class="btn btn-warning btn-sm text-dark" title="Edit Bill">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="javascript:void(0)" onclick="confirmDelete(<?= $bill['id'] ?>)"
                                                            class="btn btn-danger btn-sm" title="Delete Bill">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="fas fa-inbox fa-3x mb-3 d-block text-secondary"></i>
                                                No billing records found.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this bill? This action cannot be undone.")) {
                window.location.href = "manage_bills.php?delete_id=" + id;
            }
        }
    </script>

</body>

</html>
