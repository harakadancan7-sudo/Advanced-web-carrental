<?php
session_start();
require_once 'db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$username = trim($_POST['username'] ?? '');
	$password = trim($_POST['password'] ?? '');

	$stmt = $conn->prepare('SELECT username, password, role FROM users WHERE username = ? LIMIT 1');
	$stmt->bind_param('s', $username);
	$stmt->execute();
	$result = $stmt->get_result();
	$user = $result->fetch_assoc();
	$stmt->close();

	if ($user && hash('sha256', $password) === $user['password']) {
		$_SESSION['logged_in'] = true;
		$_SESSION['role'] = $user['role'];
		$_SESSION['username'] = $user['username'];

		header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'user.php'));
		exit;
	}

	$error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login</title>
	<style>
		body {
			font-family: Arial, sans-serif;
			margin: 0;
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			background: linear-gradient(135deg, #0f172a, #1d4ed8);
			color: #111827;
		}
		.login-box {
			width: 100%;
			max-width: 420px;
			background: #ffffff;
			border-radius: 18px;
			padding: 32px;
			box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
		}
		h1 {
			margin-top: 0;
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
		button {
			width: 100%;
			margin-top: 20px;
			padding: 12px;
			border: 0;
			border-radius: 8px;
			background: #2563eb;
			color: #ffffff;
			font-size: 16px;
			cursor: pointer;
		}
		.error {
			background: #fee2e2;
			color: #991b1b;
			padding: 10px 12px;
			border-radius: 8px;
			margin-bottom: 16px;
		}
		.hint {
			margin-top: 16px;
			font-size: 14px;
			color: #4b5563;
		}
	</style>
</head>
<body>
	<div class="login-box">
		<h1>Login</h1>
		<p>Please sign in to continue.</p>

		<?php if ($error !== ''): ?>
			<div class="error"><?php echo $error; ?></div>
		<?php endif; ?>

		<form method="POST">
			<label for="username">Username</label>
			<input type="text" id="username" name="username" required>

			<label for="password">Password</label>
			<input type="password" id="password" name="password" required>

			<button type="submit">Login</button>
		</form>

		<div class="hint">No demo account is built in. Register a real user first.</div>
		<div class="hint"><a href="register.php">Create a new account</a></div>
	</div>
</body>
</html>