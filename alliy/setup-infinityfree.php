<?php
/**
 * Database Setup Helper for InfinityFree
 * Run this on InfinityFree after uploading files
 * 
 * Access via: https://yourusername.infinityfree.net/setup-infinityfree.php
 */

// Configuration
$db_host = 'localhost';
$db_user = 'if12345_user';           // CHANGE THIS
$db_password = 'your_password';       // CHANGE THIS
$db_name = 'if12345_aljumahtz';       // CHANGE THIS

// Try to connect
try {
    $conn = new mysqli($db_host, $db_user, $db_password, $db_name);
    
    if ($conn->connect_error) {
        $connection_status = "❌ Connection failed: " . $conn->connect_error;
        $status_color = "red";
    } else {
        $connection_status = "✅ Connected to database";
        $status_color = "green";
    }
} catch (Exception $e) {
    $connection_status = "❌ Error: " . $e->getMessage();
    $status_color = "red";
}

// Get database info
$tables = array();
if (isset($conn) && $conn->connect_error === null) {
    $result = $conn->query("SHOW TABLES");
    while ($row = $result->fetch_row()) {
        $tables[] = $row[0];
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InfinityFree Setup - Aljumahtz School</title>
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
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 40px;
        }
        h1 {
            color: #667eea;
            margin-bottom: 10px;
            text-align: center;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        .section {
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            border-radius: 5px;
        }
        .section h2 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .status-box {
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            background: #fff;
            border: 2px solid;
        }
        .status-box.success {
            border-color: #28a745;
            color: #28a745;
        }
        .status-box.error {
            border-color: #dc3545;
            color: #dc3545;
        }
        .status-box.warning {
            border-color: #ffc107;
            color: #ffc107;
        }
        .config-display {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 13px;
            overflow-x: auto;
            margin: 10px 0;
        }
        .next-steps {
            background: #d1ecf1;
            border-left: 4px solid #17a2b8;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .next-steps h3 {
            color: #0c5460;
            margin-bottom: 10px;
        }
        .next-steps ol {
            margin-left: 20px;
            color: #0c5460;
        }
        .next-steps li {
            margin: 5px 0;
        }
        button {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 10px 5px 10px 0;
        }
        button:hover {
            background: #764ba2;
        }
        .btn-success {
            background: #28a745;
        }
        .btn-success:hover {
            background: #218838;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        table th {
            background: #667eea;
            color: white;
        }
        table tr:nth-child(even) {
            background: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 InfinityFree Setup Assistant</h1>
        <p class="subtitle">Aljumahtz School System</p>

        <!-- Database Connection -->
        <div class="section">
            <h2>1️⃣ Database Connection</h2>
            <div class="status-box <?php echo ($connection_status[0] === '✅') ? 'success' : 'error'; ?>">
                <?php echo $connection_status; ?>
            </div>
            
            <?php if ($connection_status[0] !== '✅'): ?>
                <div class="next-steps">
                    <h3>⚠️ Connection Failed - Update credentials:</h3>
                    <p>Edit this file and change these lines:</p>
                    <div class="config-display">
$db_host = 'localhost';<br>
$db_user = '<strong>if12345_user</strong>';  // FROM InfinityFree panel<br>
$db_password = '<strong>your_password</strong>';  // FROM InfinityFree panel<br>
$db_name = '<strong>if12345_aljumahtz</strong>';  // FROM InfinityFree panel
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Database Tables -->
        <div class="section">
            <h2>2️⃣ Database Tables</h2>
            
            <?php if (count($tables) > 0): ?>
                <div class="status-box success">
                    ✅ Found <?php echo count($tables); ?> tables
                </div>
                <table>
                    <tr>
                        <th>Table Name</th>
                        <th>Status</th>
                    </tr>
                    <?php 
                    $expected_tables = array(
                        'users', 'admin_users', 'news', 'admissions', 'staff', 
                        'events', 'gallery', 'contact_messages', 'subjects', 'students'
                    );
                    
                    foreach ($expected_tables as $table):
                        $exists = in_array($table, $tables);
                    ?>
                        <tr>
                            <td><?php echo $table; ?></td>
                            <td>
                                <?php if ($exists): ?>
                                    <span style="color: green;">✅ Present</span>
                                <?php else: ?>
                                    <span style="color: red;">❌ Missing</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <div class="status-box error">
                    ❌ No tables found - Database may not be imported
                </div>
                <div class="next-steps">
                    <h3>📊 Import Database:</h3>
                    <ol>
                        <li>Log in to InfinityFree Control Panel</li>
                        <li>Go to: <strong>phpMyAdmin</strong></li>
                        <li>Select database: <strong>if12345_aljumahtz</strong></li>
                        <li>Click: <strong>Import</strong> tab</li>
                        <li>Upload <strong>setup-database.sql</strong></li>
                        <li>Click: <strong>Go</strong></li>
                        <li>Refresh this page</li>
                    </ol>
                </div>
            <?php endif; ?>
        </div>

        <!-- Configuration Files -->
        <div class="section">
            <h2>3️⃣ Configuration Files</h2>
            
            <?php 
            $config_exists = file_exists('config/db_config.php');
            $env_exists = file_exists('config/environment.php');
            ?>
            
            <div class="status-box <?php echo $config_exists ? 'success' : 'error'; ?>">
                <?php echo $config_exists ? '✅' : '❌'; ?> config/db_config.php
            </div>
            
            <div class="status-box <?php echo $env_exists ? 'success' : 'error'; ?>">
                <?php echo $env_exists ? '✅' : '❌'; ?> config/environment.php
            </div>
        </div>

        <!-- System Status -->
        <div class="section">
            <h2>4️⃣ System Status</h2>
            
            <?php 
            $all_good = ($connection_status[0] === '✅') && count($tables) >= 5;
            ?>
            
            <?php if ($all_good): ?>
                <div class="status-box success">
                    ✅ System is ready to use!
                </div>
                
                <div class="next-steps">
                    <h3>🎉 Your system is live!</h3>
                    <ol>
                        <li>Visit homepage: <a href="index.html" target="_blank">Home</a></li>
                        <li>Test login: <a href="user/login.php" target="_blank">User Login</a></li>
                        <li>Admin panel: <a href="login.php" target="_blank">Admin Login</a></li>
                        <li>Default credentials: admin / admin123</li>
                    </ol>
                </div>
            <?php else: ?>
                <div class="status-box error">
                    ⚠️ System needs configuration
                </div>
                
                <div class="next-steps">
                    <h3>📋 Setup Checklist:</h3>
                    <ol>
                        <li><?php echo $connection_status[0] === '✅' ? '✅' : '❌'; ?> Database connected</li>
                        <li><?php echo (count($tables) > 0) ? '✅' : '❌'; ?> Tables created</li>
                        <li><?php echo $config_exists ? '✅' : '❌'; ?> config/db_config.php exists</li>
                        <li><?php echo $env_exists ? '✅' : '❌'; ?> config/environment.php exists</li>
                    </ol>
                </div>
            <?php endif; ?>
        </div>

        <!-- Environment Variables -->
        <div class="section">
            <h2>5️⃣ Environment Variables (InfinityFree Panel)</h2>
            <p>These are set in: <strong>Advanced > Environment Variables</strong> (if available)</p>
            <div class="config-display">
DB_HOST=localhost<br>
DB_USER=if12345_user<br>
DB_PASSWORD=your_password<br>
DB_NAME=if12345_aljumahtz<br>
NODE_ENV=production
            </div>
        </div>

        <!-- Helpful Links -->
        <div class="section">
            <h2>📚 Helpful Resources</h2>
            <p>
                <button onclick="window.location.href='index.html'">🏠 Homepage</button>
                <button onclick="window.location.href='register.php'">📝 Register</button>
                <button onclick="window.location.href='user/login.php'">🔐 User Login</button>
                <button onclick="window.location.href='login.php'">👨‍💼 Admin Login</button>
                <button class="btn-success" onclick="window.location.reload()">🔄 Refresh</button>
            </p>
        </div>

        <!-- Support -->
        <div class="section" style="text-align: center; color: #666;">
            <p>🌟 Aljumahtz School System</p>
            <p>Hosted on InfinityFree</p>
            <p style="font-size: 12px; margin-top: 10px;">Last checked: <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
    </div>
</body>
</html>
