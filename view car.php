<?php
include "db connect.php";

session_start();

if (!isset($_SESSION['role'])) {
	header('Location: login.php');
	exit;
}

$result = $conn->query("SELECT * FROM cars ORDER BY car_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>View Cars</title>
	<style>
		body {
			font-family: Arial, sans-serif;
			margin: 0;
			background: #f8fafc;
			color: #0f172a;
		}
		.wrap {
			max-width: 1200px;
			margin: 0 auto;
			padding: 32px 20px;
		}
		table {
			width: 100%;
			border-collapse: collapse;
			background: #ffffff;
			box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
			overflow: hidden;
		}
		th, td {
			padding: 12px;
			border: 1px solid #e5e7eb;
			text-align: left;
		}
		th {
			background: #1d4ed8;
			color: #ffffff;
		}
		.actions a {
			display: inline-block;
			margin-right: 8px;
			text-decoration: none;
			padding: 8px 12px;
			border-radius: 8px;
			color: #ffffff;
		}
		.edit { background: #0f766e; }
		.delete { background: #dc2626; }
		.back {
			display: inline-block;
			margin-bottom: 16px;
			text-decoration: none;
			padding: 10px 14px;
			background: #111827;
			color: #ffffff;
			border-radius: 8px;
		}
		.car-image {
			width: 120px;
			height: 80px;
			object-fit: cover;
			border-radius: 10px;
			border: 1px solid #dbeafe;
			background: #f8fafc;
		}
	</style>
</head>
<body>
	<div class="wrap">
		<a class="back" href="<?php echo $_SESSION['role'] === 'admin' ? 'admin.php' : 'user.php'; ?>">Back to Section</a>
		<h1>Car List</h1>
		<table>
			<tr>
				<th>ID</th>
				<th>Car Name</th>
				<th>Image</th>
				<th>Model</th>
				<th>Registration No</th>
				<th>Rental Price</th>
				<th>Status</th>
				<th>Actions</th>
			</tr>
			<?php while ($row = $result->fetch_assoc()): ?>
			<tr>
				<td><?php echo htmlspecialchars($row['car_id']); ?></td>
				<td><?php echo htmlspecialchars($row['car_name']); ?></td>
				<td>
					<?php if (!empty($row['image_path'])): ?>
						<img class="car-image" src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['car_name']); ?>">
					<?php else: ?>
						No image
					<?php endif; ?>
				</td>
				<td><?php echo htmlspecialchars($row['model']); ?></td>
				<td><?php echo htmlspecialchars($row['registration_no']); ?></td>
				<td><?php echo htmlspecialchars($row['rental_price']); ?></td>
				<td><?php echo htmlspecialchars($row['status']); ?></td>
				<td class="actions">
					<?php if ($_SESSION['role'] === 'admin'): ?>
						<a class="edit" href="edit car.php?id=<?php echo $row['car_id']; ?>">Edit</a>
						<a class="delete" href="delete car.php?id=<?php echo $row['car_id']; ?>" onclick="return confirm('Are you sure you want to delete this car?')">Delete</a>
					<?php else: ?>
						View Only
					<?php endif; ?>
				</td>
			</tr>
			<?php endwhile; ?>
		</table>
	</div>
</body>
</html>