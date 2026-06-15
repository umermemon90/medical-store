<?php

session_start();
include '../config/dp.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = (int) $_POST['delete_id'];

    $delete_query = "DELETE FROM medicines WHERE id = $delete_id";

    if (mysqli_query($conn, $delete_query)) {
        $_SESSION['delete_success'] = true;
        header("Location: view_medicine.php");
        exit();
    }
}


$search = "";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $query = "
        SELECT * FROM medicines 
        WHERE name LIKE '%$search%' 
        OR category LIKE '%$search%' 
        OR company LIKE '%$search%'
        ORDER BY id DESC
    ";
} else {
    $query = "SELECT * FROM medicines ORDER BY id DESC";
}


$result = mysqli_query($conn, $query);


$medicines = [];

while ($row = mysqli_fetch_assoc($result)) {
    $medicines[] = $row;
}


$expiry_alert = mysqli_query($conn, "
    SELECT * FROM medicines
    WHERE expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
");

$stock_alert = mysqli_query($conn, "
    SELECT * FROM medicines
    WHERE stock <= 10
");

$total_medicines = count($medicines);
$total_expiry = mysqli_num_rows($expiry_alert);
$total_stock = mysqli_num_rows($stock_alert);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>View Medicines | Medical Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/view_medicine.css">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="container-fluid px-3 py-4">

            <?php if (isset($_SESSION['delete_success']) && $_SESSION['delete_success']): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i>
                    <strong>Success!</strong> Medicine deleted successfully.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['delete_success']); ?>
            <?php endif; ?>

            <div class="page-header mb-4">
                <div>
                    <h1 class="h3 mb-1"><i class="fas fa-pills"></i> Medicines Inventory</h1>
                    <p class="text-muted small">Manage and view all medicines in your medical store</p>
                </div>
            </div>
            
            <?php if ($total_expiry > 0): ?>
                <div class="alert alert-danger py-2 mb-2">
                    ⚠ <?= $total_expiry ?> medicines are expiring within 30 days
                </div>
            <?php endif; ?>

            <?php if ($total_stock > 0): ?>
                <div class="alert alert-warning py-2 mb-3">
                    ⚠ <?= $total_stock ?> medicines have low stock
                </div>
            <?php endif; ?>

            <div class="total-count-card shadow-sm p-3 mb-4 bg-white rounded">
                <div class="count-content d-flex align-items-center gap-3">
                    <i class="fas fa-capsules fa-2x text-teal" style="color: #0a8585;"></i>
                    <div>
                        <h3 class="mb-0 fw-bold"><?php echo $total_medicines; ?></h3>
                        <p class="mb-0 text-muted small">Total Medicines</p>
                    </div>
                </div>
            </div>

            <div class="search-section shadow-sm p-3 mb-4 bg-white rounded">
                <form method="GET" action="view_medicine.php" class="search-form row g-2">
                    <div class="col-12 col-md-8">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" class="form-control border-start-0" name="search"
                                placeholder="Search medicine, category, company..."
                                value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-12 col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <?php if (!empty($search)): ?>
                            <a href="view_medicine.php" class="btn btn-light border">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="table-card shadow-sm p-3 bg-white rounded">
                <div class="table-header mb-3">
                    <h5 class="mb-0" style="color: #0a8585; font-weight:600;"><i class="fas fa-table"></i> All Medicines List</h5>
                </div>

                <?php if ($total_medicines > 0): ?>

                    <div class="table-responsive d-none d-md-block">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>Image</th>
                                    <th>Medicine Name</th>
                                    <th>Category</th>
                                    <th>Company</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Expiry Date</th>
                                    <th>Added Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                mysqli_data_seek($result, 0);
                                while ($row = mysqli_fetch_assoc($result)):
                                    $expiry_date = strtotime($row['expiry_date']);
                                    $today = strtotime(date('Y-m-d'));
                                    $days_left = ($expiry_date - $today) / (60 * 60 * 24);
                                    $is_expired = $expiry_date < $today;
                                    $is_expiring_soon = $days_left <= 30 && $days_left >= 0;
                                    $low_stock = $row['stock'] <= 10;
                                    $image_path = '../assets/images/' . $row['image'];
                                    ?>
                                    <tr class="<?php echo ($is_expired || $is_expiring_soon || $low_stock) ? 'table-danger' : ''; ?>">
                                        <td>
                                            <?php if (!empty($row['image']) && file_exists($image_path)): ?>
                                                <img src="<?= htmlspecialchars($image_path) ?>" alt="Med" class="medicine-img" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                            <?php else: ?>
                                                <img src="https://via.placeholder.com/50?text=No+Img" alt="No Img" class="medicine-img" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                            <?php endif; ?>
                                        </td>
                                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                                        <td><?php echo htmlspecialchars($row['company']); ?></td>
                                        <td><strong class="text-primary">Rs. <?php echo htmlspecialchars($row['price']); ?></strong></td>
                                        <td>
                                            <?php echo htmlspecialchars($row['stock']); ?> BOX
                                            <?php if ($low_stock): ?>
                                                <br><span class="badge bg-danger">Low Stock</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($is_expired): ?>
                                                <span class="text-danger fw-bold"><?php echo date('d-m-Y', strtotime($row['expiry_date'])); ?> (Expired)</span>
                                            <?php elseif ($is_expiring_soon): ?>
                                                <span class="text-warning fw-bold"><?php echo date('d-m-Y', strtotime($row['expiry_date'])); ?> (Expiring Soon)</span>
                                            <?php else: ?>
                                                <span class="text-success"><?php echo date('d-m-Y', strtotime($row['expiry_date'])); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('d-m-Y H:i', strtotime($row['date_time'])); ?></td>
                                        <td>
                                            <div class="action-buttons d-flex justify-content-center gap-2">
                                                <a href="edit_medicine.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['name']); ?>')" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mobile-medicine-list d-block d-md-none">
                        <div class="row g-3">
                            <?php
                            mysqli_data_seek($result, 0);
                            while ($row = mysqli_fetch_assoc($result)):
                                $expiry_date = strtotime($row['expiry_date']);
                                $today = strtotime(date('Y-m-d'));
                                $days_left = ($expiry_date - $today) / (60 * 60 * 24);
                                $is_expired = $expiry_date < $today;
                                $is_expiring_soon = $days_left <= 30 && $days_left >= 0;
                                $low_stock = $row['stock'] <= 10;
                                $image_path = '../assets/images/' . $row['image'];
                                ?>
                                <div class="col-12">
                                    <div class="card p-3 shadow-sm border-0 position-relative <?php echo ($is_expired || $is_expiring_soon || $low_stock) ? 'bg-light' : ''; ?>" 
                                         style="border-left: 5px solid <?php echo $is_expired ? '#dc3545' : ($is_expiring_soon ? '#ffc107' : '#0a8585'); ?> !important; border-radius: 10px;">
                                        
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <?php if (!empty($row['image']) && file_exists($image_path)): ?>
                                                <img src="<?= htmlspecialchars($image_path) ?>" alt="Med" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                                            <?php else: ?>
                                                <img src="https://via.placeholder.com/60?text=No+Img" alt="No Img" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                                            <?php endif; ?>
                                            <div>
                                                <h6 class="mb-1 fw-bold text-dark text-capitalize"><?php echo htmlspecialchars($row['name']); ?></h6>
                                                <span class="badge bg-secondary-subtle text-secondary small px-2 py-1"><?php echo htmlspecialchars($row['category']); ?></span>
                                                <small class="text-muted ms-1">| <?php echo htmlspecialchars($row['company']); ?></small>
                                            </div>
                                        </div>

                                        <div class="row border-top border-bottom py-2 my-2 g-2 text-secondary small">
                                            <div class="col-6">
                                                <strong>Price:</strong> <span class="text-primary fw-bold">Rs. <?php echo htmlspecialchars($row['price']); ?></span>
                                            </div>
                                            <div class="col-6">
                                                <strong>Stock:</strong> 
                                                <span class="<?php echo $low_stock ? 'text-danger fw-bold' : 'fw-semibold'; ?>">
                                                    <?php echo htmlspecialchars($row['stock']); ?> units
                                                </span>
                                                <?php if ($low_stock): ?>
                                                    <span class="badge bg-danger ms-1" style="font-size: 9px;">Low</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-12">
                                                <strong>Expiry:</strong> 
                                                <?php if ($is_expired): ?>
                                                    <span class="text-danger fw-bold"><?php echo date('d-m-Y', $expiry_date); ?> (Expired)</span>
                                                <?php elseif ($is_expiring_soon): ?>
                                                    <span class="text-warning fw-bold"><?php echo date('d-m-Y', $expiry_date); ?> (Expiring Soon)</span>
                                                <?php else: ?>
                                                    <span class="text-success fw-semibold"><?php echo date('d-m-Y', $expiry_date); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end gap-2 mt-2">
                                            <a href="edit_medicine.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary px-3">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger px-3" onclick="confirmDelete(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['name']); ?>')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="no-medicines text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h3>No Medicines Found</h3>
                        <p class="text-muted">
                            <?php echo !empty($search) ? 'Try adjusting your search criteria.' : 'Start adding medicines to your inventory.'; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <form id="deleteForm" method="POST" style="display: none;">
        <input type="hidden" name="delete_id" id="deleteId">
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function confirmDelete(medicineId, medicineName) {
            if (confirm(`Are you sure you want to delete "${medicineName}"? This action cannot be undone.`)) {
                document.getElementById('deleteId').value = medicineId;
                document.getElementById('deleteForm').submit();
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>

</html>