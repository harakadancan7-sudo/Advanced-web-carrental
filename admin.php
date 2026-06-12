<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Section</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #0f172a;
            color: #e5e7eb;
        }
        .wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .panel {
            background: #111827;
            border: 1px solid #243244;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-top: 20px;
        }
        .card {
            background: #1f2937;
            border-radius: 14px;
            padding: 20px;
        }
        a {
            display: inline-block;
            margin-top: 12px;
            color: #ffffff;
            text-decoration: none;
            background: #2563eb;
            padding: 10px 14px;
            border-radius: 8px;
        }
        .logout {
            background: #dc2626;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="panel">
            <h1>Admin Section</h1>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'admin'); ?>. Manage the rental system here.</p>

            <div class="cards">
                <div class="card">
                    <h2>Add Car</h2>
                    <p>Create a new car listing for the fleet.</p>
                    <a href="add car.php">Open</a>
                </div>
                <div class="card">
                    <h2>Create Admin</h2>
                    <p>Create new admin accounts from the protected admin area.</p>
                    <a href="create_admin.php">Open</a>
                </div>
                <div class="card">
                    <h2>View Cars</h2>
                    <p>See all cars and their current status.</p>
                    <a href="view car.php">Open</a>
                </div>
                <div class="card">
                    <h2>Logout</h2>
                    <p>End the admin session safely.</p>
                    <a class="logout" href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>