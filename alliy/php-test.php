<?php
/**
 * PHP Execution Test
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Execution Test</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 600px;
        }
        h1 {
            color: #27ae60;
            margin-bottom: 20px;
        }
        .info {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .section {
            margin-bottom: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        .section h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        .status {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .status-icon {
            font-size: 1.5rem;
        }
        .status-icon.ok {
            color: #27ae60;
        }
        .status-icon.error {
            color: #e74c3c;
        }
        .test-link {
            display: inline-block;
            padding: 12px 25px;
            background-color: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px;
            transition: background-color 0.3s;
        }
        .test-link:hover {
            background-color: #5568d3;
        }
        .code-block {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            overflow-x: auto;
            margin-top: 10px;
        }
        ul {
            margin-left: 20px;
        }
        li {
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✅ PHP is Working!</h1>
        
        <div class="info">
            <strong>Great news!</strong> PHP code is executing properly. If you're seeing raw PHP code when clicking links, it means you're not accessing through the web server.
        </div>

        <div class="section">
            <h2>🔍 Current Status</h2>
            <div class="status">
                <span class="status-icon ok">✓</span>
                <span><strong>PHP Version:</strong> <?php echo phpversion(); ?></span>
            </div>
            <div class="status">
                <span class="status-icon ok">✓</span>
                <span><strong>Server:</strong> Apache</span>
            </div>
            <div class="status">
                <span class="status-icon ok">✓</span>
                <span><strong>Current URL:</strong> <?php echo $_SERVER['REQUEST_URI']; ?></span>
            </div>
        </div>

        <div class="section">
            <h2>⚠️ If You See Raw PHP Code</h2>
            <p style="margin-bottom: 15px;">This usually happens when:</p>
            <ul>
                <li><strong>Opening files directly</strong> - Don't open the PHP file by double-clicking</li>
                <li><strong>Apache not running</strong> - Start Apache in XAMPP Control Panel</li>
                <li><strong>Wrong URL path</strong> - Use http://localhost/ not file:// paths</li>
            </ul>
        </div>

        <div class="section">
            <h2>✅ How to Access Pages Correctly</h2>
            <p style="margin-bottom: 15px; color: #666;"><strong>Use these CORRECT localhost URLs:</strong></p>
            <div class="code-block" style="background: #d4edda; border-left: 4px solid #27ae60;">
                ✓ <strong style="color: #27ae60;">CORRECT:</strong> <a href="http://localhost/alliy/register.php" style="color: #0066cc; text-decoration: underline;">http://localhost/alliy/register.php</a><br>
                ✓ <strong style="color: #27ae60;">CORRECT:</strong> <a href="http://localhost/alliy/user/login.php" style="color: #0066cc; text-decoration: underline;">http://localhost/alliy/user/login.php</a><br>
                ✓ <strong style="color: #27ae60;">CORRECT:</strong> <a href="http://localhost/alliy/admin/dashboard.php" style="color: #0066cc; text-decoration: underline;">http://localhost/alliy/admin/dashboard.php</a>
            </div>
            <p style="margin-top: 15px; margin-bottom: 15px; color: #666;"><strong>These WRONG paths will NOT work:</strong></p>
            <div class="code-block" style="background: #f8d7da; border-left: 4px solid #e74c3c;">
                ❌ <strong style="color: #e74c3c;">WRONG:</strong> C:\xampp\htdocs\alliy\register.php (file path - shows PHP code)<br>
                ❌ <strong style="color: #e74c3c;">WRONG:</strong> file:///C:/xampp/htdocs/alliy/register.php (file URI - shows PHP code)<br>
                ❌ <strong style="color: #e74c3c;">WRONG:</strong> Double-clicking PHP files (opens in text editor)
            </div>
            <p style="margin-top: 15px; color: #666;"><em>Always use http://localhost/alliy/ URLs when accessing pages through your browser!</em></p>
        </div>

        <div class="section">
            <h2>🔧 Troubleshooting Steps</h2>
            <ol style="margin-left: 20px;">
                <li><strong>Check XAMPP:</strong> Open XAMPP Control Panel and ensure Apache is running (green)</li>
                <li><strong>Use localhost URLs:</strong> Type http://localhost/alliy/ in your browser address bar</li>
                <li><strong>Never open .php files directly:</strong> Always go through the web server</li>
                <li><strong>Clear browser cache:</strong> Press Ctrl+Shift+Delete to clear cache</li>
                <li><strong>Restart Apache:</strong> Stop and restart Apache in XAMPP Control Panel</li>
            </ol>
        </div>

        <div class="section">
            <h2>🚀 Test Links</h2>
            <p style="margin-bottom: 15px;">Click these links to verify pages load correctly:</p>
            <div>
                <a href="http://localhost/alliy/register.php" class="test-link">📝 Register</a>
                <a href="http://localhost/alliy/user/login.php" class="test-link">🔑 Login</a>
                <a href="http://localhost/alliy/user/dashboard.php" class="test-link">📊 Dashboard</a>
                <a href="http://localhost/alliy/admin/users-manage.php" class="test-link">👥 Admin Users</a>
            </div>
        </div>

        <div class="section">
            <h2>📋 Verify XAMPP Setup</h2>
            <ol style="margin-left: 20px;">
                <li>Open XAMPP Control Panel</li>
                <li>Look for "Apache" module</li>
                <li>If stopped (gray), click "Start"</li>
                <li>It should turn green and show "Running"</li>
                <li>Then access http://localhost/alliy/ in your browser</li>
            </ol>
        </div>
    </div>
</body>
</html>
