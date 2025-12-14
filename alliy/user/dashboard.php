<?php
/**
 * User Dashboard
 */
session_start();
include '../config/db_config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user info
$user_result = $conn->query("SELECT * FROM users WHERE id = {$_SESSION['user_id']}");
$user = $user_result->fetch_assoc();

// Get user's applications
$applications = $conn->query("SELECT * FROM admissions WHERE email = '{$user['email']}' ORDER BY created_at DESC LIMIT 5");

// Get statistics
$app_count = $conn->query("SELECT COUNT(*) as total FROM admissions WHERE email = '{$user['email']}'")->fetch_assoc()['total'];
$approved = $conn->query("SELECT COUNT(*) as total FROM admissions WHERE email = '{$user['email']}' AND status = 'approved'")->fetch_assoc()['total'];
$pending = $conn->query("SELECT COUNT(*) as total FROM admissions WHERE email = '{$user['email']}' AND status = 'pending'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Akaunti Yako</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }
        .container {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
        }
        .sidebar h2 {
            margin-bottom: 30px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        .sidebar a.active {
            background-color: #667eea;
        }
        .sidebar a:hover {
            background-color: #34495e;
        }
        .main-content {
            padding: 30px;
        }
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            color: #333;
        }
        .header-actions a {
            text-decoration: none;
            color: white;
            background-color: #e74c3c;
            padding: 10px 20px;
            border-radius: 5px;
            margin-left: 10px;
        }
        .header-actions a:hover {
            background-color: #c0392b;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .stat-card h3 {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
        }
        .applications-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
        .applications-section h2 {
            color: #333;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table thead {
            background-color: #f5f5f5;
        }
        table th,
        table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table tr:hover {
            background-color: #f9f9f9;
        }
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }
        .status.pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status.approved {
            background-color: #d4edda;
            color: #155724;
        }
        .status.rejected {
            background-color: #f8d7da;
            color: #721c24;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2><i class="fas fa-user"></i> Akaunti Yako</h2>
            <a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="profile.php"><i class="fas fa-user-circle"></i> Wasifu</a>
            <a href="settings.php"><i class="fas fa-cog"></i> Mipango</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Toka</a>
        </div>

        <div class="main-content">
            <div class="header">
                <div>
                    <h1>Karibu, <?php echo htmlspecialchars($user['first_name']); ?>!</h1>
                    <p style="color: #666; font-size: 0.9rem;">Akaunti ya Aljumahtz School</p>
                </div>
                <div class="header-actions">
                    <a href="../admissions.php"><i class="fas fa-plus"></i> Ombi Jipya</a>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Jumla ya Ombi</h3>
                    <div class="stat-number"><?php echo $app_count; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Imethibitishwa</h3>
                    <div class="stat-number" style="color: #27ae60;"><?php echo $approved; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Inangoja</h3>
                    <div class="stat-number" style="color: #f39c12;"><?php echo $pending; ?></div>
                </div>
            </div>

            <div class="applications-section">
                <h2><i class="fas fa-list"></i> Maombi Yako Yote</h2>
                <?php if ($applications->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Jina la Mtoto</th>
                                <th>Daraja</th>
                                <th>Tarehe</th>
                                <th>Hali</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($app = $applications->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($app['child_name']); ?></td>
                                    <td><?php echo htmlspecialchars($app['grade']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($app['created_at'])); ?></td>
                                    <td>
                                        <span class="status <?php echo strtolower($app['status']); ?>">
                                            <?php echo ucfirst($app['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-data">
                        <p><i class="fas fa-inbox"></i></p>
                        <p>Hauna maombi kwa sasa.</p>
                        <a href="../admissions.php" style="color: #667eea; text-decoration: none; font-weight: bold;">Wasilisha ombi jipya →</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
