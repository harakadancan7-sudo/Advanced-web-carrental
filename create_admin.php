<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please fill out all fields correctly.';
    } else {
        $check = $conn->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
        $check->bind_param('s', $username);
        $check->execute();
        $exists = $check->get_result()->fetch_assoc();
        $check->close();

        if ($exists) {
            $error = 'That username is already taken.';
        } else {
            $hashedPassword = hash('sha256', $password);
            $role = 'admin';
            $insert = $conn->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
            $insert->bind_param('sss', $username, $hashedPassword, $role);

            if ($insert->execute()) {
                $success = 'Admin account created successfully.';
            } else {
                $error = 'Could not create the admin account.';
            }

            $insert->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e1b4b, #7c3aed);
            color: #111827;
        }
        .box {
            width: 100%;
            max-width: 460px;
            background: #ffffff;
            border-radius: 18px;
            padding: 32px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
        }
        h1 { margin-top: 0; }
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
            background: #7c3aed;
            color: #ffffff;
            font-size: 16px;
            cursor: pointer;
        }
        .error, .success {
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 16px;
        }
        .error {
            background: #fee2e2;
            color: #991b1b;
        }
        .success {
            background: #dcfce7;
            color: #166534;
        }
        .hint {
            margin-top: 16px;
            font-size: 14px;
            color: #4b5563;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>Create Admin Account</h1>
        <p>Only existing admins can use this page.</p>

        <?php if ($error !== ''): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Create Admin</button>
        </form>

        <div class="hint"><a href="admin.php">Back to Admin Section</a></div>
    </div>
</body>
</html>