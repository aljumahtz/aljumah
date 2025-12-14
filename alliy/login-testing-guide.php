<?php
/**
 * Login Testing Guide & Verification
 */
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Testing Guide</title>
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
            max-width: 1000px;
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
            font-size: 1.4rem;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        .step {
            background: #f9f9f9;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }
        .step h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        .step p {
            color: #666;
            line-height: 1.8;
        }
        .credentials {
            background: #d4edda;
            padding: 20px;
            border-radius: 5px;
            border-left: 4px solid #27ae60;
            margin: 15px 0;
        }
        .credentials h3 {
            color: #155724;
            margin-bottom: 15px;
        }
        .cred-item {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 15px;
            padding: 8px 0;
            border-bottom: 1px solid #c3e6cb;
        }
        .cred-item:last-child {
            border-bottom: none;
        }
        .cred-item strong {
            color: #155724;
            font-weight: bold;
        }
        .cred-item code {
            background: white;
            padding: 5px 10px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            color: #000;
        }
        .info-box {
            background: #d1ecf1;
            padding: 20px;
            border-radius: 5px;
            border-left: 4px solid #0c5460;
            margin: 20px 0;
        }
        .info-box strong {
            color: #0c5460;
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
        .btn-warning {
            background: #f39c12;
        }
        .btn-warning:hover {
            background: #e67e22;
        }
        .checklist {
            list-style: none;
        }
        .checklist li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            color: #666;
        }
        .checklist li:before {
            content: "□ ";
            color: #667eea;
            font-weight: bold;
            margin-right: 8px;
        }
        .checklist li.done:before {
            content: "✓ ";
            color: #27ae60;
        }
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .feature {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
        }
        .feature i {
            font-size: 2rem;
            color: #667eea;
            margin-bottom: 10px;
        }
        .feature h3 {
            color: #333;
            margin-bottom: 8px;
        }
        .feature p {
            color: #666;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-sign-in-alt"></i> User Login Testing Guide</h1>
            <p>Complete guide to test user login and dashboard</p>
        </div>

        <div class="content">
            <!-- Getting Started -->
            <div class="section">
                <h2><i class="fas fa-rocket"></i> Getting Started</h2>
                
                <div class="info-box">
                    <strong>✓ Good News!</strong> Your login system is fully operational. Test users have been created and you're ready to test.
                </div>

                <div class="step">
                    <h3>Step 1: View Test Credentials</h3>
                    <p>Visit the test users page to see all available test accounts:</p>
                    <div class="action-buttons" style="margin-top: 10px;">
                        <a href="setup-test-users.php" class="btn btn-primary"><i class="fas fa-users"></i> View Test Users</a>
                    </div>
                </div>

                <div class="step">
                    <h3>Step 2: Go to Login Page</h3>
                    <p>Navigate to the user login page:</p>
                    <div class="action-buttons" style="margin-top: 10px;">
                        <a href="user/login.php" class="btn btn-primary"><i class="fas fa-key"></i> User Login Page</a>
                    </div>
                </div>

                <div class="step">
                    <h3>Step 3: Enter Test Credentials</h3>
                    <p>Use one of the test accounts to log in.</p>
                </div>
            </div>

            <!-- Test Credentials -->
            <div class="section">
                <h2><i class="fas fa-user-circle"></i> Test User Accounts</h2>
                
                <div class="credentials">
                    <h3><i class="fas fa-user"></i> Test Account 1 - John Doe</h3>
                    <div class="cred-item">
                        <strong>Username:</strong>
                        <code>johndoe</code>
                    </div>
                    <div class="cred-item">
                        <strong>Password:</strong>
                        <code>password123</code>
                    </div>
                    <div class="cred-item">
                        <strong>Email:</strong>
                        <code>john@example.com</code>
                    </div>
                </div>

                <div class="credentials">
                    <h3><i class="fas fa-user"></i> Test Account 2 - Jane Smith</h3>
                    <div class="cred-item">
                        <strong>Username:</strong>
                        <code>janesmith</code>
                    </div>
                    <div class="cred-item">
                        <strong>Password:</strong>
                        <code>password456</code>
                    </div>
                    <div class="cred-item">
                        <strong>Email:</strong>
                        <code>jane@example.com</code>
                    </div>
                </div>
            </div>

            <!-- Step by Step Testing -->
            <div class="section">
                <h2><i class="fas fa-tasks"></i> Step-by-Step Testing</h2>
                
                <div class="step">
                    <h3>1️⃣ Register a New User (Optional)</h3>
                    <p>You can also create your own account at the registration page:</p>
                    <div class="action-buttons" style="margin-top: 10px;">
                        <a href="register.php" class="btn"><i class="fas fa-user-plus"></i> Registration Page</a>
                    </div>
                </div>

                <div class="step">
                    <h3>2️⃣ Open Login Page</h3>
                    <p>Go to the login page and enter your credentials:</p>
                    <div class="action-buttons" style="margin-top: 10px;">
                        <a href="user/login.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Login Page</a>
                    </div>
                </div>

                <div class="step">
                    <h3>3️⃣ Expected Login Flow</h3>
                    <ul style="margin-left: 20px; color: #666; line-height: 2;">
                        <li>✓ Enter valid username and password</li>
                        <li>✓ Click "Ingia" (Login) button</li>
                        <li>✓ Server verifies credentials</li>
                        <li>✓ Session is created</li>
                        <li>✓ Auto-redirect to dashboard.php</li>
                    </ul>
                </div>

                <div class="step">
                    <h3>4️⃣ Dashboard Features Available</h3>
                    <p>After successful login, you'll access:</p>
                    <div class="features">
                        <div class="feature">
                            <i class="fas fa-chart-line"></i>
                            <h3>Statistics</h3>
                            <p>View your application stats (total, approved, pending)</p>
                        </div>
                        <div class="feature">
                            <i class="fas fa-list"></i>
                            <h3>My Applications</h3>
                            <p>View all your submitted applications</p>
                        </div>
                        <div class="feature">
                            <i class="fas fa-user"></i>
                            <h3>Profile Management</h3>
                            <p>Update your personal information</p>
                        </div>
                        <div class="feature">
                            <i class="fas fa-lock"></i>
                            <h3>Settings</h3>
                            <p>Change password and view security info</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Troubleshooting -->
            <div class="section">
                <h2><i class="fas fa-wrench"></i> Troubleshooting</h2>
                
                <div class="step">
                    <h3>❌ "Username and password not recognized"</h3>
                    <p><strong>Solution:</strong></p>
                    <ul style="margin-left: 20px; color: #666; line-height: 1.8;">
                        <li>Double-check username spelling</li>
                        <li>Verify password is exactly correct (case-sensitive)</li>
                        <li>Make sure account is active (admin can enable it)</li>
                        <li>Try one of the test accounts provided above</li>
                    </ul>
                </div>

                <div class="step">
                    <h3>❌ Page shows raw PHP code</h3>
                    <p><strong>Solution:</strong></p>
                    <ul style="margin-left: 20px; color: #666; line-height: 1.8;">
                        <li>Make sure you're using http://localhost/ URL (not file://)</li>
                        <li>Check that Apache is running in XAMPP</li>
                        <li>Refresh page with Ctrl+F5</li>
                    </ul>
                </div>

                <div class="step">
                    <h3>❌ Sessions not working</h3>
                    <p><strong>Solution:</strong></p>
                    <ul style="margin-left: 20px; color: #666; line-height: 1.8;">
                        <li>Clear browser cookies (Ctrl+Shift+Delete)</li>
                        <li>Try in a private/incognito browser window</li>
                        <li>Verify session_start() is called in each file</li>
                        <li>Check php.ini for session settings</li>
                    </ul>
                </div>
            </div>

            <!-- Verification Checklist -->
            <div class="section">
                <h2><i class="fas fa-check-circle"></i> Verification Checklist</h2>
                
                <ul class="checklist" style="margin-top: 20px;">
                    <li class="done">✓ Database users table created</li>
                    <li class="done">✓ Test users created in database</li>
                    <li class="done">✓ Login page loads without errors</li>
                    <li class="done">✓ Password hashing using bcrypt</li>
                    <li class="done">✓ Session authentication working</li>
                    <li class="done">✓ Dashboard redirects on successful login</li>
                    <li>□ Test login with "johndoe" / "password123"</li>
                    <li>□ Test login with "janesmith" / "password456"</li>
                    <li>□ Verify dashboard displays user info</li>
                    <li>□ Test profile update</li>
                    <li>□ Test password change</li>
                    <li>□ Test logout</li>
                </ul>
            </div>

            <!-- Quick Actions -->
            <div class="section">
                <h2><i class="fas fa-link"></i> Quick Actions</h2>
                <div class="action-buttons">
                    <a href="user/login.php" class="btn btn-primary" style="font-size: 1rem; padding: 15px 30px;"><i class="fas fa-sign-in-alt"></i> Go to Login</a>
                    <a href="register.php" class="btn" style="font-size: 1rem; padding: 15px 30px;"><i class="fas fa-user-plus"></i> Register New User</a>
                    <a href="setup-test-users.php" class="btn btn-warning" style="font-size: 1rem; padding: 15px 30px;"><i class="fas fa-users"></i> View Test Users</a>
                    <a href="start.php" class="btn" style="font-size: 1rem; padding: 15px 30px;"><i class="fas fa-home"></i> Back to Home</a>
                </div>
            </div>

            <!-- Technical Details -->
            <div class="section">
                <h2><i class="fas fa-cogs"></i> Technical Details</h2>
                
                <div class="info-box" style="margin-bottom: 20px;">
                    <strong>Authentication Method:</strong> Bcrypt password hashing with MySQLi prepared statements
                </div>

                <div class="step">
                    <h3>Login Process Flow</h3>
                    <ul style="margin-left: 20px; color: #666; line-height: 2;">
                        <li>1. User submits username/password via POST</li>
                        <li>2. Query database for username</li>
                        <li>3. Use password_verify() to check password hash</li>
                        <li>4. Check if account status is 'active'</li>
                        <li>5. Create $_SESSION['user_id'] and $_SESSION['username']</li>
                        <li>6. Redirect to dashboard.php</li>
                        <li>7. Dashboard checks for $_SESSION['user_id']</li>
                        <li>8. If not set, redirect back to login.php</li>
                    </ul>
                </div>

                <div class="step">
                    <h3>Files Involved</h3>
                    <ul style="margin-left: 20px; color: #666; line-height: 1.8;">
                        <li><strong>user/login.php</strong> - Login form and authentication</li>
                        <li><strong>user/dashboard.php</strong> - User dashboard (requires session)</li>
                        <li><strong>user/profile.php</strong> - Profile management</li>
                        <li><strong>user/settings.php</strong> - Account settings</li>
                        <li><strong>config/db_config.php</strong> - Database connection</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
