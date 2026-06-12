<?php
include "db connect.php";

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$message = '';

if(isset($_POST['submit'])){

    $car_name = $_POST['car_name'];
    $model = $_POST['model'];
    $reg_no = $_POST['registration_no'];
    $price = $_POST['rental_price'];
    $status = $_POST['status'];
    $image_path = null;

    if (isset($_FILES['car_image']) && $_FILES['car_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/cars/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = basename($_FILES['car_image']['name']);
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($fileExtension, $allowedExtensions, true)) {
            $newFileName = uniqid('car_', true) . '.' . $fileExtension;
            $destination = $uploadDir . $newFileName;

            if (move_uploaded_file($_FILES['car_image']['tmp_name'], $destination)) {
                $image_path = $destination;
            } else {
                $message = 'Image upload failed.';
            }
        } else {
            $message = 'Only JPG, JPEG, PNG, GIF, and WEBP images are allowed.';
        }
    }

    if ($message === '') {
        $sql = "INSERT INTO cars (car_name, model, registration_no, rental_price, status, image_path)
                VALUES ('$car_name', '$model', '$reg_no', '$price', '$status', " . ($image_path === null ? "NULL" : "'" . $conn->real_escape_string($image_path) . "'") . ")";

        if($conn->query($sql) === TRUE){
            $message = "Car Added Successfully!";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add New Car</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        background: #f8fafc;
        color: #0f172a;
    }
    .wrap {
        max-width: 760px;
        margin: 0 auto;
        padding: 32px 20px;
    }
    .panel {
        background: #ffffff;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    }
    label {
        display: block;
        margin: 14px 0 6px;
        font-weight: bold;
    }
    input {
        width: 100%;
        padding: 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        box-sizing: border-box;
    }
    button, input[type="submit"] {
        margin-top: 20px;
        padding: 12px 16px;
        border: 0;
        border-radius: 8px;
        background: #1d4ed8;
        color: #ffffff;
        cursor: pointer;
    }
    .message {
        margin-bottom: 16px;
        padding: 10px 12px;
        border-radius: 8px;
        background: #eff6ff;
        color: #1d4ed8;
    }
</style>
</head>
<body>
<div class="wrap">
<div class="panel">
<h2>Add New Car</h2>

<?php if ($message !== ''): ?>
    <div class="message"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

Car Name:<br>
<input type="text" name="car_name" required><br><br>

Model:<br>
<input type="text" name="model" required><br><br>

Registration Number:<br>
<input type="text" name="registration_no" required><br><br>

Rental Price:<br>
<input type="number" name="rental_price" required><br><br>

Status:<br>
<input type="text" name="status" value="Available" required><br><br>

Car Image:<br>
<input type="file" name="car_image" accept="image/*"><br><br>

<input type="submit" name="submit" value="Add Car">

</form>
</div>
</div>
</body>
</html>