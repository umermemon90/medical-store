<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary:   #0a8585;
            --primary-light: #e0f2f2;
            --primary-dark:  #0d5c75;
            --sidebar-w: 260px;
            --sidebar-w-sm: 70px;
            --text-main: #1a2b2b;
            --text-muted: #6b7b7b;
            --border: rgba(0,0,0,0.08);
            --bg-page: #f4f8f8;
            --bg-sidebar: #ffffff;
            --transition: 0.25s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-page);
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        
        .sidebar {
            width: var(--sidebar-w);
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            transition: width var(--transition);
            z-index: 100;
            overflow-y: auto;
        }

        
        .logo-area {
            padding: 15px 5px;
            text-align: center;
            border-bottom: 1px solid var(--border);
        }

        .logo-img {
            width: 190px;
            max-width: 75%;
            height: auto;
            display: block;
            margin: auto;
        }
        
        .nav-menu {
            padding: 10px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-muted);
            padding: 12px 14px;
            margin-bottom: 8px;
            border-radius: 10px;
            transition: 0.3s;
            font-size: 14px;
            font-weight: 500;
        }

        .nav-icon {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            background: #f1f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .nav-icon i {
            color: var(--text-muted);
        }

        .nav-item:hover,
        .nav-item.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .nav-item.active .nav-icon {
            background: var(--primary);
        }

        .nav-item.active .nav-icon i {
            color: #fff;
        }

        
        @media(max-width: 768px) and (min-width: 421px) {
            .sidebar {
                width: 80px;
            }

            .logo-img {
                width: 45px;
            }

            .nav-item span {
                display: none;
            }

            .nav-item {
                justify-content: center;
                padding: 10px;
            }
        }

        
        @media(max-width: 420px) {
            .sidebar {
                position: fixed;
                top: auto;
                bottom: 0; 
                left: 0;
                width: 100% !important;
                height: 60px !important; 
                flex-direction: row !important;
                border-right: none;
                border-top: 1px solid var(--border);
                box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
                overflow: hidden;
            }

            .logo-area {
                display: none !important; 
            }

            .nav-menu {
                display: flex !important;
                flex-direction: row !important;
                width: 100% !important;
                justify-content: space-around !important;
                padding: 0 !important;
                margin: 0 !important;
                align-items: center;
                height: 100%;
                overflow-x: auto; 
                white-space: nowrap;
            }

            .nav-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 2px !important;
                margin-bottom: 0 !important;
                padding: 5px 10px !important;
                border-radius: 0 !important;
                flex: 1;
                height: 100%;
            }

            .nav-item span {
                display: block !important;
                font-size: 10px !important; 
                font-weight: 600;
            }

            .nav-icon {
                width: 28px !important;
                height: 28px !important;
                background: transparent !important; 
            }
            
            .nav-icon i {
                font-size: 16px !important;
            }

            .nav-item.active {
                background: transparent !important;
                color: var(--primary) !important;
            }
            
            .nav-item.active .nav-icon i {
                color: var(--primary) !important;
            }

            
            .nav-menu::-webkit-scrollbar {
                display: none;
            }
        }

        @media print {
            .sidebar {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar" id="sidebar">

        <div class="logo-area">
            <img src="../assets/images/medicalls.png" alt="MediAdmin Logo" class="logo-img">
        </div>

        <nav class="nav-menu">
            <a href="admin_dashbaord.php" class="nav-item active">
                <div class="nav-icon">
                    <i class="fas fa-tachometer-alt"></i>
                </div>
                <span>Dashboard</span>
            </a>

            <a href="add_medicine.php" class="nav-item">
                <div class="nav-icon">
                    <i class="fas fa-plus-circle"></i>
                </div>
                <span>Add Medicine</span>
            </a>

            <a href="edit_medicine.php" class="nav-item">
                <div class="nav-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <span>Edit Medicine</span>
            </a>

            <a href="view_medicine.php" class="nav-item">
                <div class="nav-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <span>View Medicine</span>
            </a>

            <a href="../billing/create_bill.php" class="nav-item">
                <div class="nav-icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <span>Create Bills</span>
            </a>

            <a href="manage_bills.php" class="nav-item">
                <div class="nav-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <span>Manage Bills</span>
            </a>

            <a href="../index.php" class="nav-item">
                <div class="nav-icon">
                    <i class="fas fa-home"></i>
                </div>
                <span>Home</span>
            </a>
        </nav>
    </aside>

</body>
</html>

