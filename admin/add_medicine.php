<?php
session_start();
include '../config/dp.php';

if (isset($_POST['add_medicine'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']);
    $company = mysqli_real_escape_string($conn, $_POST['company']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $allowed_types = ['image/png', 'image/jpg', 'image/jpeg', 'image/gif', 'image/webp'];
    if (!in_array($_FILES['image']['type'], $allowed_types)) {
        echo "<script>alert('Only PNG, JPG, JPEG, WEBP and GIF images are allowed.'); window.history.back();</script>";
        exit;
    }

    $image_name = time() . '_' . $_FILES['image']['name'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../assets/images/' . $image_name;

    if (move_uploaded_file($image_tmp_name, $image_folder)) {

        $insert_query = "INSERT INTO medicines (`name`, `category`, `price`, `stock`, `expiry_date`, `company`, `description`, `image`) 
                         VALUES ('$name', '$category', '$price', '$stock', '$expiry_date', '$company', '$description', '$image_name')";

        if (mysqli_query($conn, $insert_query)) {
            echo "<script>alert('Medicine added successfully!'); window.location.href='add_medicine.php';</script>";
        } else {
            echo "<script>alert('Database Error: Unable to save record.');</script>";
        }
    } else {
        echo "<script>alert('Failed to upload image. Please check folder permissions.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Add Medicine | Pharmacy</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/add_medicine.css">

</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="ms-main-wrapper">
        <div class="ms-container">
            <div class="ms-form-card">

                <h3 class="ms-title">
                    <i class="fa-solid fa-pills"></i> Add Medicine
                </h3>

                <form action="add_medicine.php" method="POST" enctype="multipart/form-data">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="ms-label">
                                <i class="fa-solid fa-capsules"></i> Medicine Name
                            </label>
                            <input type="text" name="name" class="form-control" required
                                placeholder="e.g., Paracetamol">
                        </div>

                        <div class="col-md-6">
                            <label class="ms-label">
                                <i class="fa-solid fa-list"></i> Category
                            </label>
                            <input type="text" name="category" class="form-control" required
                                placeholder="e.g., Tablet / Syrup">
                        </div>

                        <div class="col-md-6">
                            <label class="ms-label">
                                <i class="fa-solid fa-sack-dollar"></i> Price (Rs.)
                            </label>
                            <input type="number" step="0.01" name="price" class="form-control" required
                                placeholder="0.00">
                        </div>

                        <div class="col-md-6">
                            <label class="ms-label">
                                <i class="fa-solid fa-boxes-stacked"></i> Stock Quantity
                            </label>
                            <input type="text" name="stock" class="form-control" required placeholder="0">
                        </div>

                        <div class="col-md-6">
                            <label class="ms-label">
                                <i class="fa-solid fa-calendar-days"></i> Expiry Date
                            </label>
                            <input type="date" name="expiry_date" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="ms-label">
                                <i class="fa-solid fa-building"></i> Company Manufacturer
                            </label>
                            <input type="text" name="company" class="form-control" placeholder="e.g., GSK, Pfizer">
                        </div>

                        <div class="col-12">
                            <label class="ms-label">
                                <i class="fa-solid fa-image"></i> Medicine Image
                            </label>
                            <input type="file" name="image" class="form-control" required>
                        </div>

                        <div class="col-12">
                            <label class="ms-label">
                                <i class="fa-solid fa-note-sticky"></i> Description & Usage Notes
                            </label>
                            <textarea name="description" class="form-control" rows="3"
                                placeholder="Add composition or dosage guide..."></textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button class="ms-btn" type="submit" name="add_medicine">
                                <i class="fa-solid fa-plus me-1"></i> Save Medicine to Stock
                            </button>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
