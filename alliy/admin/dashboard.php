<?php
/**
 * Admin Dashboard
 */
session_start();
include '../config/db_config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

// Get statistics
$news_count = $conn->query("SELECT COUNT(*) as count FROM news")->fetch_assoc()['count'];
$admissions_count = $conn->query("SELECT COUNT(*) as count FROM admissions")->fetch_assoc()['count'];
$staff_count = $conn->query("SELECT COUNT(*) as count FROM staff")->fetch_assoc()['count'];
$events_count = $conn->query("SELECT COUNT(*) as count FROM events")->fetch_assoc()['count'];
$contact_count = $conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'")->fetch_assoc()['count'];

// Recent applications
$recent_sql = "SELECT * FROM admissions ORDER BY application_date DESC LIMIT 5";
$recent_result = $conn->query($recent_sql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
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
        .admin-container {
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
            font-size: 1.3rem;
            border-bottom: 2px solid #667eea;
            padding-bottom: 15px;
        }
        .sidebar ul {
            list-style: none;
        }
        .sidebar li {
            margin-bottom: 10px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background-color: #667eea;
        }
        .main-content {
            padding: 30px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .header h1 {
            color: #333;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .btn-logout {
            padding: 10px 20px;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-logout:hover {
            background-color: #c0392b;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
        }
        .stat-card i {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 15px;
        }
        .stat-card h3 {
            color: #333;
            margin: 10px 0;
            font-size: 2rem;
        }
        .stat-card p {
            color: #666;
            font-size: 0.95rem;
        }
        .recent-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .recent-section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.3rem;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th {
            background-color: #f0f0f0;
            padding: 12px;
            text-align: left;
            color: #333;
            font-weight: bold;
        }
        .table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        .table tr:hover {
            background-color: #f9f9f9;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }
        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2><i class="fas fa-cog"></i> Admin</h2>
            <ul>
                <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="users-manage.php"><i class="fas fa-users"></i> Watumiaji</a></li>
                <li><a href="news-manage.php"><i class="fas fa-newspaper"></i> Matangazo</a></li>
                <li><a href="admissions-manage.php"><i class="fas fa-file-alt"></i> Usajili</a></li>
                <li><a href="staff-manage.php"><i class="fas fa-users"></i> Walimu</a></li>
                <li><a href="events-manage.php"><i class="fas fa-calendar"></i> Matukio</a></li>
                <li><a href="gallery-manage.php"><i class="fas fa-images"></i> Picha</a></li>
                <li><a href="contacts.php"><i class="fas fa-envelope"></i> Ujumbe</a></li>
                <li><a href="settings.php"><i class="fas fa-sliders-h"></i> Mipango</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <span><?php echo $_SESSION['admin_name']; ?></span>
                    <a href="../logout.php" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i> Toka
                    </a>
                </div>
            </div>

            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-newspaper"></i>
                    <h3><?php echo $news_count; ?></h3>
                    <p>Matangazo</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-file-alt"></i>
                    <h3><?php echo $admissions_count; ?></h3>
                    <p>Maombi ya Usajili</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3><?php echo $staff_count; ?></h3>
                    <p>Walimu</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-calendar"></i>
                    <h3><?php echo $events_count; ?></h3>
                    <p>Matukio</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-envelope"></i>
                    <h3><?php echo $contact_count; ?></h3>
                    <p>Ujumbe Mpya</p>
                </div>
            </div>

            <!-- Recent Applications -->
            <div class="recent-section">
                <h2>Maombi ya Usajili Yanayokuja</h2>
                <?php if ($recent_result->num_rows > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Jina</th>
                                <th>Simu</th>
                                <th>Kiwango</th>
                                <th>Tarehe</th>
                                <th>Hali</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($app = $recent_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($app['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($app['grade']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($app['application_date'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $app['status']; ?>">
                                            <?php 
                                            $status_text = [
                                                'pending' => 'Inasubiri',
                                                'approved' => 'Imeidhinika',
                                                'rejected' => 'Imekataliwa'
                                            ];
                                            echo $status_text[$app['status']] ?? $app['status'];
                                            ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Hakuna maombi ya usajili.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
