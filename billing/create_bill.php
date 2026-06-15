<?php
session_start();
include '../config/dp.php';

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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_bill'])) {
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $customer_phone = mysqli_real_escape_string($conn, $_POST['customer_phone']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    

    $discount_id = isset($_POST['discount_id']) ? intval($_POST['discount_id']) : 0;
    
    $subtotal = floatval($_POST['subtotal']);
    $discount_amount = floatval($_POST['discount_amount']);
    $discount_percent = floatval($_POST['discount_percent'] ?? 0);
    $grand_total = floatval($_POST['grand_total']);
    
    $medicines_ids = $_POST['medicine_id'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    
    if (empty($medicines_ids) || count($medicines_ids) === 0) {
        $_SESSION['error'] = "❌ Please select at least one medicine!";
    } else {

        $sale_query = "INSERT INTO sales (
            customer_name,
            customer_phone,
            subtotal,
            discount,
            discount_percent,
            discount_id,
            grand_total,
            payment_method,
            sale_date
        ) VALUES (
            '$customer_name',
            '$customer_phone',
            $subtotal,
            $discount_amount,
            $discount_percent,
            " . ($discount_id ? $discount_id : "NULL") . ",
            $grand_total,
            '$payment_method',
            NOW()
        )";
        
        if (mysqli_query($conn, $sale_query)) {
            $sale_id = mysqli_insert_id($conn);
            $all_saved = true;
            foreach ($medicines_ids as $key => $medicine_id) {
                $medicine_id = intval($medicine_id);
                $quantity = intval($quantities[$key]);
                $med_query = "SELECT price FROM medicines WHERE id = $medicine_id";
                $med_result = mysqli_query($conn, $med_query);
                if ($med_result && mysqli_num_rows($med_result) > 0) {
                    $med_data = mysqli_fetch_assoc($med_result);
                    $price = floatval($med_data['price']);
                    $total = $price * $quantity;
                    $item_query = "INSERT INTO sale_items (sale_id, medicine_id, quantity, price, total) 
                                  VALUES ($sale_id, $medicine_id, $quantity, $price, $total)";
                    if (!mysqli_query($conn, $item_query)) {
                        $all_saved = false;
                        break;
                    }
                    $update_stock = "UPDATE medicines SET stock = stock - $quantity WHERE id = $medicine_id";
                    mysqli_query($conn, $update_stock);
                } else {
                    $all_saved = false;
                    break;
                }
            }
            if ($all_saved) {
                $_SESSION['success'] = "✓ Bill generated successfully!";
                $_SESSION['sale_id'] = $sale_id;
                header("Location: print_bill.php?id=" . $sale_id);
                exit;
            } else {
                $_SESSION['error'] = "❌ Error saving bill items!";
            }
        } else {
            $_SESSION['error'] = "❌ Error creating bill!";
        }
    }
}

$print_mode = false;
$sale_data = null;
if (isset($_GET['print'])) {
    $sale_id = intval($_GET['print']);
    $sale_query = "SELECT * FROM sales WHERE id = $sale_id";
    $sale_result = mysqli_query($conn, $sale_query);
    if ($sale_result && mysqli_num_rows($sale_result) > 0) {
        $sale_data = mysqli_fetch_assoc($sale_result);
        $print_mode = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $print_mode ? 'Invoice Print' : 'Create Bill'; ?> | Medical Store</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #0a8585;
            --primary-dark: #0d5c75;
            --primary-light: #e0f2f2;
            --text-main: #1a2b2b;
            --border: rgba(0,0,0,0.08);
            --bg-page: #f4f8f8;
        }
        * { font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg-page); color: var(--text-main); }
        @media print { body { background: white; } .no-print { display: none !important; } }
        .main-container { max-width: 1200px; margin: 0 auto; padding: 30px 20px; }
        .page-header { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; padding: 30px; border-radius: 14px; margin-bottom: 30px; }
        .page-header h1 { font-size: 28px; font-weight: 700; display: flex; align-items: center; gap: 12px; }
        .card { border: 1px solid rgba(0,0,0,0.08); border-radius: 14px; margin-bottom: 25px; background: white; }
        .card-header { background: var(--primary-light); border-bottom: 1px solid rgba(0,0,0,0.08); padding: 20px; border-radius: 14px 14px 0 0; }
        .card-header h5 { margin: 0; color: var(--primary); font-weight: 700; }
        .card-body { padding: 25px; }
        .form-label { font-weight: 600; margin-bottom: 8px; }
        .form-control, .form-select { border-radius: 10px; border: 1.5px solid rgba(0,0,0,0.08); padding: 10px 12px; }
        .table thead th { background-color: var(--primary-light); color: var(--primary-dark); font-weight: 700; padding: 12px; }
        .btn-primary { background-color: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background-color: var(--primary-dark); }
        .btn-success { background-color: #10b981; }
        .summary-box { background: var(--primary-light); padding: 20px; border-radius: 10px; }
        .summary-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(10,133,133,0.2); }
        .summary-row:last-child { border-bottom: none; font-size: 18px; color: var(--primary); font-weight: 700; }
        .button-group { display: flex; gap: 10px; margin-top: 20px; flex-wrap: wrap; }
        .invoice-container { background: white; padding: 40px; }
        .invoice-header { text-align: center; border-bottom: 2px solid var(--primary); padding-bottom: 20px; margin-bottom: 30px; }
        .invoice-details { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        @media (max-width:768px) { .invoice-details { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<div class="main-container">

    <?php if ($print_mode && $sale_data): ?>
        
        <div class="invoice-container">
            <div class="invoice-header">
                <h2><i class="fas fa-receipt"></i> MEDICAL STORE INVOICE</h2>
                <p>Professional Medicine Billing System</p>
            </div>
            <div class="invoice-details">
                <div>
                    <p><strong>Invoice #:</strong> INV-<?php echo str_pad($sale_data['id'], 5, '0', STR_PAD_LEFT); ?></p>
                    <p><strong>Date:</strong> <?php echo date('d-m-Y H:i', strtotime($sale_data['sale_date'])); ?></p>
                    <p><strong>Payment:</strong> <?php echo htmlspecialchars($sale_data['payment_method']); ?></p>
                </div>
                <div>
                    <p><strong>Customer:</strong> <?php echo htmlspecialchars($sale_data['customer_name']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($sale_data['customer_phone']); ?></p>
                </div>
            </div>
            <table style="width:100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: var(--primary-light); border-bottom: 2px solid var(--primary);">
                        <th style="padding: 10px; text-align:left;">Medicine</th>
                        <th style="padding: 10px; text-align:center;">Qty</th>
                        <th style="padding: 10px; text-align:right;">Price</th>
                        <th style="padding: 10px; text-align:right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $items_query = "SELECT si.*, m.name FROM sale_items si JOIN medicines m ON si.medicine_id = m.id WHERE si.sale_id = " . $sale_data['id'];
                        $items_result = mysqli_query($conn, $items_query);
                        while ($item = mysqli_fetch_assoc($items_result)) {
                            echo "<tr style='border-bottom:1px solid #ddd;'>";
                            echo "<td style='padding:8px;'>" . htmlspecialchars($item['name']) . "</td>";
                            echo "<td style='padding:8px; text-align:center;'>" . $item['quantity'] . "</td>";
                            echo "<td style='padding:8px; text-align:right;'>Rs. " . number_format($item['price'],2) . "</td>";
                            echo "<td style='padding:8px; text-align:right;'>Rs. " . number_format($item['total'],2) . "</td>";
                            echo "</tr>";
                        }
                    ?>
                </tbody>
            </table>
            <div class="invoice-totals" style="text-align:right; margin-top:20px;">
                <p><strong>Subtotal:</strong> Rs. <?php echo number_format($sale_data['subtotal'],2); ?></p>
                <?php if($sale_data['discount'] > 0): ?>
                    <p><strong>Discount:</strong> - Rs. <?php echo number_format($sale_data['discount'],2); ?></p>
                <?php endif; ?>
                <p style="font-size:18px;"><strong>Grand Total:</strong> Rs. <?php echo number_format($sale_data['grand_total'],2); ?></p>
            </div>
            <div style="text-align:center; margin-top:40px; padding-top:20px; border-top:1px solid #ddd; font-size:12px;">
                <p>Thank you for your purchase! 🙏</p>
            </div>
            <div class="button-group no-print">
                <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Print</button>
                <a href="create_bill.php" class="btn btn-secondary">New Bill</a>
            </div>
        </div>

    <?php else: ?>
        
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <div class="page-header no-print">
            <h1><i class="fas fa-receipt"></i> Create Bill</h1>
            <p>Fill customer details and add medicines</p>
        </div>

        <form method="POST" action="create_bill.php" id="billForm">
            <div class="card">
                <div class="card-header"><h5><i class="fas fa-user"></i> Customer Info</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Customer Name *</label>
                            <input type="text" name="customer_name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="customer_phone" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5><i class="fas fa-pills"></i> Bill Items</h5></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="billTable">
                            <thead>
                                <tr><th>Medicine</th><th>Qty</th><th>Price</th><th>Total</th><th>Action</th></tr>
                            </thead>
                            <tbody id="billItems">
                                <tr class="bill-row">
                                    <td>
                                        <select name="medicine_id[]" class="form-select medicine-select" onchange="updatePrice(this)" required>
                                            <option value="">-- Select Medicine --</option>
                                            <?php foreach($medicines as $med): ?>
                                                <option value="<?= $med['id'] ?>" data-price="<?= $med['price'] ?>"><?= htmlspecialchars($med['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td><input type="number" name="quantity[]" class="form-control quantity" value="1" min="1" onchange="calculateTotal(this)"></td>
                                    <td><input type="text" class="form-control price" readonly></td>
                                    <td><input type="text" class="form-control row-total" readonly></td>
                                    <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fas fa-trash"></i></button></td>
                                 </tr>
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-primary" onclick="addRow()"><i class="fas fa-plus"></i> Add Medicine</button>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5><i class="fas fa-calculator"></i> Bill Summary</h5></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="summary-box">
                                <div class="summary-row"><span>Subtotal:</span><span>Rs. <span id="subtotal">0.00</span></span></div>
                                <div class="summary-row"><span>Discount:</span><span>Rs. <span id="discountAmount">0.00</span></span></div>
                                <div class="summary-row"><span>Grand Total:</span><span>Rs. <span id="grandTotal">0.00</span></span></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            
                            <label class="form-label">Select Discount</label>
                            <select name="discount_id" id="discountSelect" class="form-select" onchange="applyDiscountFromTable()">
                                <option value="0">-- No Discount --</option>
                                <?php foreach($discounts as $d): ?>
                                    <option value="<?= $d['id'] ?>" data-type="<?= $d['type'] ?>" data-value="<?= $d['value'] ?>">
                                        <?= htmlspecialchars($d['name']) ?> 
                                        (<?= $d['type'] == 'percentage' ? $d['value'] . '%' : 'Rs. ' . number_format($d['value'],2) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            
                            <label class="form-label mt-3">Payment Method</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="">-- Select --</option>
                                <option value="Cash">💵 Cash</option>
                                <option value="Easypaisa">📱 Easypaisa</option>
                                <option value="JazzCash">📱 JazzCash</option>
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
                <button type="submit" name="generate_bill" class="btn btn-success"><i class="fas fa-save"></i> Generate Bill</button>
                <button type="reset" class="btn btn-secondary"><i class="fas fa-undo"></i> Reset</button>
                <a href="../admin/manage_bills.php" class="btn btn-secondary"><i class="fas fa-times"></i> Close</a>
            </div>
        </form>
    <?php endif; ?>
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
        let type = selectedOption.getAttribute('data-type');
        let value = parseFloat(selectedOption.getAttribute('data-value')) || 0;
        if (type === 'percentage') {
            discountPercent = value;
            discountAmount = (subtotal * discountPercent) / 100;
        } else if (type === 'fixed') {
            discountAmount = value;
            discountPercent = (subtotal > 0) ? (discountAmount / subtotal) * 100 : 0;
        } else {
            discountPercent = 0;
            discountAmount = 0;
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
        clone.querySelector('.price').value = '0';
        clone.querySelector('.row-total').value = '0';
        tbody.appendChild(clone);
        calculateSummary();
    }
    function removeRow(btn) {
        let rows = document.querySelectorAll('.bill-row');
        if(rows.length > 1) btn.closest('tr').remove();
        else alert('At least one medicine required!');
        calculateSummary();
    }
    document.getElementById('billForm').addEventListener('submit', function(e) {
        let valid = false;
        document.querySelectorAll('.medicine-select').forEach(sel => { if(sel.value) valid = true; });
        if(!valid) { e.preventDefault(); alert('Please select at least one medicine!'); }
    });
    window.addEventListener('load', function() {
        calculateSummary();
    });
</script>
</body>
</html>

