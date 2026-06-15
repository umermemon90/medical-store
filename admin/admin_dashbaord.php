<?php

session_start();
include '../config/dp.php';

$low_stock_query = "SELECT COUNT(*) as total FROM medicines WHERE stock <= 10";
$low_stock_result = mysqli_query($conn, $low_stock_query);
$low_stock = mysqli_fetch_assoc($low_stock_result)['total'];

$expiring_query = "SELECT COUNT(*) as total FROM medicines
WHERE expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
AND expiry_date >= CURDATE()";

$expiring_result = mysqli_query($conn, $expiring_query);
$expiring = mysqli_fetch_assoc($expiring_result)['total'];

$med_query = "SELECT COUNT(*) as total FROM medicines";
$med_result = mysqli_query($conn, $med_query);
$total_medicines = 0;
if ($med_result && mysqli_num_rows($med_result) > 0) {
    $row = mysqli_fetch_assoc($med_result);
    $total_medicines = $row['total'];
}

$revenue_query = "SELECT SUM(grand_total) as total FROM sales";
$revenue_result = mysqli_query($conn, $revenue_query);
$total_revenue = 0;
if ($revenue_result && mysqli_num_rows($revenue_result) > 0) {
    $row = mysqli_fetch_assoc($revenue_result);
    $total_revenue = $row['total'] ? $row['total'] : 0;
}

$recent_query = "SELECT id, customer_name, grand_total, sale_date FROM sales ORDER BY sale_date DESC LIMIT 5";
$recent_sales = mysqli_query($conn, $recent_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>MediAdmin | Healthcare Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin_dashbaord.css">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <main class="main-content">

        <div class="dashboard-header">
            <h1>Admin Dashboard</h1>
            <p>Manage your medical store easily.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-pills"></i>
                <div class="card-info">
                    <h3><?php echo htmlspecialchars($total_medicines); ?></h3>
                    <p>Total Medicines</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-clock"></i>
                <div class="card-info">
                    <h3><?php echo $expiring; ?></h3>
                    <p>Expiring Medicines</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-triangle-exclamation"></i>
                <div class="card-info">
                    <h3><?php echo $low_stock; ?></h3>
                    <p>Low Stock Medicines</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-money-bill-wave"></i>
                <div class="card-info">
                    <h3>Rs. <?php echo htmlspecialchars(number_format($total_revenue, 0)); ?></h3>
                    <p>Total Revenue</p>
                </div>
            </div>
        </div>

        <div class="quick-actions">
            <a href="add_medicine.php" class="action-btn">
                <i class="fas fa-plus-circle"></i> Add Medicine
            </a>
            <a href="view_medicine.php" class="action-btn">
                <i class="fas fa-eye"></i> View Medicines
            </a>
        </div>

        <div class="table-card">
            <div class="table-header">
                <h3>Recent Sales</h3>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($recent_sales) > 0): ?>
                            <?php
                            mysqli_data_seek($recent_sales, 0);
                            while ($sale = mysqli_fetch_assoc($recent_sales)):
                                ?>
                                <tr>
                                    <td><strong>#<?php echo htmlspecialchars($sale['id']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($sale['customer_name']); ?></td>
                                    <td>Rs. <?php echo htmlspecialchars(number_format($sale['grand_total'], 2)); ?></td>
                                    <td><?php echo htmlspecialchars(date('d-m-Y H:i', strtotime($sale['sale_date']))); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center; color: var(--text-muted);">No sales found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mobile-sales-cards">
                <?php if (mysqli_num_rows($recent_sales) > 0): ?>
                    <?php
                    mysqli_data_seek($recent_sales, 0); // Reset pointer
                    while ($sale = mysqli_fetch_assoc($recent_sales)):
                        ?>
                        <div class="sales-mobile-box">
                            <div class="sales-mobile-row">
                                <span class="text-muted">Invoice No:</span>
                                <strong>#<?php echo htmlspecialchars($sale['id']); ?></strong>
                            </div>
                            <div class="sales-mobile-row">
                                <span class="text-muted">Customer:</span>
                                <span class="fw-semibold"><?php echo htmlspecialchars($sale['customer_name']); ?></span>
                            </div>
                            <div class="sales-mobile-row">
                                <span class="text-muted">Date:</span>
                                <span><?php echo htmlspecialchars(date('d-m-Y', strtotime($sale['sale_date']))); ?></span>
                            </div>
                            <div class="sales-mobile-row">
                                <span class="fw-bold text-dark">Amount:</span>
                                <strong class="text-primary">Rs.
                                    <?php echo htmlspecialchars(number_format($sale['grand_total'], 2)); ?></strong>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-3">No sales found.</div>
                <?php endif; ?>
            </div>

        </div>

    </main>

</body>

</html>
