<?php
session_start();
include '../config/dp.php';  

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request. No bill ID provided.");
}

$sale_id = intval($_GET['id']);

$sale_query = "SELECT * FROM sales WHERE id = $sale_id";
$sale_result = mysqli_query($conn, $sale_query);

if (!$sale_result || mysqli_num_rows($sale_result) == 0) {
    die("Bill not found.");
}

$sale = mysqli_fetch_assoc($sale_result);

$items_query = "SELECT si.*, m.name 
                FROM sale_items si 
                JOIN medicines m ON si.medicine_id = m.id 
                WHERE si.sale_id = $sale_id";
$items_result = mysqli_query($conn, $items_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo str_pad($sale['id'], 5, '0', STR_PAD_LEFT); ?></title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f2f2f2;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 30px;
    }

    .invoice-container {
        max-width: 800px;
        width: 100%;
        background: white;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        padding: 30px 40px;
    }

    
    .invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 3px solid #0a8585;
        padding-bottom: 20px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .logo-area {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .logo-area img {
        max-height: 70px;
        width: auto;
    }

    .store-title h2 {
        color: #0a8585;
        margin-bottom: 5px;
    }

    .store-title p {
        color: #666;
        font-size: 13px;
    }

    .invoice-title {
        text-align: right;
    }

    .invoice-title h3 {
        color: #0a8585;
        font-weight: bold;
    }

    
    .details {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        font-size: 14px;
    }

    .details p {
        margin: 5px 0;
    }

    
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
    }

    th,
    td {
        border-bottom: 1px solid #ddd;
        padding: 12px 8px;
        text-align: left;
    }

    th {
        background-color: #e0f2f2;
        color: #0a8585;
        font-weight: 600;
    }

    td:last-child,
    th:last-child {
        text-align: right;
    }

    td:nth-child(2),
    th:nth-child(2) {
        text-align: center;
    }

    td:nth-child(3),
    th:nth-child(3) {
        text-align: right;
    }

    
    .totals {
        text-align: right;
        margin-top: 20px;
        border-top: 2px solid #eee;
        padding-top: 20px;
        font-size: 16px;
    }

    .totals p {
        margin: 6px 0;
    }

    .grand-total {
        font-size: 20px;
        font-weight: bold;
        color: #0a8585;
    }

    
    .print-footer {
        margin-top: 30px;
        text-align: center;
        font-size: 12px;
        color: #aaa;
    }

    @media print {
        body {
            background: white;
            padding: 0;
            margin: 0;
        }

        .invoice-container {
            box-shadow: none;
            padding: 15px;
        }

        .no-print {
            display: none;
        }

        .details {
            background: none;
            border: 1px solid #ccc;
        }
    }

    .print-button {
        text-align: center;
        margin-top: 30px;
    }

    .btn-print {
        background-color: #0a8585;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
    }

    .btn-print:hover {
        background-color: #0d5c75;
    }
    </style>
</head>

<body>
    <div class="invoice-container">
        
        <div class="invoice-header">
            <div class="logo-area">
                
                <img src="../assets/images/medicalls.png" alt="Medical Store Logo"
                    onerror="this.src='https://via.placeholder.com/70x70?text=Logo'">
                <div class="store-title">
                    <h2>MEDICAL STORE</h2>
                    <p>Your Health Partner</p>
                </div>
            </div>
            <div class="invoice-title">
                <h3>TAX INVOICE</h3>
                <p><strong>Invoice #:</strong> INV-<?php echo str_pad($sale['id'], 5, '0', STR_PAD_LEFT); ?></p>
                <p><strong>Date:</strong> <?php echo date('d-m-Y h:i A', strtotime($sale['sale_date'])); ?></p>
            </div>
        </div>

        
        <div class="details">
            <div>
                <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($sale['customer_name']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($sale['customer_phone']); ?></p>
            </div>
            <div>
                <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($sale['payment_method']); ?></p>
                <p><strong>Bill No:</strong> <?php echo $sale['id']; ?></p>
            </div>
        </div>

        
        <table>
            <thead>
                <tr>
                    <th>Medicine Name</th>
                    <th>Qty</th>
                    <th>Unit Price (Rs.)</th>
                    <th>Total (Rs.)</th>
                  
                </tr>
            </thead>
            <tbody>
                <?php
            if (mysqli_num_rows($items_result) > 0) {
                while ($item = mysqli_fetch_assoc($items_result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($item['name']) . "</td>";
                    echo "<td>" . $item['quantity'] . "</td>";
                    echo "<td>" . number_format($item['price'], 2) . "</td>";
                    echo "<td>" . number_format($item['total'], 2) . "</td>";
                   
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No items found</td></tr>";
            }
            ?>
            </tbody>
        </table>

        
        <div class="totals">
            <p>Subtotal: Rs. <?php echo number_format($sale['subtotal'], 2); ?></p>
            <?php if ($sale['discount'] > 0): ?>
            <p>Discount: - Rs. <?php echo number_format($sale['discount'], 2); ?></p>
            <?php endif; ?>
            <p class="grand-total">Grand Total: Rs. <?php echo number_format($sale['grand_total'], 2); ?></p>
        </div>

        
        <div class="print-footer">
            This is a computer generated invoice.
        </div>

        
        <div class="print-button no-print">
            <button class="btn-print" onclick="window.print();">🖨️ Print Invoice</button>
            <button class="btn-print" onclick="window.location.href='../admin/manage_bills.php';"
                style="background-color: #6c757d;">✖ Close</button>
        </div>
    </div>
</body>

</html>

