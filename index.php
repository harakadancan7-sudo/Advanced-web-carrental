<?php
session_start();
$role = $_SESSION['role'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Car Rental System</title>
	<style>
		body {
			font-family: Arial, sans-serif;
			margin: 0;
			background: #f4f7fb;
			color: #1f2937;
		}
		.container {
			max-width: 960px;
			margin: 0 auto;
			padding: 48px 20px;
		}
		.hero, .login-section {
			background: #ffffff;
			border-radius: 16px;
			padding: 32px;
			box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
			margin-bottom: 24px;
		}
		.grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
			gap: 16px;
		}
		.hero h1, .login-section h2 {
			margin-top: 0;
		}
		.login-card {
			padding: 24px;
			border: 1px solid #e5e7eb;
			border-radius: 12px;
			background: #f9fafb;
		}
		.login-card a {
			display: inline-block;
			margin-top: 12px;
			padding: 12px 18px;
			background: #2563eb;
			color: #ffffff;
			text-decoration: none;
			border-radius: 8px;
		}
		.status {
			display: inline-block;
			padding: 8px 12px;
			border-radius: 999px;
			background: <?php echo $role !== '' ? '#dcfce7' : '#fee2e2'; ?>;
			color: <?php echo $role !== '' ? '#166534' : '#991b1b'; ?>;
			font-size: 14px;
			margin-top: 12px;
		}
		.small-link {
			background: #111827;
		}
	</style>
</head>
<body>
	<div class="container">
		<section class="hero">
			<h1>HELLO WORLD WELCOME TO CAR RENTAL MANAGEMENT SYSTEM</h1>
			<p>Choose the section that matches your access level.</p>
			<div class="status"><?php echo $role !== '' ? 'Logged in as ' . htmlspecialchars($role) : 'You are not logged in yet.'; ?></div>
		</section>

		<section class="login-section">
			<h2>Sections</h2>
			<div class="grid">
				<div class="login-card">
					<h3>Admin Section</h3>
					<p>Manage cars, edit records, and remove listings.</p>
					<a href="admin.php">Open Admin Section</a>
				</div>
				<div class="login-card">
					<h3>User Section</h3>
					<p>Browse available cars and view system details.</p>
					<a href="user.php">Open User Section</a>
				</div>
				<div class="login-card">
					<h3>Account Access</h3>
					<p>Sign in with a real account or create a new one.</p>
					<a class="small-link" href="login.php">Go to Login</a>
					<a href="register.php">Register</a>
				</div>
			</div>
		</section>
	</div>
</body>
</html>