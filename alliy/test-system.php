<?php
/**
 * System Testing & Verification
 */

$tests_passed = 0;
$tests_failed = 0;
$results = [];

// Test 1: Database Connection
$result = [
    'name' => 'Database Connection',
    'status' => 'PENDING'
];

include 'config/db_config.php';

if ($conn->connect_error) {
    $result['status'] = 'FAILED';
    $result['message'] = 'Connection error: ' . $conn->connect_error;
    $tests_failed++;
} else {
    $result['status'] = 'PASSED';
    $result['message'] = 'Connected to ' . $conn->thread_id;
    $tests_passed++;
}
$results[] = $result;

// Test 2: Users Table Exists
$result = [
    'name' => 'Users Table Exists',
    'status' => 'PENDING'
];

$table_check = $conn->query("SHOW TABLES LIKE 'users'");
if ($table_check && $table_check->num_rows > 0) {
    $result['status'] = 'PASSED';
    $result['message'] = 'Users table found in database';
    $tests_passed++;
} else {
    $result['status'] = 'FAILED';
    $result['message'] = 'Users table not found';
    $tests_failed++;
}
$results[] = $result;

// Test 3: Users Table Structure
$result = [
    'name' => 'Users Table Structure',
    'status' => 'PENDING'
];

$columns = $conn->query("DESCRIBE users");
$required_columns = ['id', 'first_name', 'last_name', 'email', 'username', 'password', 'phone', 'status', 'created_at', 'updated_at'];
$found_columns = [];

while ($row = $columns->fetch_assoc()) {
    $found_columns[] = $row['Field'];
}

$missing = array_diff($required_columns, $found_columns);
if (count($missing) == 0) {
    $result['status'] = 'PASSED';
    $result['message'] = 'All required columns present (' . count($found_columns) . ')';
    $tests_passed++;
} else {
    $result['status'] = 'FAILED';
    $result['message'] = 'Missing columns: ' . implode(', ', $missing);
    $tests_failed++;
}
$results[] = $result;

// Test 4: Admin User Exists
$result = [
    'name' => 'Admin User Exists',
    'status' => 'PENDING'
];

$admin_check = $conn->query("SELECT COUNT(*) as count FROM admin_users WHERE username = 'admin'");
$admin_count = $admin_check->fetch_assoc()['count'];

if ($admin_count > 0) {
    $result['status'] = 'PASSED';
    $result['message'] = 'Admin user found in database';
    $tests_passed++;
} else {
    $result['status'] = 'FAILED';
    $result['message'] = 'Admin user not found';
    $tests_failed++;
}
$results[] = $result;

// Test 5: File Existence - Register
$result = [
    'name' => 'File: register.php',
    'status' => 'PENDING'
];

if (file_exists('register.php')) {
    $result['status'] = 'PASSED';
    $result['message'] = 'File exists and is readable';
    $tests_passed++;
} else {
    $result['status'] = 'FAILED';
    $result['message'] = 'File not found';
    $tests_failed++;
}
$results[] = $result;

// Test 6: File Existence - User Login
$result = [
    'name' => 'File: user/login.php',
    'status' => 'PENDING'
];

if (file_exists('user/login.php')) {
    $result['status'] = 'PASSED';
    $result['message'] = 'File exists and is readable';
    $tests_passed++;
} else {
    $result['status'] = 'FAILED';
    $result['message'] = 'File not found';
    $tests_failed++;
}
$results[] = $result;

// Test 7: File Existence - Admin Users
$result = [
    'name' => 'File: admin/users-manage.php',
    'status' => 'PENDING'
];

if (file_exists('admin/users-manage.php')) {
    $result['status'] = 'PASSED';
    $result['message'] = 'File exists and is readable';
    $tests_passed++;
} else {
    $result['status'] = 'FAILED';
    $result['message'] = 'File not found';
    $tests_failed++;
}
$results[] = $result;

// Test 8: Admissions Table
$result = [
    'name' => 'Admissions Table Exists',
    'status' => 'PENDING'
];

$admissions_check = $conn->query("SHOW TABLES LIKE 'admissions'");
if ($admissions_check && $admissions_check->num_rows > 0) {
    $result['status'] = 'PASSED';
    $result['message'] = 'Table found in database';
    $tests_passed++;
} else {
    $result['status'] = 'FAILED';
    $result['message'] = 'Table not found';
    $tests_failed++;
}
$results[] = $result;

// Test 9: Gallery Table
$result = [
    'name' => 'Gallery Table Exists',
    'status' => 'PENDING'
];

$gallery_check = $conn->query("SHOW TABLES LIKE 'gallery'");
if ($gallery_check && $gallery_check->num_rows > 0) {
    $result['status'] = 'PASSED';
    $result['message'] = 'Table found in database';
    $tests_passed++;
} else {
    $result['status'] = 'FAILED';
    $result['message'] = 'Table not found';
    $tests_failed++;
}
$results[] = $result;

// Test 10: Try Test Registration
$result = [
    'name' => 'User Registration Test',
    'status' => 'PENDING'
];

$test_email = 'test' . time() . '@test.com';
$test_username = 'testuser' . time();
$test_password = password_hash('testpass123', PASSWORD_BCRYPT);

$stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, username, password, phone, status) VALUES (?, ?, ?, ?, ?, ?, 'active')");
$first = 'Test';
$last = 'User';
$phone = '255123456789';

$stmt->bind_param("ssssss", $first, $last, $test_email, $test_username, $test_password, $phone);

if ($stmt->execute()) {
    $result['status'] = 'PASSED';
    $result['message'] = 'Test user created successfully (ID: ' . $stmt->insert_id . ')';
    $tests_passed++;
    $test_user_id = $stmt->insert_id;
} else {
    $result['status'] = 'FAILED';
    $result['message'] = 'Error: ' . $stmt->error;
    $tests_failed++;
}
$stmt->close();
$results[] = $result;

// Get total users count
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_tables = $conn->query("SELECT COUNT(TABLE_NAME) as count FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = 'aljumahtz_school'")->fetch_assoc()['count'];

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Test Results</title>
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
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .content {
            padding: 30px;
        }
        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .summary-card {
            text-align: center;
            padding: 20px;
            border-radius: 5px;
            background: #f9f9f9;
        }
        .summary-card.passed {
            background: #d4edda;
            border-left: 4px solid #27ae60;
        }
        .summary-card.failed {
            background: #f8d7da;
            border-left: 4px solid #e74c3c;
        }
        .summary-card h3 {
            font-size: 2rem;
            margin-bottom: 5px;
        }
        .summary-card p {
            color: #666;
            font-size: 0.9rem;
        }
        .tests-list {
            margin-bottom: 20px;
        }
        .test-item {
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            background: #f9f9f9;
            border-left: 4px solid #ddd;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .test-item.passed {
            background: #d4edda;
            border-left-color: #27ae60;
        }
        .test-item.failed {
            background: #f8d7da;
            border-left-color: #e74c3c;
        }
        .test-icon {
            font-size: 1.5rem;
            min-width: 30px;
            text-align: center;
        }
        .test-icon.passed {
            color: #27ae60;
        }
        .test-icon.failed {
            color: #e74c3c;
        }
        .test-content {
            flex: 1;
        }
        .test-content h3 {
            margin-bottom: 5px;
            color: #333;
        }
        .test-content p {
            color: #666;
            font-size: 0.9rem;
        }
        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
        }
        .status-badge.passed {
            background: #27ae60;
            color: white;
        }
        .status-badge.failed {
            background: #e74c3c;
            color: white;
        }
        .action-buttons {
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
            <h1><i class="fas fa-flask-vial"></i> System Test Results</h1>
            <p>Aljumahtz School - Database & User System</p>
        </div>

        <div class="content">
            <!-- Summary -->
            <div class="summary">
                <div class="summary-card passed">
                    <h3><?php echo $tests_passed; ?></h3>
                    <p>Tests Passed</p>
                </div>
                <div class="summary-card failed">
                    <h3><?php echo $tests_failed; ?></h3>
                    <p>Tests Failed</p>
                </div>
                <div class="summary-card">
                    <h3><?php echo $tests_passed + $tests_failed; ?></h3>
                    <p>Total Tests</p>
                </div>
            </div>

            <!-- Statistics -->
            <div style="background: #f0f4ff; padding: 20px; border-radius: 5px; margin-bottom: 30px;">
                <h3 style="color: #333; margin-bottom: 15px;">📊 System Statistics</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <div>
                        <strong>Total Tables:</strong> <?php echo $total_tables; ?>
                    </div>
                    <div>
                        <strong>Registered Users:</strong> <?php echo $total_users; ?>
                    </div>
                    <div>
                        <strong>Database:</strong> aljumahtz_school
                    </div>
                    <div>
                        <strong>Host:</strong> localhost
                    </div>
                </div>
            </div>

            <!-- Test Results -->
            <div class="tests-list">
                <h2 style="margin-bottom: 20px; color: #333;">Test Results</h2>
                <?php foreach ($results as $index => $test): ?>
                    <div class="test-item <?php echo strtolower($test['status']); ?>">
                        <div class="test-icon <?php echo strtolower($test['status']); ?>">
                            <?php echo ($test['status'] === 'PASSED') ? '✓' : '✗'; ?>
                        </div>
                        <div class="test-content">
                            <h3><?php echo htmlspecialchars($test['name']); ?></h3>
                            <p><?php echo htmlspecialchars($test['message']); ?></p>
                        </div>
                        <span class="status-badge <?php echo strtolower($test['status']); ?>">
                            <?php echo $test['status']; ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Quick Links -->
            <div style="background: #f0f4ff; padding: 20px; border-radius: 5px; margin-top: 30px;">
                <h3 style="color: #333; margin-bottom: 15px;">🚀 Quick Links</h3>
                <div class="action-buttons">
                    <a href="index.html" class="btn"><i class="fas fa-home"></i> Home</a>
                    <a href="register.php" class="btn btn-success"><i class="fas fa-user-plus"></i> Register User</a>
                    <a href="user/login.php" class="btn btn-success"><i class="fas fa-sign-in-alt"></i> User Login</a>
                    <a href="admin/users-manage.php" class="btn btn-warning"><i class="fas fa-users-cog"></i> Admin Users</a>
                    <a href="verify-database.php" class="btn"><i class="fas fa-database"></i> DB Verification</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
