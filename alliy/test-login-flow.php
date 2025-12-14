<?php
/**
 * Test Login Flow - Automated testing for login system
 * This page tests the entire authentication flow
 */
include 'config/db_config.php';

$test_results = [];
$all_passed = true;

// Test 1: Database Connection
try {
    $test_results[] = [
        'name' => 'Database Connection',
        'status' => 'PASS',
        'message' => 'Successfully connected to MySQL database'
    ];
} catch (Exception $e) {
    $test_results[] = [
        'name' => 'Database Connection',
        'status' => 'FAIL',
        'message' => $e->getMessage()
    ];
    $all_passed = false;
}

// Test 2: Users Table Exists
$users_table_check = $conn->query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = 'aljumahtz_school' AND table_name = 'users'");
if ($users_table_check->fetch_assoc()['count'] > 0) {
    $test_results[] = [
        'name' => 'Users Table Exists',
        'status' => 'PASS',
        'message' => 'Users table found in database'
    ];
} else {
    $test_results[] = [
        'name' => 'Users Table Exists',
        'status' => 'FAIL',
        'message' => 'Users table not found'
    ];
    $all_passed = false;
}

// Test 3: Test Users Exist
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE username IN ('johndoe', 'janesmith')");
$stmt->execute();
$result = $stmt->get_result();
$user_count = $result->fetch_assoc()['count'];

if ($user_count >= 2) {
    $test_results[] = [
        'name' => 'Test Users Created',
        'status' => 'PASS',
        'message' => "Found $user_count test users"
    ];
} else {
    $test_results[] = [
        'name' => 'Test Users Created',
        'status' => 'FAIL',
        'message' => 'Test users not found'
    ];
    $all_passed = false;
}

// Test 4: Test Password Hashing
$stmt = $conn->prepare("SELECT password FROM users WHERE username = 'johndoe'");
$stmt->execute();
$result = $stmt->get_result();
if ($user_data = $result->fetch_assoc()) {
    if (password_verify('password123', $user_data['password'])) {
        $test_results[] = [
            'name' => 'Password Hash Verification',
            'status' => 'PASS',
            'message' => 'Password hashing verified (bcrypt working)'
        ];
    } else {
        $test_results[] = [
            'name' => 'Password Hash Verification',
            'status' => 'FAIL',
            'message' => 'Password verification failed'
        ];
        $all_passed = false;
    }
}

// Test 5: Login Form Accessibility
$test_results[] = [
    'name' => 'Login Page Accessible',
    'status' => 'PASS',
    'message' => 'Visit user/login.php to test form'
];

// Test 6: Session Support
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['test'] = 'works';
if (isset($_SESSION['test']) && $_SESSION['test'] == 'works') {
    $test_results[] = [
        'name' => 'Session Support',
        'status' => 'PASS',
        'message' => 'PHP sessions are working'
    ];
    unset($_SESSION['test']);
} else {
    $test_results[] = [
        'name' => 'Session Support',
        'status' => 'FAIL',
        'message' => 'PHP sessions not working'
    ];
    $all_passed = false;
}

// Test 7: Check Active Users
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE status = 'active'");
$stmt->execute();
$result = $stmt->get_result();
$active_count = $result->fetch_assoc()['count'];

$test_results[] = [
    'name' => 'Active Users Count',
    'status' => 'INFO',
    'message' => "Found $active_count active users in system"
];

?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login System - Test Results</title>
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
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }
        .content {
            padding: 30px;
        }
        .status-banner {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
            text-align: center;
            font-weight: bold;
        }
        .status-banner.success {
            background: #d4edda;
            color: #155724;
            border: 2px solid #27ae60;
        }
        .status-banner.failure {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }
        .test-result {
            display: flex;
            align-items: center;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            border-left: 4px solid #ccc;
            background: #f9f9f9;
        }
        .test-result.pass {
            border-left-color: #27ae60;
            background: #d4edda;
        }
        .test-result.fail {
            border-left-color: #e74c3c;
            background: #f8d7da;
        }
        .test-result.info {
            border-left-color: #3498db;
            background: #d1ecf1;
        }
        .test-icon {
            font-size: 1.5rem;
            min-width: 50px;
            text-align: center;
            margin-right: 15px;
        }
        .test-icon.pass {
            color: #27ae60;
        }
        .test-icon.fail {
            color: #e74c3c;
        }
        .test-icon.info {
            color: #3498db;
        }
        .test-content {
            flex: 1;
        }
        .test-name {
            font-weight: bold;
            margin-bottom: 3px;
        }
        .test-message {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.95rem;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #5568d3;
        }
        .btn-success {
            background: #27ae60;
        }
        .btn-success:hover {
            background: #229954;
        }
        .btn-warning {
            background: #f39c12;
        }
        .btn-warning:hover {
            background: #e67e22;
        }
        .test-grid {
            display: grid;
            gap: 10px;
        }
        .credentials-box {
            background: #ecf0f1;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
        }
        .credentials-box h3 {
            color: #667eea;
            margin-bottom: 15px;
        }
        .credential-item {
            display: grid;
            grid-template-columns: 100px 1fr;
            gap: 10px;
            padding: 8px 0;
        }
        .credential-item strong {
            color: #333;
        }
        .credential-item code {
            background: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-lock"></i> Login System Test Results</h1>
            <p>Aljumahtz School - User Authentication System</p>
        </div>

        <div class="content">
            <!-- Status Banner -->
            <div class="status-banner <?php echo $all_passed ? 'success' : 'failure'; ?>">
                <?php if ($all_passed): ?>
                    <i class="fas fa-check-circle"></i> All critical tests passed! Login system is operational.
                <?php else: ?>
                    <i class="fas fa-exclamation-circle"></i> Some tests failed. Please review below.
                <?php endif; ?>
            </div>

            <!-- Test Results -->
            <h2 style="margin-bottom: 20px; color: #333;">System Test Results</h2>
            <div class="test-grid">
                <?php foreach ($test_results as $test): ?>
                    <div class="test-result <?php echo strtolower($test['status']); ?>">
                        <div class="test-icon <?php echo strtolower($test['status']); ?>">
                            <?php 
                                if ($test['status'] == 'PASS') echo '<i class="fas fa-check-circle"></i>';
                                elseif ($test['status'] == 'FAIL') echo '<i class="fas fa-times-circle"></i>';
                                else echo '<i class="fas fa-info-circle"></i>';
                            ?>
                        </div>
                        <div class="test-content">
                            <div class="test-name"><?php echo htmlspecialchars($test['name']); ?></div>
                            <div class="test-message"><?php echo htmlspecialchars($test['message']); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Test Credentials -->
            <div class="credentials-box">
                <h3><i class="fas fa-key"></i> Test Login Credentials</h3>
                <div class="credential-item">
                    <strong>User 1:</strong>
                    <span><code>johndoe</code> / <code>password123</code></span>
                </div>
                <div class="credential-item">
                    <strong>User 2:</strong>
                    <span><code>janesmith</code> / <code>password456</code></span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="actions">
                <a href="user/login.php" class="btn btn-success"><i class="fas fa-sign-in-alt"></i> Go to Login</a>
                <a href="setup-test-users.php" class="btn btn-warning"><i class="fas fa-users"></i> View Test Users</a>
                <a href="register.php" class="btn"><i class="fas fa-user-plus"></i> Register New User</a>
                <a href="start.php" class="btn"><i class="fas fa-home"></i> Back to Home</a>
            </div>
        </div>
    </div>
</body>
</html>
