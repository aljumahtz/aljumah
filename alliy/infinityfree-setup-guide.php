<?php
/**
 * InfinityFree Auto-Configuration
 * Aljumahtz School System
 * 
 * Your InfinityFree Account Details:
 * Account: if0_40558878
 * Password: Jumadaud2004
 * 
 * Follow the steps below to deploy
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InfinityFree Deployment - Aljumahtz School</title>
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
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .header p {
            font-size: 16px;
            opacity: 0.9;
        }
        .content {
            padding: 40px;
        }
        .step {
            margin: 30px 0;
            padding: 25px;
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            border-radius: 5px;
        }
        .step h2 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 20px;
            display: flex;
            align-items: center;
        }
        .step-number {
            background: #667eea;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-weight: bold;
            font-size: 18px;
        }
        .step p, .step li {
            color: #333;
            line-height: 1.6;
            margin: 10px 0;
        }
        .step ol {
            margin-left: 20px;
        }
        .step li {
            margin: 8px 0;
        }
        .code-box {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            font-family: monospace;
            font-size: 13px;
            overflow-x: auto;
            border-left: 4px solid #ffd700;
        }
        .highlight {
            background: #fff3cd;
            border: 2px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            color: #856404;
        }
        .credentials {
            background: #d4edda;
            border: 2px solid #28a745;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .credentials h3 {
            color: #155724;
            margin-bottom: 15px;
        }
        .credentials-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #28a745;
            color: #155724;
        }
        .credentials-item:last-child {
            border-bottom: none;
        }
        .credentials-label {
            font-weight: bold;
        }
        .credentials-value {
            font-family: monospace;
            background: white;
            padding: 5px 10px;
            border-radius: 3px;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        button {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        button:hover {
            background: #764ba2;
        }
        .btn-secondary {
            background: #6c757d;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .btn-success {
            background: #28a745;
        }
        .btn-success:hover {
            background: #218838;
        }
        .ftp-instructions {
            background: #cfe2ff;
            border: 2px solid #0d6efd;
            padding: 20px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .ftp-instructions h4 {
            color: #0d6efd;
            margin-bottom: 15px;
        }
        .ftp-instructions p {
            color: #084298;
            margin: 10px 0;
        }
        .checklist {
            list-style: none;
            margin: 15px 0;
        }
        .checklist li {
            padding: 10px;
            margin: 5px 0;
            background: white;
            border-left: 4px solid #667eea;
            display: flex;
            align-items: center;
        }
        .checklist li:before {
            content: "☐";
            margin-right: 10px;
            font-size: 20px;
            color: #667eea;
        }
        .success-box {
            background: #d4edda;
            border-left: 4px solid #28a745;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            color: #155724;
        }
        .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            color: #856404;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            background: white;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        table th {
            background: #667eea;
            color: white;
            font-weight: bold;
        }
        table tr:nth-child(even) {
            background: #f8f9fa;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚀 InfinityFree Deployment Setup</h1>
            <p>Aljumahtz School System - Complete Guide</p>
        </div>

        <div class="content">
            <!-- Your Credentials -->
            <div class="credentials">
                <h3>✅ Your InfinityFree Account</h3>
                <div class="credentials-item">
                    <span class="credentials-label">Account:</span>
                    <span class="credentials-value">if0_40558878</span>
                </div>
                <div class="credentials-item">
                    <span class="credentials-label">Password:</span>
                    <span class="credentials-value">Jumadaud2004</span>
                </div>
                <div class="credentials-item">
                    <span class="credentials-label">Panel Login:</span>
                    <span class="credentials-value"><a href="https://www.infinityfree.com/acc/profile" target="_blank" style="color: #155724;">https://cp.infinityfree.net</a></span>
                </div>
            </div>

            <!-- Step 1: Login to Panel -->
            <div class="step">
                <h2>
                    <span class="step-number">1</span>
                    Login to InfinityFree Control Panel
                </h2>
                <ol class="checklist">
                    <li>Visit: <a href="https://cp.infinityfree.net" target="_blank">https://cp.infinityfree.net</a></li>
                    <li>Username: <code>if0_40558878</code></li>
                    <li>Password: <code>Jumadaud2004</code></li>
                    <li>Click: <strong>Log In</strong></li>
                </ol>
                <button onclick="window.open('https://cp.infinityfree.net', '_blank')">📱 Open Control Panel</button>
            </div>

            <!-- Step 2: Create Database -->
            <div class="step">
                <h2>
                    <span class="step-number">2</span>
                    Create MySQL Database
                </h2>
                <p>In the Control Panel:</p>
                <ol>
                    <li>Find: <strong>MySQL</strong> section</li>
                    <li>Click: <strong>Create Database</strong></li>
                    <li>Database name: <code>if0_40558878_aljumahtz</code></li>
                    <li>Save the credentials shown</li>
                </ol>
                
                <div class="highlight">
                    <strong>📝 Important:</strong> Note these credentials exactly as shown:
                    <div class="code-box">
Host: localhost
Database: if0_40558878_aljumahtz
Username: if0_40558878_user
Password: [Set yourself]
                    </div>
                </div>
            </div>

            <!-- Step 3: Get FTP Credentials -->
            <div class="step">
                <h2>
                    <span class="step-number">3</span>
                    Get FTP Credentials
                </h2>
                <p>In the Control Panel:</p>
                <ol>
                    <li>Go to: <strong>FTP File Manager</strong> or <strong>FTP Accounts</strong></li>
                    <li>Note down:
                        <div class="code-box">
FTP Host: ftpXX.infinityfree.com (find in panel)
FTP Username: if0_40558878
FTP Password: Jumadaud2004
FTP Port: 21
                        </div>
                    </li>
                </ol>
                
                <div class="ftp-instructions">
                    <h4>📁 Using FileZilla (Recommended)</h4>
                    <p>1. Download: <a href="https://filezilla-project.org/" target="_blank">FileZilla</a></p>
                    <p>2. Open FileZilla and enter:</p>
                    <div class="code-box">
Host: ftpXX.infinityfree.com
Username: if0_40558878
Password: Jumadaud2004
Port: 21
                    </div>
                    <p>3. Click: <strong>Quickconnect</strong></p>
                </div>
            </div>

            <!-- Step 4: Upload Files -->
            <div class="step">
                <h2>
                    <span class="step-number">4</span>
                    Upload System Files via FTP
                </h2>
                <p>In FileZilla:</p>
                <ol>
                    <li>On left side: Locate your local <code>/alliy</code> folder</li>
                    <li>On right side: Navigate to <code>/htdocs/</code></li>
                    <li>Drag and drop all files to <code>/htdocs/</code></li>
                    <li>Wait for upload to complete (may take 2-5 minutes)</li>
                </ol>
                
                <div class="warning-box">
                    <strong>⚠️ Important:</strong>
                    <ul style="margin-left: 20px; margin-top: 10px;">
                        <li>Upload ALL files and folders</li>
                        <li>Keep folder structure: admin/, user/, config/, css/, js/, imgs/, includes/</li>
                        <li>Include: .htaccess, .env.example, .gitignore</li>
                        <li>Do NOT upload: node_modules, .git, .vercel</li>
                    </ul>
                </div>

                <p><strong>Files to upload:</strong></p>
                <table>
                    <tr>
                        <th>File/Folder</th>
                        <th>Include?</th>
                        <th>Purpose</th>
                    </tr>
                    <tr>
                        <td>index.html</td>
                        <td>✅ YES</td>
                        <td>Homepage</td>
                    </tr>
                    <tr>
                        <td>config/</td>
                        <td>✅ YES</td>
                        <td>Database config</td>
                    </tr>
                    <tr>
                        <td>user/</td>
                        <td>✅ YES</td>
                        <td>User pages</td>
                    </tr>
                    <tr>
                        <td>admin/</td>
                        <td>✅ YES</td>
                        <td>Admin pages</td>
                    </tr>
                    <tr>
                        <td>css/</td>
                        <td>✅ YES</td>
                        <td>Styles</td>
                    </tr>
                    <tr>
                        <td>js/</td>
                        <td>✅ YES</td>
                        <td>JavaScript</td>
                    </tr>
                    <tr>
                        <td>imgs/</td>
                        <td>✅ YES</td>
                        <td>Images</td>
                    </tr>
                    <tr>
                        <td>.htaccess</td>
                        <td>✅ YES</td>
                        <td>URL rewriting</td>
                    </tr>
                    <tr>
                        <td>node_modules/</td>
                        <td>❌ NO</td>
                        <td>Not needed</td>
                    </tr>
                </table>
            </div>

            <!-- Step 5: Import Database -->
            <div class="step">
                <h2>
                    <span class="step-number">5</span>
                    Import Database
                </h2>
                <p>In the Control Panel:</p>
                <ol>
                    <li>Go to: <strong>phpMyAdmin</strong></li>
                    <li>Select your database: <code>if0_40558878_aljumahtz</code></li>
                    <li>Click: <strong>Import</strong> tab</li>
                    <li>Upload file: <code>setup-database.sql</code> (from your local backup)</li>
                    <li>Click: <strong>Go</strong></li>
                    <li>Wait for import to complete</li>
                </ol>

                <div class="highlight">
                    <strong>🔍 Don't have the SQL file?</strong>
                    <p>Export from localhost:</p>
                    <ol style="margin-left: 20px;">
                        <li>Open: http://localhost/phpmyadmin</li>
                        <li>Select: aljumahtz_school database</li>
                        <li>Click: Export → SQL → Go</li>
                        <li>Save as: setup-database.sql</li>
                    </ol>
                </div>
            </div>

            <!-- Step 6: Configure System -->
            <div class="step">
                <h2>
                    <span class="step-number">6</span>
                    Update Configuration Files
                </h2>
                <p>Use FileZilla to edit:</p>
                <ol>
                    <li>Right-click: <code>config/environment.php</code></li>
                    <li>Select: <strong>Edit</strong></li>
                    <li>Update database credentials:</li>
                </ol>

                <div class="code-box">
&lt;?php
$db_config = array(
    'host' => 'localhost',
    'user' => 'if0_40558878_user',        // YOUR DB USER
    'password' => '[YOUR_DB_PASSWORD]',    // YOUR DB PASSWORD
    'database' => 'if0_40558878_aljumahtz', // YOUR DB NAME
    'charset' => 'utf8mb4'
);
?&gt;
                </div>

                <p style="margin-top: 15px;">Also check: <code>config/db_config.php</code> (should already work)</p>
            </div>

            <!-- Step 7: Test Installation -->
            <div class="step">
                <h2>
                    <span class="step-number">7</span>
                    Test Your Installation
                </h2>
                <p>Your domain will be: <code>if0_40558878.infinityfree.net</code></p>
                <p>Visit these URLs to test:</p>
                
                <ul class="checklist">
                    <li><a href="javascript:void(0)" onclick="alert('Your domain: if0_40558878.infinityfree.net')">Homepage: if0_40558878.infinityfree.net</a></li>
                    <li>Registration: if0_40558878.infinityfree.net/register.php</li>
                    <li>User Login: if0_40558878.infinityfree.net/user/login.php</li>
                    <li>Admin Login: if0_40558878.infinityfree.net/login.php</li>
                    <li>Setup Helper: if0_40558878.infinityfree.net/setup-infinityfree.php</li>
                </ul>

                <div class="success-box">
                    <strong>✅ If you see:</strong>
                    <ul style="margin-left: 20px; margin-top: 10px;">
                        <li>Homepage with logo and menu ✓</li>
                        <li>CSS styles applied correctly ✓</li>
                        <li>Images displayed ✓</li>
                        <li>Forms working ✓</li>
                        <li>Database connected ✓</li>
                    </ul>
                    <p style="margin-top: 15px;">Then you're ready to go! 🎉</p>
                </div>
            </div>

            <!-- Step 8: Create Admin Account -->
            <div class="step">
                <h2>
                    <span class="step-number">8</span>
                    Create Admin Account
                </h2>
                <p>Visit setup page:</p>
                <code>if0_40558878.infinityfree.net/setup-test-users.php</code>
                
                <p style="margin-top: 15px;">This creates test accounts:</p>
                <table>
                    <tr>
                        <th>Account Type</th>
                        <th>Username</th>
                        <th>Password</th>
                    </tr>
                    <tr>
                        <td>Admin</td>
                        <td>admin</td>
                        <td>admin123</td>
                    </tr>
                    <tr>
                        <td>User 1</td>
                        <td>johndoe</td>
                        <td>password123</td>
                    </tr>
                    <tr>
                        <td>User 2</td>
                        <td>janesmith</td>
                        <td>password456</td>
                    </tr>
                </table>

                <div class="warning-box">
                    <strong>⚠️ Security:</strong> Change these passwords after testing!
                </div>
            </div>

            <!-- Troubleshooting -->
            <div class="step">
                <h2>
                    <span class="step-number">?</span>
                    Troubleshooting
                </h2>
                
                <h3 style="color: #667eea; margin-top: 15px;">❌ "Database connection error"</h3>
                <ul style="margin-left: 20px;">
                    <li>Verify credentials in config/environment.php</li>
                    <li>Check database name: if0_40558878_aljumahtz (not aljumahtz_school)</li>
                    <li>Try accessing: setup-infinityfree.php</li>
                </ul>

                <h3 style="color: #667eea; margin-top: 15px;">❌ "404 Page not found"</h3>
                <ul style="margin-left: 20px;">
                    <li>Verify files uploaded to /htdocs/</li>
                    <li>Check folder structure preserved</li>
                    <li>Try accessing: index.html directly</li>
                </ul>

                <h3 style="color: #667eea; margin-top: 15px;">❌ "Upload timeout"</h3>
                <ul style="margin-left: 20px;">
                    <li>Upload in smaller batches (50 files max)</li>
                    <li>Compress files first, then extract on server</li>
                    <li>Or use InfinityFree File Manager instead of FTP</li>
                </ul>

                <h3 style="color: #667eea; margin-top: 15px;">❌ "Setup page shows errors"</h3>
                <ul style="margin-left: 20px;">
                    <li>Visit: setup-infinityfree.php</li>
                    <li>Follow instructions on that page</li>
                    <li>May need to re-import database</li>
                </ul>
            </div>

            <!-- Summary -->
            <div class="step" style="background: #d4edda; border-left-color: #28a745;">
                <h2 style="color: #155724;">
                    <span class="step-number" style="background: #28a745;">✓</span>
                    Deployment Summary
                </h2>
                <p>After completing all steps:</p>
                <ul style="margin-left: 20px;">
                    <li>✅ Files uploaded to InfinityFree</li>
                    <li>✅ Database created and populated</li>
                    <li>✅ Configuration updated</li>
                    <li>✅ System accessible at: if0_40558878.infinityfree.net</li>
                    <li>✅ Admin account created</li>
                    <li>✅ Ready for users!</li>
                </ul>
            </div>

            <!-- Next Steps -->
            <div class="step">
                <h2>
                    <span class="step-number">🚀</span>
                    Next Steps
                </h2>
                <ol>
                    <li>Change default passwords</li>
                    <li>Delete test users (keep admin)</li>
                    <li>Upload school logo/branding</li>
                    <li>Configure email notifications</li>
                    <li>Train staff members</li>
                    <li>Invite students to register</li>
                    <li>Monitor system activity</li>
                    <li>Regular backups</li>
                </ol>

                <div class="button-group">
                    <button class="btn-success" onclick="window.open('https://cp.infinityfree.net', '_blank')">📱 Go to Control Panel</button>
                    <button onclick="window.print()">🖨️ Print Guide</button>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>🌟 Aljumahtz School System - Deployed on InfinityFree</p>
            <p>For support: Visit InfinityFree support or contact system administrator</p>
            <p style="font-size: 12px; margin-top: 10px;">Generated: <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
    </div>
</body>
</html>
