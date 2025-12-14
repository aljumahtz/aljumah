<?php
/**
 * MULTI-DEVICE ACCESS SETUP GUIDE
 * Aljumahtz School System
 */

// Detect and display current access information
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'];
$current_url = $protocol . $host;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multi-Device Access Setup</title>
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
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 30px;
        }
        h1 {
            color: #667eea;
            margin-bottom: 30px;
            text-align: center;
        }
        h2 {
            color: #764ba2;
            margin-top: 30px;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .setup-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .url-display {
            background: #fff3cd;
            border: 2px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            font-family: monospace;
            word-break: break-all;
        }
        .code-block {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            font-family: 'Courier New', monospace;
            overflow-x: auto;
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
        .warning {
            color: #fd7e14;
            font-weight: bold;
        }
        .info {
            color: #667eea;
            font-weight: bold;
        }
        .step {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #667eea;
        }
        .network-icon {
            font-size: 24px;
            margin-right: 10px;
        }
        button {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 5px;
        }
        button:hover {
            background: #764ba2;
        }
        .copy-code {
            background: #28a745;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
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
        <h1>🌐 Multi-Device Access Setup</h1>
        <p style="text-align: center; color: #666; margin-bottom: 30px;">
            Your Aljumahtz School system now works on ANY device, network, or location!
        </p>

        <!-- Current Access URLs -->
        <h2>📍 Your Current Access URLs</h2>
        <div class="setup-box">
            <p><span class="success">✓ Same Machine (Localhost):</span></p>
            <div class="url-display">
                http://localhost/alliy
            </div>
            <p style="margin-top: 15px;"><span class="info">ℹ️ Use this:</span> When using the same computer</p>
        </div>

        <div class="setup-box">
            <p><span class="success">✓ Current Network Address:</span></p>
            <div class="url-display" id="current-ip">
                <?php echo $current_url; ?>/alliy
            </div>
            <p style="margin-top: 15px;"><span class="info">ℹ️ Use this:</span> From other devices on your network</p>
        </div>

        <!-- Setup Instructions -->
        <h2>🚀 Setup Instructions</h2>

        <h3 style="color: #667eea; margin: 20px 0 10px;">Option 1: Local Network (Same WiFi/Network)</h3>
        <div class="step">
            <strong>Step 1:</strong> Find your computer's IP address
            <div class="code-block">
Windows: Open Command Prompt (CMD) and type:<br>
<span class="success">ipconfig</span><br>
<br>
Look for: IPv4 Address (e.g., 192.168.1.100)
            </div>
        </div>

        <div class="step">
            <strong>Step 2:</strong> On any device on the same network, open browser and visit:
            <div class="code-block">
http://[YOUR_IP]/alliy<br>
<br>
Example: <span class="success">http://192.168.1.100/alliy</span>
            </div>
        </div>

        <div class="step">
            <strong>Step 3:</strong> You should now see the Aljumahtz School homepage!
        </div>

        <h3 style="color: #667eea; margin: 20px 0 10px;">Option 2: Different Network/Internet</h3>
        <div class="step">
            <strong>For accessing from outside your network (home, mobile data, different location):</strong>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li>Use a VPN to connect to your main network</li>
                <li>Or deploy to a cloud server (AWS, Heroku, DigitalOcean)</li>
                <li>Or use port forwarding on your router (not recommended for production)</li>
            </ul>
        </div>

        <h3 style="color: #667eea; margin: 20px 0 10px;">Option 3: Cloud Server</h3>
        <div class="step">
            <strong>If hosting on cloud (AWS, DigitalOcean, etc):</strong>
            <div class="code-block">
Set environment variables on your server:<br>
<br>
DB_HOST=your-database-ip<br>
DB_USER=your-database-user<br>
DB_PASSWORD=your-database-password<br>
DB_NAME=aljumahtz_school<br>
<br>
Then access via: <span class="success">http://your-domain.com/alliy</span>
            </div>
        </div>

        <!-- Device Access Matrix -->
        <h2>📱 Access Matrix</h2>
        <table>
            <tr>
                <th>Device Type</th>
                <th>Location</th>
                <th>URL Format</th>
                <th>Status</th>
            </tr>
            <tr>
                <td>PC/Laptop</td>
                <td>Same Machine</td>
                <td>http://localhost/alliy</td>
                <td><span class="success">✓ Works</span></td>
            </tr>
            <tr>
                <td>Phone/Tablet</td>
                <td>Same Network</td>
                <td>http://192.168.1.100/alliy</td>
                <td><span class="success">✓ Works</span></td>
            </tr>
            <tr>
                <td>Another PC</td>
                <td>Same Network</td>
                <td>http://192.168.1.100/alliy</td>
                <td><span class="success">✓ Works</span></td>
            </tr>
            <tr>
                <td>Remote User</td>
                <td>Different Network</td>
                <td>VPN Required</td>
                <td><span class="warning">⚠ Needs Setup</span></td>
            </tr>
            <tr>
                <td>Cloud Access</td>
                <td>Anywhere</td>
                <td>http://domain.com/alliy</td>
                <td><span class="success">✓ Works</span></td>
            </tr>
        </table>

        <!-- Troubleshooting -->
        <h2>🔧 Troubleshooting</h2>

        <div class="setup-box">
            <p><strong>❌ Problem: "Cannot access from other device"</strong></p>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li>✓ Ensure both devices are on the same network (WiFi)</li>
                <li>✓ Check your firewall settings (allow port 80)</li>
                <li>✓ Verify Apache is running: XAMPP Control Panel → Apache should be "Running"</li>
                <li>✓ Double-check the IP address format (no spaces)</li>
            </ul>
        </div>

        <div class="setup-box">
            <p><strong>❌ Problem: "Database connection fails"</strong></p>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li>✓ MySQL must be running on the main server (XAMPP Control Panel → MySQL)</li>
                <li>✓ Remote devices cannot access MySQL directly (database must be on same machine as Apache)</li>
                <li>✓ All queries go through PHP on the main server</li>
            </ul>
        </div>

        <div class="setup-box">
            <p><strong>❌ Problem: "Pages load but no data"</strong></p>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li>✓ Run setup-database.php first on the main server</li>
                <li>✓ Visit: http://localhost/alliy/setup-database.php</li>
                <li>✓ Then try accessing from other devices</li>
            </ul>
        </div>

        <!-- Advanced Configuration -->
        <h2>⚙️ Advanced Configuration</h2>

        <h3 style="color: #667eea;">Dynamic URL System</h3>
        <div class="setup-box">
            <p>The system uses dynamic URL generation. All internal links automatically work on any device:</p>
            <div class="code-block">
/* config/environment.php automatically detects: */
<br>
- Protocol (http or https)<br>
- Host/IP address<br>
- Base directory (/alliy)<br>
<br>
You can use: <span class="success">&lt;?php echo url('user/login.php'); ?&gt;</span><br>
It generates correct URL for any device!
            </div>
        </div>

        <h3 style="color: #667eea;">Environment Variables (For Production)</h3>
        <div class="setup-box">
            <p>For cloud deployments, set these environment variables:</p>
            <div class="code-block">
DB_HOST=database-server-ip<br>
DB_USER=database-username<br>
DB_PASSWORD=database-password<br>
DB_NAME=aljumahtz_school
            </div>
        </div>

        <!-- Quick Start -->
        <h2>✨ Quick Start</h2>
        <div class="setup-box">
            <p style="margin-bottom: 15px;"><strong>For immediate testing:</strong></p>
            <ol style="margin-left: 20px;">
                <li>Make sure Apache and MySQL are running (XAMPP)</li>
                <li>Visit: <span class="code-block" style="display: inline-block; margin: 5px;">http://localhost/alliy</span></li>
                <li>To access from phone: Find your IP and visit: <span class="code-block" style="display: inline-block; margin: 5px;">http://YOUR_IP/alliy</span></li>
                <li>All features work automatically on any device!</li>
            </ol>
        </div>

        <!-- Footer -->
        <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center; color: #666;">
            <p>✅ System fully configured for multi-device access</p>
            <p style="font-size: 12px; margin-top: 10px;">Generated: <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
    </div>

    <script>
        // Copy URL to clipboard
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('✓ Copied to clipboard!');
            });
        }

        // Auto-detect IP from page load
        window.addEventListener('load', function() {
            console.log('✓ System is running on: ' + window.location.href);
            console.log('✓ Full URL: <?php echo $current_url; ?>/alliy');
        });
    </script>
</body>
</html>
