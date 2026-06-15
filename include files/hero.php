<style>
    .dashboard-section {
        min-height: 70vh;
        display: flex;
        align-items: center;
        background: #f8fafb;
    }

    .dashboard-title {
        font-size: 3rem;
        font-weight: 700;
        color: #0d5c75;
    }

    .dashboard-subtitle {
        color: #6c757d;
        font-size: 1.1rem;
    }

    .dashboard-link {
        text-decoration: none;
    }

    .dashboard-box {
        background: #fff;
        border-radius: 20px;
        padding: 50px 30px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        transition: .3s;
        border: 2px solid transparent;
    }

    .dashboard-box:hover {
        transform: translateY(-10px);
        border-color: #0a8585;
    }

    .dashboard-box i {
        font-size: 4rem;
        color: #0a8585;
        display: block;
        margin-bottom: 20px;
    }

    .dashboard-box h3 {
        color: #0d5c75;
        font-weight: 700;
        margin: 0;
    }

    @media(max-width:768px) {

        .dashboard-title {
            font-size: 2rem;
        }

        .dashboard-box {
            padding: 37px 20px;
            margin: 0 auto;
        }

        .dashboard-box i {
            font-size: 3rem;
        }
    }
</style>

<section class="dashboard-section">
    <div class="container">

        <div class="text-center mb-5">
            <h1 class="dashboard-title">
                Medical Store Dashboard
            </h1>

            <p class="dashboard-subtitle">
                Choose an option to continue
            </p>
        </div>

        <div class="row justify-content-center g-4">

            <div class="col-lg-4 col-md-6">
                <a href="billing/create_bill.php" class="dashboard-link">
                    <div class="dashboard-box">
                        <i class="bi bi-receipt-cutoff"></i>
                        <h3>Create Billing</h3>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6">
                <a href="admin/admin_dashbaord.php" class="dashboard-link">
                    <div class="dashboard-box">
                        <i class="bi bi-speedometer2"></i>
                        <h3>Admin Dashboard</h3>
                    </div>
                </a>
            </div>

        </div>

    </div>
</section>

