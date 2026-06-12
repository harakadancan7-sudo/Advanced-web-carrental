<?php
include "db_connect.php";

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM cars WHERE car_id=$id");
$row = $result->fetch_assoc();

$message = '';

if(isset($_POST['update'])){

    $car_name = $_POST['car_name'];
    $model = $_POST['model'];
    $reg_no = $_POST['registration_no'];
    $price = $_POST['rental_price'];
    $status = $_POST['status'];
    $image_path = $row['image_path'] ?? null;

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
        $sql = "UPDATE cars SET 
        car_name='$car_name',
        model='$model',
        registration_no='$reg_no',
        rental_price='$price',
        status='$status',
        image_path=" . ($image_path === null ? "NULL" : "'" . $conn->real_escape_string($image_path) . "'") . "
        WHERE car_id=$id";

        if($conn->query($sql)){
            $message = "Car updated successfully";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Car</title>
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
    .preview {
        width: 160px;
        height: 110px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        margin: 8px 0 4px;
        background: #f1f5f9;
    }
    input[type="submit"] {
        margin-top: 20px;
        padding: 12px 16px;
        border: 0;
        border-radius: 8px;
        background: #0f766e;
        color: #ffffff;
        cursor: pointer;
    }
    .message {
        margin-bottom: 16px;
        padding: 10px 12px;
        border-radius: 8px;
        background: #ecfdf5;
        color: #047857;
    }
</style>
</head>
<body>
<div class="wrap">
<div class="panel">
<h2>Edit Car</h2>

<?php if ($message !== ''): ?>
    <div class="message"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<?php if (!empty($row['image_path'])): ?>
    <img class="preview" src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="Current car image">
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

Car Name:
<input type="text" name="car_name" value="<?php echo $row['car_name']; ?>"><br><br>

Model:
<input type="text" name="model" value="<?php echo $row['model']; ?>"><br><br>

Registration:
<input type="text" name="registration_no" value="<?php echo $row['registration_no']; ?>"><br><br>

Price:
<input type="number" name="rental_price" value="<?php echo $row['rental_price']; ?>"><br><br>

Status:
<input type="text" name="status" value="<?php echo $row['status']; ?>"><br><br>

Car Image:
<input type="file" name="car_image" accept="image/*"><br><br>

<input type="submit" name="update" value="Update Car">

</form>
</div>
</div>
</body>
</html>