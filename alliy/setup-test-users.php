<?php
/**
 * Create Test User for Login Testing
 */

include 'config/db_config.php';

// Create test users
$test_users = [
    [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john@example.com',
        'username' => 'johndoe',
        'password' => 'password123',
        'phone' => '255123456789'
    ],
    [
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'email' => 'jane@example.com',
        'username' => 'janesmith',
        'password' => 'password456',
        'phone' => '255987654321'
    ]
];

$created_users = [];
$errors = [];

foreach ($test_users as $user) {
    $password_hash = password_hash($user['password'], PASSWORD_BCRYPT);
    
    $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, username, password, phone, status) VALUES (?, ?, ?, ?, ?, ?, 'active')");
    $stmt->bind_param("ssssss", 
        $user['first_name'], 
        $user['last_name'], 
        $user['email'], 
        $user['username'], 
        $password_hash, 
        $user['phone']
    );
    
    if ($stmt->execute()) {
        $created_users[] = [
            'id' => $stmt->insert_id,
            'username' => $user['username'],
            'password_plain' => $user['password'],
            'email' => $user['email']
        ];
    } else {
        // Check if user already exists
        if (strpos($stmt->error, 'Duplicate entry') !== false) {
            $errors[] = "User '{$user['username']}' already exists";
        } else {
            $errors[] = "Error creating user: " . $stmt->error;
        }
    }
    $stmt->close();
}

// Get all users
$all_users = $conn->query("SELECT id, first_name, last_name, username, email, status, created_at FROM users ORDER BY created_at DESC");

$conn->close();
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Users Setup</title>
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
        .section {
            margin-bottom: 30px;
        }
        .section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.3rem;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .credentials-box {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            border-left: 4px solid #27ae60;
            margin-bottom: 15px;
        }
        .credentials-box h3 {
            color: #27ae60;
            margin-bottom: 12px;
        }
        .credential-item {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 15px;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .credential-item:last-child {
            border-bottom: none;
        }
        .credential-item strong {
            color: #667eea;
        }
        .credential-item code {
            background: #f0f0f0;
            padding: 5px 10px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table thead {
            background: #f5f5f5;
        }
        table th,
        table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table tbody tr:hover {
            background: #f9f9f9;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            background: #d4edda;
            color: #155724;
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
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            transition: background 0.3s;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-users"></i> Test Users Setup</h1>
            <p>Create test accounts for login testing</p>
        </div>

        <div class="content">
            <?php if (!empty($created_users)): ?>
                <div class="section">
                    <div class="alert alert-success">
                        <strong>✅ Success!</strong> <?php echo count($created_users); ?> test user(s) created successfully.
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="section">
                    <div class="alert alert-info">
                        <strong>ℹ️ Info:</strong> Some users may already exist in the database.
                    </div>
                </div>
            <?php endif; ?>

            <div class="section">
                <h2>📝 Test Credentials</h2>
                <p style="color: #666; margin-bottom: 20px;">Use these credentials to test the login form:</p>
                
                <div class="credentials-box">
                    <h3>👤 Test User 1</h3>
                    <div class="credential-item">
                        <strong>Username:</strong>
                        <code>johndoe</code>
                    </div>
                    <div class="credential-item">
                        <strong>Password:</strong>
                        <code>password123</code>
                    </div>
                    <div class="credential-item">
                        <strong>Email:</strong>
                        <code>john@example.com</code>
                    </div>
                </div>

                <div class="credentials-box">
                    <h3>👤 Test User 2</h3>
                    <div class="credential-item">
                        <strong>Username:</strong>
                        <code>janesmith</code>
                    </div>
                    <div class="credential-item">
                        <strong>Password:</strong>
                        <code>password456</code>
                    </div>
                    <div class="credential-item">
                        <strong>Email:</strong>
                        <code>jane@example.com</code>
                    </div>
                </div>
            </div>

            <div class="section">
                <h2>👥 All Registered Users</h2>
                <?php if ($all_users && $all_users->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($user = $all_users->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <span class="status-badge">
                                            <?php echo ucfirst($user['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: #666;">No users found in database.</p>
                <?php endif; ?>
            </div>

            <div class="section">
                <h2>🚀 Ready to Test?</h2>
                <p style="color: #666; margin-bottom: 20px;">Click the button below to go to the login page and test with the credentials above:</p>
                <div class="action-buttons">
                    <a href="user/login.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Go to Login Page</a>
                    <a href="start.php" class="btn"><i class="fas fa-home"></i> Back to Dashboard</a>
                </div>
            </div>

            <div class="section">
                <h2>📋 How to Test</h2>
                <ol style="margin-left: 20px; color: #666; line-height: 2;">
                    <li>Click "Go to Login Page" button above</li>
                    <li>Copy one of the test credentials</li>
                    <li>Paste username and password into the login form</li>
                    <li>Click "Ingia" (Login) button</li>
                    <li>You should be redirected to your User Dashboard</li>
                    <li>In the dashboard, you can navigate to Profile and Settings</li>
                </ol>
            </div>
        </div>
    </div>
</body>
</html>
