<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Section</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: linear-gradient(135deg, #eff6ff, #e0f2fe);
            color: #0f172a;
        }
        .wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .panel {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 20px 45px rgba(37, 99, 235, 0.12);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
            margin-top: 20px;
        }
        .card {
            background: #ffffff;
            border-radius: 14px;
            padding: 20px;
            border: 1px solid #dbeafe;
        }
        a {
            display: inline-block;
            margin-top: 12px;
            color: #ffffff;
            text-decoration: none;
            background: #0f766e;
            padding: 10px 14px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="panel">
            <h1>User Section</h1>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'user'); ?>. Browse available cars here.</p>

            <div class="grid">
                <div class="card">
                    <h2>View Cars</h2>
                    <p>See the current fleet and availability.</p>
                    <a href="view car.php">Browse Cars</a>
                </div>
                <div class="card">
                    <h2>Login</h2>
                    <p>Switch accounts if needed.</p>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>