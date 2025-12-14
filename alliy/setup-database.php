<?php
/**
 * Database Setup - Create Users Table
 * This script creates the users table for the user account system
 */

include 'config/db_config.php';

$message = '';
$message_type = '';

// Check if users table already exists
$table_exists = $conn->query("SHOW TABLES LIKE 'users'");

if ($table_exists && $table_exists->num_rows > 0) {
    $message = 'Jedwali la users tayari lipo.';
    $message_type = 'info';
} else {
    // Create users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_email (email),
        INDEX idx_username (username),
        INDEX idx_status (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    if ($conn->query($sql) === TRUE) {
        $message = '✅ Jedwali la users imeundwa vyema!';
        $message_type = 'success';
    } else {
        $message = '❌ Hitilafu katika kuunda jedwali: ' . $conn->error;
        $message_type = 'error';
    }
}

// Get database info
$databases_result = $conn->query("SELECT DATABASE()");
$db_name = $databases_result->fetch_row()[0];

// Get all tables
$tables_result = $conn->query("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = '$db_name'");
$tables = [];
while ($row = $tables_result->fetch_assoc()) {
    $tables[] = $row['TABLE_NAME'];
}

// Close connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usanidi wa Database</title>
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
            padding: 30px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .info-section {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .info-section h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        .info-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #667eea;
            display: inline-block;
            min-width: 150px;
        }
        .tables-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        .table-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }
        .table-card.new {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
        }
        .table-card.updated {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        }
        .checklist {
            list-style: none;
            padding-left: 0;
        }
        .checklist li {
            padding: 10px;
            margin-bottom: 8px;
            background-color: #f5f5f5;
            border-left: 4px solid #667eea;
            border-radius: 3px;
        }
        .checklist li.done {
            background-color: #d4edda;
            border-left-color: #27ae60;
        }
        .checklist li:before {
            content: "✓ ";
            color: #27ae60;
            font-weight: bold;
            margin-right: 10px;
        }
        .section {
            margin-bottom: 30px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn:hover {
            background-color: #5568d3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-database"></i> Usanidi wa Database</h1>
        <p class="subtitle">Angalia hali ya database na jedwali zote</p>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="section">
            <div class="info-section">
                <h2><i class="fas fa-info-circle"></i> Taarifa ya Database</h2>
                <div class="info-item">
                    <span class="label">Database:</span>
                    <strong><?php echo htmlspecialchars($db_name); ?></strong>
                </div>
                <div class="info-item">
                    <span class="label">Hosti:</span>
                    <strong>localhost</strong>
                </div>
                <div class="info-item">
                    <span class="label">Port:</span>
                    <strong>3306</strong>
                </div>
                <div class="info-item">
                    <span class="label">Jumla ya Jedwali:</span>
                    <strong><?php echo count($tables); ?></strong>
                </div>
            </div>
        </div>

        <div class="section">
            <div class="info-section">
                <h2><i class="fas fa-table"></i> Jedwali Zilizopo</h2>
                <div class="tables-list">
                    <?php foreach ($tables as $table): ?>
                        <div class="table-card <?php echo ($table === 'users') ? 'new' : ''; ?>">
                            <i class="fas fa-cube"></i><br>
                            <?php echo htmlspecialchars($table); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="section">
            <div class="info-section">
                <h2><i class="fas fa-tasks"></i> Mabadiliko Yaliyofanywa</h2>
                <ul class="checklist">
                    <li class="done">Jedwali la <strong>users</strong> - Kwa user registration na login</li>
                    <li class="done">Ukurasa wa <strong>register.php</strong> - User registration form</li>
                    <li class="done">Ukurasa wa <strong>user/login.php</strong> - User login page</li>
                    <li class="done">Ukurasa wa <strong>user/dashboard.php</strong> - User dashboard</li>
                    <li class="done">Ukurasa wa <strong>user/profile.php</strong> - User profile management</li>
                    <li class="done">Ukurasa wa <strong>user/settings.php</strong> - User account settings</li>
                    <li class="done">Ukurasa wa <strong>admin/users-manage.php</strong> - Admin user management</li>
                    <li class="done">Alizwa - Admin dashboard sidebar na user management link</li>
                    <li class="done">Alizwa - index.html navigation na login/register links</li>
                </ul>
            </div>
        </div>

        <div class="section">
            <div class="info-section">
                <h2><i class="fas fa-link"></i> Kiunga kwa Mipango</h2>
                <div class="info-item">
                    <span class="label">User Registration:</span>
                    <strong><a href="register.php" target="_blank">http://localhost/alliy/register.php</a></strong>
                </div>
                <div class="info-item">
                    <span class="label">User Login:</span>
                    <strong><a href="user/login.php" target="_blank">http://localhost/alliy/user/login.php</a></strong>
                </div>
                <div class="info-item">
                    <span class="label">User Dashboard:</span>
                    <strong><a href="user/dashboard.php" target="_blank">http://localhost/alliy/user/dashboard.php</a></strong>
                </div>
                <div class="info-item">
                    <span class="label">Admin Users:</span>
                    <strong><a href="admin/users-manage.php" target="_blank">http://localhost/alliy/admin/users-manage.php</a></strong>
                </div>
                <div class="info-item">
                    <span class="label">Home Page:</span>
                    <strong><a href="index.html" target="_blank">http://localhost/alliy/index.html</a></strong>
                </div>
            </div>
        </div>

        <div class="section">
            <div class="info-section">
                <h2><i class="fas fa-book"></i> Muhtasari wa Mabadiliko</h2>
                <p style="line-height: 1.8; color: #666;">
                    <strong>Jedwali la Users:</strong> Imeundwa na ina fields kwa first_name, last_name, email, username, password (bcrypt), phone, status, na timestamps.<br><br>
                    <strong>User Registration:</strong> Watumiaji wanaweza kuundwa akaunti na kila mtumiaji ana jina la mtumiaji na nenosiri la kawaida.<br><br>
                    <strong>User Login:</strong> Watumiaji wanaweza kuingia na kufikia dashboard yao binafsi.<br><br>
                    <strong>Admin Management:</strong> Wanatumia admin wanaweza kuangalia, kutengatisha, na kufuta watumiaji wenye usajili.<br><br>
                    <strong>Integration:</strong> Kiunga Kinachozaliana kwa index.html, register.php, user pages, na admin dashboard.
                </p>
            </div>
        </div>

        <a href="index.html" class="btn">← Rudi kwa Nyumbani</a>
    </div>
</body>
</html>
