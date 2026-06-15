<?php
include '../config/dp.php';

$medicine_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($medicine_id === 0) {
    echo "<script>alert('Invalid Medicine ID'); window.location.href='view_medicine.php';</script>";
    exit;
}

$query = "SELECT * FROM medicines WHERE id = $medicine_id";
$result = mysqli_query($conn, $query);
$medicine = mysqli_fetch_assoc($result);

if (!$medicine) {
    echo "<script>alert('Medicine not found'); window.location.href='view_medicine.php';</script>";
    exit;
}

if (isset($_POST['update_medicine'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']);
    $company = mysqli_real_escape_string($conn, $_POST['company']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $image_name = $medicine['image'];

    if ($_FILES['image']['name'] !== '') {
        $allowed_types = ['image/png', 'image/jpg', 'image/jpeg', 'image/gif', 'image/webp'];

        if (!in_array($_FILES['image']['type'], $allowed_types)) {
            echo "<script>alert('Only PNG, JPG, JPEG, GIF, and WebP images are allowed.');</script>";
        } else {

            $image_name = time() . '_' . $_FILES['image']['name'];
            $image_tmp_name = $_FILES['image']['tmp_name'];
            $image_folder = '../assets/images/' . $image_name;

            if (move_uploaded_file($image_tmp_name, $image_folder)) {

                $old_image = '../assets/images/' . $medicine['image'];
                if (file_exists($old_image) && $medicine['image'] !== '') {
                    unlink($old_image);
                }
            } else {
                echo "<script>alert('Failed to upload image.');</script>";
                $image_name = $medicine['image'];
            }
        }
    }

    $update_query = "UPDATE medicines SET 
                     `name` = '$name', 
                     `category` = '$category', 
                     `price` = '$price', 
                     `stock` = '$stock', 
                     `expiry_date` = '$expiry_date', 
                     `company` = '$company', 
                     `description` = '$description', 
                     `image` = '$image_name' 
                     WHERE id = $medicine_id";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Medicine updated successfully!'); window.location.href='view_medicine.php';</script>";
    } else {
        echo "<script>alert('Error updating medicine: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Edit Medicine | Medical Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/edit_medicine.css">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="ms-main-wrapper">
        <div class="ms-container">
            <div class="ms-form-card">

                <h3 class="ms-title">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Medicine Details
                </h3>

                <div class="image-preview-container">
                    <span class="image-preview-label"><i class="fa-regular fa-image"></i> Current Active Image</span>
                    <?php
                    $image_path = '../assets/images/' . $medicine['image'];
                    if (!empty($medicine['image']) && file_exists($image_path)) {
                        echo '<img src="' . htmlspecialchars($image_path) . '" alt="' . htmlspecialchars($medicine['name']) . '">';
                    } else {
                        echo '<img src="https://via.placeholder.com/150?text=No+Image" alt="No Image">';
                    }
                    ?>
                </div>

                <form action="edit_medicine.php?id=<?php echo $medicine_id; ?>" method="POST"
                    enctype="multipart/form-data">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="ms-label">
                                <i class="fa-solid fa-capsules"></i> Medicine Name
                            </label>
                            <input type="text" name="name" class="form-control"
                                value="<?php echo htmlspecialchars($medicine['name']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="ms-label">
                                <i class="fa-solid fa-list"></i> Category
                            </label>
                            <input type="text" name="category" class="form-control"
                                value="<?php echo htmlspecialchars($medicine['category']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="ms-label">
                                <i class="fa-solid fa-sack-dollar"></i> Price (Rs.)
                            </label>
                            <input type="number" step="0.01" name="price" class="form-control"
                                value="<?php echo htmlspecialchars($medicine['price']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="ms-label">
                                <i class="fa-solid fa-boxes-stacked"></i> Stock Level
                            </label>
                            <input type="number" name="stock" class="form-control"
                                value="<?php echo htmlspecialchars($medicine['stock']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="ms-label">
                                <i class="fa-solid fa-calendar-days"></i> Expiry Date
                            </label>
                            <input type="date" name="expiry_date" class="form-control"
                                value="<?php echo htmlspecialchars($medicine['expiry_date']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="ms-label">
                                <i class="fa-solid fa-building"></i> Company / Brand
                            </label>
                            <input type="text" name="company" class="form-control"
                                value="<?php echo htmlspecialchars($medicine['company']); ?>">
                        </div>

                        <div class="col-12">
                            <label class="ms-label">
                                <i class="fa-solid fa-image"></i> Replace Product Image
                            </label>
                            <input type="file" name="image" class="form-control">
                            <small class="text-muted d-block mt-1" style="font-size: 12px;">*Leave completely empty if
                                you wish to retain the current image.</small>
                        </div>

                        <div class="col-12">
                            <label class="ms-label">
                                <i class="fa-solid fa-note-sticky"></i> Description & Dosage Context
                            </label>
                            <textarea name="description" class="form-control"
                                rows="3"><?php echo htmlspecialchars($medicine['description']); ?></textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <div class="button-group">
                                <button class="ms-btn" name="update_medicine" type="submit">
                                    <i class="fa-solid fa-check me-1"></i> Save Updates
                                </button>
                                <a href="view_medicine.php" class="ms-btn-secondary">
                                    <i class="fa-solid fa-xmark me-1"></i> Cancel Changes
                                </a>
                            </div>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
