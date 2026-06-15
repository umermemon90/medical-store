# Medical Store Billing System - Setup Instructions

## Database Setup

To automatically create the required database tables, follow these steps:

### Step 1: Run the Database Setup Script
1. Open your browser and navigate to:
   ```
   http://localhost/medical%20store/databaseconnect/setup.php
   ```

2. The script will:
   - Create the `sales` table (if it doesn't exist)
   - Create the `sale_items` table (if it doesn't exist)
   - Verify your `medicines` table has all required columns

3. You should see green checkmarks ✓ confirming successful setup.

## Database Tables Created

### sales Table
```sql
CREATE TABLE `sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `subtotal` decimal(10, 2) NOT NULL,
  `discount` decimal(10, 2) DEFAULT 0,
  `grand_total` decimal(10, 2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `sale_date` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### sale_items Table
```sql
CREATE TABLE `sale_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sale_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10, 2) NOT NULL,
  `total` decimal(10, 2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_id` (`sale_id`),
  KEY `medicine_id` (`medicine_id`),
  FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

## Using the Billing System

### Access the Billing Page
Navigate to: `http://localhost/medical%20store/billing/create_bill.php`

### Features:
1. **Customer Information** - Enter customer name and phone
2. **Medicine Selection** - Dropdown fetches medicines from your database
3. **Dynamic Calculations** - Automatically calculates row totals and grand total
4. **Discount Management** - Apply percentage-based discount
5. **Payment Methods** - Cash, Easypaisa, or JazzCash
6. **Generate Bill** - Saves to database and generates printable invoice
7. **Stock Management** - Automatically reduces medicine stock after billing

### Workflow:
1. Enter customer name and phone
2. Select medicine from dropdown (price auto-fills)
3. Enter quantity
4. Click "Add Medicine" to add more items
5. Apply discount percentage if needed
6. Select payment method
7. Click "Generate Bill"
8. Review and print the invoice

## File Structure

```
billing/
├── create_bill.php          # Main billing system
└── print_bill.php           # Optional: Separate print page

databaseconnect/
└── setup.php                # Database table creation script
```

## Color Theme
- Primary Color: #0a8585
- Primary Dark: #0d5c75
- Background: #f4f8f8

## Important Notes
- Ensure your medicines table has the `price` and `stock` columns
- Only medicines with stock > 0 will appear in the dropdown
- Stock is automatically reduced after successful billing
- All bills are saved in the database for future reference
- Invoices can be printed using the browser's print function

## Troubleshooting

### Issue: "No medicines available"
- **Solution:** Make sure your medicines table has entries with stock > 0

### Issue: Invoice shows wrong data
- **Solution:** Run the setup.php script again to verify tables

### Issue: Stock not updating
- **Solution:** Verify the `stock` column exists in medicines table and has proper permissions

## Support
For issues, check:
1. Database connection in `databaseconnect/dp.php`
2. Table structure using `setup.php`
3. Browser console for JavaScript errors
