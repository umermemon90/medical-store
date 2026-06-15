<?php
session_start();
include '../config/dp.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id']))
    die("Invalid Bill ID");
$bill_id = intval($_GET['id']);

$sale = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM sales WHERE id = $bill_id"));
if (!$sale)
    die("Bill not found");

$items = mysqli_query($conn, "SELECT si.*, m.name FROM sale_items si JOIN medicines m ON si.medicine_id = m.id WHERE si.sale_id = $bill_id");
$items_data = [];
while ($row = mysqli_fetch_assoc($items))
    $items_data[] = $row;

$medicines_query = "SELECT id, name, price, stock FROM medicines ORDER BY name ASC";
$medicines_result = mysqli_query($conn, $medicines_query);
$medicines = [];
while ($row = mysqli_fetch_assoc($medicines_result)) {
    $medicines[] = $row;
}

$discounts_query = "SELECT id, name, type, value FROM discounts WHERE status = 1 ORDER BY id ASC";
$discounts_result = mysqli_query($conn, $discounts_query);
$discounts = [];
while ($row = mysqli_fetch_assoc($discounts_result)) {
    $discounts[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_bill'])) {
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $customer_phone = mysqli_real_escape_string($conn, $_POST['customer_phone']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

    $discount_id = isset($_POST['discount_id']) ? intval($_POST['discount_id']) : 0;
    $subtotal = floatval($_POST['subtotal']);
    $discount_amount = floatval($_POST['discount_amount']);
    $discount_percent = floatval($_POST['discount_percent'] ?? 0);
    $grand_total = floatval($_POST['grand_total']);

    $med_ids = $_POST['medicine_id'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    $new_items = [];

    if (empty($med_ids) || count($med_ids) === 0) {
        $_SESSION['error'] = "❌ Please select at least one medicine!";
    } else {
        foreach ($med_ids as $idx => $med_id) {
            if ($med_id && $quantities[$idx] > 0) {
                $med_id = intval($med_id);
                $qty = intval($quantities[$idx]);

                $med_query = "SELECT price FROM medicines WHERE id = $med_id";
                $med_result = mysqli_query($conn, $med_query);
                if ($med_result && mysqli_num_rows($med_result) > 0) {
                    $med_data = mysqli_fetch_assoc($med_result);
                    $price = floatval($med_data['price']);
                    $new_items[] = ['med_id' => $med_id, 'qty' => $qty, 'price' => $price];
                }
            }
        }

        mysqli_begin_transaction($conn);
        try {

            $update_sale = "UPDATE sales SET 
                            customer_name='$customer_name', 
                            customer_phone='$customer_phone', 
                            subtotal=$subtotal, 
                            discount=$discount_amount, 
                            discount_percent=$discount_percent, 
                            discount_id=" . ($discount_id ? $discount_id : "NULL") . ",
                            grand_total=$grand_total, 
                            payment_method='$payment_method' 
                            WHERE id=$bill_id";
            mysqli_query($conn, $update_sale);

            $old_items = mysqli_query($conn, "SELECT medicine_id, quantity FROM sale_items WHERE sale_id=$bill_id");
            while ($old = mysqli_fetch_assoc($old_items)) {
                mysqli_query($conn, "UPDATE medicines SET stock = stock + {$old['quantity']} WHERE id = {$old['medicine_id']}");
            }
            mysqli_query($conn, "DELETE FROM sale_items WHERE sale_id=$bill_id");

            foreach ($new_items as $item) {
                $med_id = $item['med_id'];
                $qty = $item['qty'];
                $price = $item['price'];
                $total = $price * $qty;
                mysqli_query($conn, "INSERT INTO sale_items (sale_id, medicine_id, quantity, price, total) VALUES ($bill_id, $med_id, $qty, $price, $total)");
                mysqli_query($conn, "UPDATE medicines SET stock = stock - $qty WHERE id = $med_id");
            }

            mysqli_commit($conn);
            $_SESSION['success'] = "✓ Bill updated successfully!";
            header("Location: manage_bills.php");
            exit;
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['error'] = "❌ Update failed: " . $e->getMessage();
            header("Location: edit_bill.php?id=$bill_id");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bill #<?= $bill_id ?> | Medical Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/edit_bill.css">

</head>

<body>

    <div class="main-container">

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error'];
            unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success'];
            unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <div class="page-header">
            <h1><i class="fas fa-edit"></i> Edit Bill #<?= $bill_id ?></h1>
            <p>Modify customer details, change quantities or manage medicine entries</p>
        </div>

        <form method="POST" id="billForm">

            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-user"></i> Customer Info</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Customer Name *</label>
                            <input type="text" name="customer_name" class="form-control"
                                value="<?= htmlspecialchars($sale['customer_name']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="customer_phone" class="form-control"
                                value="<?= htmlspecialchars($sale['customer_phone']) ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-pills"></i> Bill Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="billTable">
                            <thead>
                                <tr>
                                    <th>Medicine</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="billItems">
                                <?php foreach ($items_data as $item): ?>
                                    <tr class="bill-row">
                                        <td>
                                            <select name="medicine_id[]" class="form-select medicine-select"
                                                onchange="updatePrice(this)" required>
                                                <option value="">-- Select Medicine --</option>
                                                <?php foreach ($medicines as $med): ?>
                                                    <option value="<?= $med['id'] ?>" data-price="<?= $med['price'] ?>"
                                                        <?= $med['id'] == $item['medicine_id'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($med['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="quantity[]" class="form-control quantity"
                                                value="<?= $item['quantity'] ?>" min="1" onchange="calculateTotal(this)">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control price"
                                                value="<?= number_format($item['price'], 2, '.', '') ?>" readonly>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control row-total"
                                                value="<?= number_format($item['total'], 2, '.', '') ?>" readonly>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i
                                                    class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-primary" onclick="addRow()"><i class="fas fa-plus"></i> Add
                        Medicine</button>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-calculator"></i> Bill Summary</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="summary-box">
                                <div class="summary-row"><span>Subtotal:</span><span>Rs. <span
                                            id="subtotal">0.00</span></span></div>
                                <div class="summary-row"><span>Discount:</span><span>Rs. <span
                                            id="discountAmount">0.00</span></span></div>
                                <div class="summary-row"><span>Grand Total:</span><span>Rs. <span
                                            id="grandTotal">0.00</span></span></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Select Discount</label>
                            <select name="discount_id" id="discountSelect" class="form-select"
                                onchange="applyDiscountFromTable()">
                                <option value="0">-- No Discount --</option>
                                <?php foreach ($discounts as $d): ?>
                                    <option value="<?= $d['id'] ?>" data-type="<?= $d['type'] ?>"
                                        data-value="<?= $d['value'] ?>" <?= $sale['discount_id'] == $d['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($d['name']) ?>
                                        (<?= $d['type'] == 'percentage' ? $d['value'] . '%' : 'Rs. ' . number_format($d['value'], 2) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <label class="form-label mt-3">Payment Method</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="">-- Select --</option>
                                <option value="Cash" <?= $sale['payment_method'] == 'Cash' ? 'selected' : '' ?>>💵 Cash
                                </option>
                                <option value="Easypaisa" <?= $sale['payment_method'] == 'Easypaisa' ? 'selected' : '' ?>>
                                    📱 Easypaisa</option>
                                <option value="JazzCash" <?= $sale['payment_method'] == 'JazzCash' ? 'selected' : '' ?>>📱
                                    JazzCash</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <input type="hidden" id="subtotalInput" name="subtotal">
            <input type="hidden" id="discountAmountInput" name="discount_amount">
            <input type="hidden" id="discountPercentInput" name="discount_percent">
            <input type="hidden" id="grandTotalInput" name="grand_total">

            <div class="button-group">
                <button type="submit" name="update_bill" class="btn btn-success"><i class="fas fa-save"></i> Update
                    Bill</button>
                <a href="manage_bills.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updatePrice(select) {
            let row = select.closest('tr');
            let price = parseFloat(select.options[select.selectedIndex].dataset.price) || 0;
            row.querySelector('.price').value = price.toFixed(2);
            calculateTotal(row.querySelector('.quantity'));
        }

        function calculateTotal(qtyInput) {
            let row = qtyInput.closest('tr');
            let qty = parseInt(qtyInput.value) || 0;
            let price = parseFloat(row.querySelector('.price').value) || 0;
            let total = qty * price;
            row.querySelector('.row-total').value = total.toFixed(2);
            calculateSummary();
        }

        function calculateSummary() {
            let subtotal = 0;
            document.querySelectorAll('.row-total').forEach(inp => {
                subtotal += parseFloat(inp.value) || 0;
            });

            let discountPercent = 0;
            let discountAmount = 0;
            let select = document.getElementById('discountSelect');
            let selectedOption = select.options[select.selectedIndex];

            if (selectedOption && selectedOption.value !== "0") {
                let type = selectedOption.getAttribute('data-type');
                let value = parseFloat(selectedOption.getAttribute('data-value')) || 0;

                if (type === 'percentage') {
                    discountPercent = value;
                    discountAmount = (subtotal * discountPercent) / 100;
                } else if (type === 'fixed') {
                    discountAmount = value;
                    discountPercent = (subtotal > 0) ? (discountAmount / subtotal) * 100 : 0;
                }
            }

            let grandTotal = subtotal - discountAmount;

            document.getElementById('subtotal').innerText = subtotal.toFixed(2);
            document.getElementById('discountAmount').innerText = discountAmount.toFixed(2);
            document.getElementById('grandTotal').innerText = grandTotal.toFixed(2);

            document.getElementById('subtotalInput').value = subtotal.toFixed(2);
            document.getElementById('discountAmountInput').value = discountAmount.toFixed(2);
            document.getElementById('discountPercentInput').value = discountPercent;
            document.getElementById('grandTotalInput').value = grandTotal.toFixed(2);
        }

        function applyDiscountFromTable() {
            calculateSummary();
        }

        function addRow() {
            let tbody = document.getElementById('billItems');
            let original = document.querySelector('.bill-row');
            let clone = original.cloneNode(true);

            clone.querySelector('.medicine-select').value = '';
            clone.querySelector('.quantity').value = '1';
            clone.querySelector('.price').value = '0.00';
            clone.querySelector('.row-total').value = '0.00';

            tbody.appendChild(clone);
            calculateSummary();
        }

        function removeRow(btn) {
            let rows = document.querySelectorAll('.bill-row');
            if (rows.length > 1) {
                btn.closest('tr').remove();
            } else {
                alert('At least one medicine required!');
            }
            calculateSummary();
        }

        document.getElementById('billForm').addEventListener('submit', function (e) {
            let valid = false;
            document.querySelectorAll('.medicine-select').forEach(sel => { if (sel.value) valid = true; });
            if (!valid) {
                e.preventDefault();
                alert('Please select at least one medicine!');
            }
        });

        window.addEventListener('load', function () {
            calculateSummary();
        });
    </script>
</body>

</html>
