<?php
/**
 * System Status & Quick Start
 */

// Get database stats
include 'config/db_config.php';

$users_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$admins_count = $conn->query("SELECT COUNT(*) as count FROM admin_users")->fetch_assoc()['count'];
$admissions_count = $conn->query("SELECT COUNT(*) as count FROM admissions")->fetch_assoc()['count'];
$news_count = $conn->query("SELECT COUNT(*) as count FROM news")->fetch_assoc()['count'];

$tables = $conn->query("SELECT COUNT(TABLE_NAME) as count FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA='aljumahtz_school'")->fetch_assoc()['count'];

$conn->close();

$timestamp = date('Y-m-d H:i:s');
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🚀 System Running - Aljumahtz School</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 40px;
            border-radius: 10px 10px 0 0;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .header h1 {
            color: #27ae60;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .header p {
            color: #666;
            font-size: 1.1rem;
        }
        .status-indicator {
            display: inline-block;
            width: 20px;
            height: 20px;
            background: #27ae60;
            border-radius: 50%;
            margin-right: 10px;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .card h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-icon {
            font-size: 1.5rem;
        }
        .stat-item {
            padding: 12px;
            margin-bottom: 10px;
            background: #f9f9f9;
            border-left: 4px solid #667eea;
            border-radius: 3px;
        }
        .stat-item strong {
            color: #667eea;
        }
        .stat-item span {
            float: right;
            font-weight: bold;
            color: #333;
        }
        .action-buttons {
            display: grid;
            gap: 10px;
        }
        .btn {
            display: block;
            padding: 12px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #5568d3;
        }
        .btn-primary {
            background: #27ae60;
        }
        .btn-primary:hover {
            background: #229954;
        }
        .btn-warning {
            background: #f39c12;
        }
        .btn-warning:hover {
            background: #e67e22;
        }
        .btn-danger {
            background: #e74c3c;
        }
        .btn-danger:hover {
            background: #c0392b;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        @media (max-width: 768px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
        .timestamp {
            color: #999;
            font-size: 0.9rem;
            margin-top: 10px;
        }
        .features-list {
            list-style: none;
        }
        .features-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            color: #666;
        }
        .features-list li:before {
            content: "✓ ";
            color: #27ae60;
            font-weight: bold;
            margin-right: 8px;
        }
        .features-list li:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><span class="status-indicator"></span>🎉 System Running!</h1>
            <p>Aljumahtz School - User & Admin Panel</p>
            <div class="timestamp">
                <?php echo "Last Updated: " . $timestamp; ?>
            </div>
        </div>

        <div class="content">
            <!-- Quick Stats -->
            <div class="card">
                <h2><span class="card-icon">📊</span> System Statistics</h2>
                <div class="stat-item">
                    <strong>Registered Users:</strong> <span><?php echo $users_count; ?></span>
                </div>
                <div class="stat-item">
                    <strong>Admin Users:</strong> <span><?php echo $admins_count; ?></span>
                </div>
                <div class="stat-item">
                    <strong>Applications:</strong> <span><?php echo $admissions_count; ?></span>
                </div>
                <div class="stat-item">
                    <strong>News Articles:</strong> <span><?php echo $news_count; ?></span>
                </div>
                <div class="stat-item">
                    <strong>Database Tables:</strong> <span><?php echo $tables; ?></span>
                </div>
            </div>

            <!-- User Access -->
            <div class="card">
                <h2><span class="card-icon">👤</span> User Panel</h2>
                <div class="action-buttons">
                    <a href="register.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Register New User</a>
                    <a href="user/login.php" class="btn"><i class="fas fa-sign-in-alt"></i> User Login</a>
                    <a href="user/dashboard.php" class="btn"><i class="fas fa-chart-line"></i> User Dashboard</a>
                </div>
            </div>

            <!-- Admin Access -->
            <div class="card">
                <h2><span class="card-icon">🔐</span> Admin Panel</h2>
                <div class="action-buttons">
                    <a href="admin/dashboard.php" class="btn btn-warning"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</a>
                    <a href="admin/users-manage.php" class="btn btn-warning"><i class="fas fa-users-cog"></i> Manage Users</a>
                    <a href="admin/news-manage.php" class="btn btn-warning"><i class="fas fa-newspaper"></i> Manage News</a>
                </div>
            </div>

            <!-- Verification -->
            <div class="card">
                <h2><span class="card-icon">✅</span> Verification & Testing</h2>
                <div class="action-buttons">
                    <a href="test-system.php" class="btn"><i class="fas fa-flask-vial"></i> System Tests</a>
                    <a href="verify-database.php" class="btn"><i class="fas fa-database"></i> Database Verify</a>
                    <a href="php-test.php" class="btn"><i class="fas fa-code"></i> PHP Test</a>
                </div>
            </div>

            <!-- Features -->
            <div class="card">
                <h2><span class="card-icon">⭐</span> Active Features</h2>
                <ul class="features-list">
                    <li>User Registration & Login</li>
                    <li>Personal User Dashboards</li>
                    <li>User Profile Management</li>
                    <li>Admin User Management</li>
                    <li>News Management (CRUD)</li>
                    <li>Application Management</li>
                    <li>Event Management</li>
                    <li>Gallery Management</li>
                </ul>
            </div>

            <!-- Quick Links -->
            <div class="card">
                <h2><span class="card-icon">🔗</span> Quick Navigation</h2>
                <div class="action-buttons">
                    <a href="index.html" class="btn"><i class="fas fa-home"></i> Home Page</a>
                    <a href="news.php" class="btn"><i class="fas fa-newspaper"></i> News</a>
                    <a href="events.php" class="btn"><i class="fas fa-calendar"></i> Events</a>
                    <a href="admissions.php" class="btn"><i class="fas fa-pencil-alt"></i> Admissions</a>
                </div>
            </div>
        </div>

        <!-- Full Width Info -->
        <div class="card" style="margin-top: 20px;">
            <h2><span class="card-icon">ℹ️</span> Getting Started</h2>
            <div class="grid-2">
                <div>
                    <h3 style="color: #667eea; margin-bottom: 10px;">For End Users</h3>
                    <ol style="margin-left: 20px; color: #666; line-height: 2;">
                        <li>Click "Register New User" to create account</li>
                        <li>Fill in registration form with your details</li>
                        <li>Click "User Login" to sign in</li>
                        <li>Access your personal dashboard</li>
                        <li>Submit applications or manage profile</li>
                    </ol>
                </div>
                <div>
                    <h3 style="color: #667eea; margin-bottom: 10px;">For Administrators</h3>
                    <ol style="margin-left: 20px; color: #666; line-height: 2;">
                        <li>Go to Admin Dashboard</li>
                        <li>View all registered users</li>
                        <li>Activate/deactivate user accounts</li>
                        <li>Manage content (news, events, etc.)</li>
                        <li>Review applications and messages</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div style="text-align: center; margin-top: 40px; color: white;">
            <p>Aljumahtz School System | User & Admin Panel | Version 1.0</p>
            <p style="font-size: 0.9rem; margin-top: 10px;">All systems operational ✓</p>
        </div>
    </div>
</body>
</html>
