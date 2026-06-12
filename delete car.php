<?php
include "db connect.php";

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];

$sql = "DELETE FROM cars WHERE car_id=$id";

if($conn->query($sql) === TRUE){
    echo "Car deleted successfully";
} else {
    echo "Error deleting record: " . $conn->error;
}

echo "<br><a href='view car.php'>Back</a>";
?>