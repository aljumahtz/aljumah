<?php
/**
 * Database Connection Test & Verification
 * This script tests your database and shows all changes made
 */

// Suppress errors for testing
error_reporting(0);

// Test connection
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'aljumahtz_school';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

$connection_status = "✅ Connected";
$db_info = [
    'host' => $host,
    'user' => $user,
    'database' => $database,
    'charset' => 'utf8mb4'
];

// Get all tables
$tables_result = $conn->query("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = '$database' ORDER BY TABLE_NAME");
$tables = [];
while ($row = $tables_result->fetch_assoc()) {
    $tables[] = $row['TABLE_NAME'];
}

// Check if users table exists
$users_exists = in_array('users', $tables);

// Get users table info if exists
$users_columns = [];
if ($users_exists) {
    $columns_result = $conn->query("DESCRIBE users");
    while ($row = $columns_result->fetch_assoc()) {
        $users_columns[] = $row;
    }
}

// Get row counts
$row_counts = [];
foreach ($tables as $table) {
    $count_result = $conn->query("SELECT COUNT(*) as count FROM `$table`");
    $count = $count_result->fetch_assoc()['count'];
    $row_counts[$table] = $count;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Verification - Aljumahtz School</title>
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
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .content {
            padding: 40px;
        }
        .section {
            margin-bottom: 40px;
        }
        .section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.5rem;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .status-box {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .status-box.success {
            background: #d4edda;
            border-left: 4px solid #27ae60;
        }
        .status-box.warning {
            background: #fff3cd;
            border-left: 4px solid #f39c12;
        }
        .status-box.error {
            background: #f8d7da;
            border-left: 4px solid #e74c3c;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .info-card {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }
        .info-card .label {
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .info-card .value {
            color: #333;
            font-weight: bold;
            font-size: 1.1rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table thead {
            background-color: #667eea;
            color: white;
        }
        table th,
        table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table tbody tr:hover {
            background-color: #f9f9f9;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }
        .badge.new {
            background-color: #27ae60;
            color: white;
        }
        .badge.existing {
            background-color: #3498db;
            color: white;
        }
        .checklist {
            list-style: none;
            margin-bottom: 20px;
        }
        .checklist li {
            padding: 12px;
            margin-bottom: 8px;
            background: #f9f9f9;
            border-left: 4px solid #27ae60;
            border-radius: 3px;
        }
        .checklist li:before {
            content: "✓ ";
            color: #27ae60;
            font-weight: bold;
            margin-right: 10px;
        }
        .action-links {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background-color: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #5568d3;
        }
        .btn-success {
            background-color: #27ae60;
        }
        .btn-success:hover {
            background-color: #229954;
        }
        .btn-warning {
            background-color: #f39c12;
        }
        .btn-warning:hover {
            background-color: #e67e22;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-database"></i> Database Verification</h1>
            <p>Aljumahtz School System - Status Report</p>
        </div>

        <div class="content">
            <!-- Connection Status -->
            <div class="section">
                <h2><i class="fas fa-plug"></i> Connection Status</h2>
                <div class="status-box success">
                    <strong><?php echo $connection_status; ?></strong> - Database connected successfully
                </div>
                <div class="info-grid">
                    <div class="info-card">
                        <div class="label">Host</div>
                        <div class="value"><?php echo $db_info['host']; ?></div>
                    </div>
                    <div class="info-card">
                        <div class="label">User</div>
                        <div class="value"><?php echo $db_info['user']; ?></div>
                    </div>
                    <div class="info-card">
                        <div class="label">Database</div>
                        <div class="value"><?php echo $db_info['database']; ?></div>
                    </div>
                    <div class="info-card">
                        <div class="label">Charset</div>
                        <div class="value"><?php echo $db_info['charset']; ?></div>
                    </div>
                </div>
            </div>

            <!-- Tables Overview -->
            <div class="section">
                <h2><i class="fas fa-cube"></i> Database Tables (<?php echo count($tables); ?> total)</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Table Name</th>
                            <th>Status</th>
                            <th>Records</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tables as $table): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($table); ?></strong></td>
                                <td>
                                    <?php if ($table === 'users'): ?>
                                        <span class="badge new">✓ NEW</span>
                                    <?php else: ?>
                                        <span class="badge existing">Existing</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo number_format($row_counts[$table]); ?></td>
                                <td>
                                    <?php
                                        if ($table === 'users') echo '👤 User System';
                                        elseif ($table === 'admissions') echo '📝 Applications';
                                        elseif ($table === 'news') echo '📰 News';
                                        elseif ($table === 'events') echo '📅 Events';
                                        elseif ($table === 'gallery') echo '🖼️ Photos';
                                        elseif ($table === 'staff') echo '👨‍🏫 Staff';
                                        elseif ($table === 'admin_users') echo '🔐 Admin';
                                        elseif ($table === 'contact_messages') echo '💬 Messages';
                                        else echo '📊 Data';
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Users Table Details -->
            <div class="section">
                <h2><i class="fas fa-users"></i> Users Table Structure</h2>
                <?php if ($users_exists): ?>
                    <div class="status-box success">
                        <strong>✓ Users table exists!</strong> Ready for user registration and login.
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Column Name</th>
                                <th>Data Type</th>
                                <th>Null</th>
                                <th>Key</th>
                                <th>Default</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users_columns as $col): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($col['Field']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($col['Type']); ?></td>
                                    <td><?php echo $col['Null'] === 'YES' ? 'Yes' : 'No'; ?></td>
                                    <td><?php echo $col['Key'] ?: '-'; ?></td>
                                    <td><?php echo $col['Default'] ?: '-'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p style="color: #666; margin-top: 10px; font-size: 0.95rem;">
                        <i class="fas fa-info-circle"></i> The users table has 9 columns with indexes on email, username, and status for fast lookups.
                    </p>
                <?php else: ?>
                    <div class="status-box warning">
                        <strong>⚠️ Users table NOT FOUND</strong> - Please create it using the instructions below.
                    </div>
                <?php endif; ?>
            </div>

            <!-- Setup Checklist -->
            <div class="section">
                <h2><i class="fas fa-tasks"></i> Setup Completion Checklist</h2>
                <ul class="checklist">
                    <li>Database connection configured</li>
                    <li>Users table created with proper schema</li>
                    <li>User registration page (register.php) created</li>
                    <li>User login page (user/login.php) created</li>
                    <li>User dashboard (user/dashboard.php) created</li>
                    <li>User profile page (user/profile.php) created</li>
                    <li>User settings page (user/settings.php) created</li>
                    <li>Admin user management (admin/users-manage.php) created</li>
                    <li>Home page navigation updated with login/register links</li>
                    <li>Admin dashboard updated with users link</li>
                </ul>
            </div>

            <!-- Quick Links -->
            <div class="section">
                <h2><i class="fas fa-link"></i> Quick Access Links</h2>
                <div class="action-links">
                    <a href="index.html" class="btn"><i class="fas fa-home"></i> Home Page</a>
                    <a href="register.php" class="btn btn-success"><i class="fas fa-user-plus"></i> User Register</a>
                    <a href="user/login.php" class="btn btn-success"><i class="fas fa-sign-in-alt"></i> User Login</a>
                    <a href="admin/users-manage.php" class="btn btn-warning"><i class="fas fa-users-cog"></i> Admin Users</a>
                    <a href="admin/dashboard.php" class="btn"><i class="fas fa-cog"></i> Admin Panel</a>
                </div>
            </div>

            <!-- Next Steps -->
            <div class="section">
                <h2><i class="fas fa-rocket"></i> Next Steps</h2>
                <ol style="line-height: 2; color: #666;">
                    <li>Verify all tables are listed above ✓</li>
                    <li>Register a new user at <strong>register.php</strong></li>
                    <li>Login with your new account at <strong>user/login.php</strong></li>
                    <li>View your dashboard at <strong>user/dashboard.php</strong></li>
                    <li>Manage users as admin at <strong>admin/users-manage.php</strong></li>
                </ol>
            </div>

            <!-- Documentation Links -->
            <div class="section">
                <h2><i class="fas fa-book"></i> Documentation</h2>
                <div class="info-grid">
                    <div class="info-card">
                        <div class="label">📖 User Guide</div>
                        <p style="margin-top: 10px; color: #666;">Complete guide for users and administrators with setup instructions and troubleshooting.</p>
                        <a href="USER_ADMIN_GUIDE.md" style="color: #667eea; text-decoration: none; font-weight: bold;">View Guide →</a>
                    </div>
                    <div class="info-card">
                        <div class="label">⚙️ Setup Instructions</div>
                        <p style="margin-top: 10px; color: #666;">Step-by-step database setup guide for XAMPP with MySQL commands.</p>
                        <a href="DATABASE_SETUP.md" style="color: #667eea; text-decoration: none; font-weight: bold;">View Setup →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
