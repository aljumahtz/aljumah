<?php
/**
 * Automated InfinityFree Deployment Helper
 * This script prepares and validates everything for deployment
 */

session_start();

if (!isset($_SESSION['deployment_step'])) {
    $_SESSION['deployment_step'] = 1;
}

$account = 'if0_40558878';
$password = 'Jumadaud2004';
$domain = $account . '.infinityfree.net';
$database = $account . '_aljumahtz';
$db_user = $account . '_user';
$ftp_host = 'ftp.infinityfree.com';
$ftp_user = $account;
$ftp_pass = $password;

// Deployment steps
$steps = [
    1 => [
        'title' => 'Pre-Deployment Checklist',
        'tasks' => [
            '✓ Have your InfinityFree account ready (if0_40558878)',
            '✓ Download FileZilla (free FTP client)',
            '✓ Have all system files ready to upload',
            '✓ Export database SQL backup',
        ]
    ],
    2 => [
        'title' => 'Create Database on InfinityFree',
        'tasks' => [
            '1. Login to control panel: https://cp.infinityfree.net',
            '2. Database → MySQL → Create',
            '3. Database name: if0_40558878_aljumahtz',
            '4. Username: if0_40558878_user',
            '5. Password: (generate strong password, save it)',
            '6. Click Create',
        ]
    ],
    3 => [
        'title' => 'Download & Prepare Files',
        'tasks' => [
            '1. Download export-database.php backup (click button below)',
            '2. Export database by opening: http://localhost/alliy/export-database.php',
            '3. Save as: aljumahtz_backup.sql',
            '4. Prepare all system files for upload',
        ]
    ],
    4 => [
        'title' => 'Configure FTP Connection',
        'tasks' => [
            'FTP Host: ftp.infinityfree.com',
            'FTP User: if0_40558878',
            'FTP Pass: Jumadaud2004',
            'Port: 21 (standard FTP) or 990 (SFTP)',
            'Upload to: /htdocs/',
        ]
    ],
    5 => [
        'title' => 'Upload Files via FileZilla',
        'tasks' => [
            '1. Open FileZilla',
            '2. File → Site Manager → New Site',
            '3. Configure as shown in previous step',
            '4. Connect',
            '5. Drag and drop all folders to /htdocs/',
            '6. Wait for upload to complete',
        ]
    ],
    6 => [
        'title' => 'Import Database',
        'tasks' => [
            '1. Go to: https://cp.infinityfree.net',
            '2. phpMyAdmin',
            '3. Select: if0_40558878_aljumahtz',
            '4. Import tab',
            '5. Choose aljumahtz_backup.sql file',
            '6. Click Import',
            '7. Wait for completion message',
        ]
    ],
    7 => [
        'title' => 'Configure Database Connection',
        'tasks' => [
            '1. Edit: config/db_config.php',
            '2. Update DB_SERVER: localhost',
            '3. Update DB_USER: if0_40558878_user',
            '4. Update DB_PASS: (your generated password)',
            '5. Update DB_NAME: if0_40558878_aljumahtz',
            '6. Save and upload via FTP',
        ]
    ],
    8 => [
        'title' => 'Test Your System',
        'tasks' => [
            '1. Visit: https://if0_40558878.infinityfree.net',
            '2. Check homepage loads',
            '3. Test Register page',
            '4. Test User Login',
            '5. Test Admin Login (admin / admin123)',
            '6. Check all admin pages',
            '7. If errors, check setup-infinityfree.php',
        ]
    ],
];

?>
<!DOCTYPE html>
<html>
<head>
    <title>InfinityFree Deployment Helper</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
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
            overflow: hidden;
        }
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        header h1 { font-size: 28px; margin-bottom: 10px; }
        header p { font-size: 14px; opacity: 0.9; }
        .account-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            padding: 20px;
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
        }
        .info-box {
            padding: 15px;
            background: white;
            border-left: 4px solid #667eea;
            border-radius: 5px;
        }
        .info-box strong { display: block; color: #667eea; margin-bottom: 5px; }
        .info-box code { 
            background: #f0f0f0; 
            padding: 5px 10px; 
            border-radius: 3px;
            font-family: monospace;
            word-break: break-all;
        }
        .content { padding: 30px; }
        .progress-bar {
            display: flex;
            gap: 5px;
            margin-bottom: 30px;
        }
        .step-indicator {
            flex: 1;
            height: 8px;
            background: #e0e0e0;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .step-indicator.active { 
            background: #667eea; 
            height: 10px;
        }
        .step-indicator.completed { 
            background: #4caf50; 
        }
        .step-content {
            display: none;
            animation: fadeIn 0.3s;
        }
        .step-content.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        .step-title {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .step-title::before {
            content: attr(data-step);
            background: #667eea;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .tasks {
            list-style: none;
            margin-bottom: 20px;
        }
        .tasks li {
            padding: 12px;
            margin-bottom: 10px;
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            border-radius: 5px;
            line-height: 1.6;
        }
        .tasks li:before {
            content: "→ ";
            color: #667eea;
            font-weight: bold;
            margin-right: 8px;
        }
        .buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 30px;
        }
        button {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: bold;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover { 
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary {
            background: #e0e0e0;
            color: #333;
        }
        .btn-secondary:hover { 
            background: #d0d0d0;
        }
        .btn-success {
            background: #4caf50;
            color: white;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-info {
            background: #e3f2fd;
            color: #1565c0;
            border-left: 4px solid #1565c0;
        }
        .alert-warning {
            background: #fff3e0;
            color: #e65100;
            border-left: 4px solid #e65100;
        }
        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }
        .footer {
            padding: 20px;
            background: #f8f9fa;
            text-align: center;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }
        .completed {
            background: #e8f5e9 !important;
            border-left-color: #4caf50 !important;
        }
        code {
            background: #f0f0f0;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🚀 InfinityFree Deployment</h1>
            <p>Aljumahtz School System - Step by Step Guide</p>
        </header>

        <div class="account-info">
            <div class="info-box">
                <strong>Account ID:</strong>
                <code><?php echo $account; ?></code>
            </div>
            <div class="info-box">
                <strong>Password:</strong>
                <code><?php echo str_repeat('•', strlen($password)); ?></code>
            </div>
            <div class="info-box">
                <strong>Domain:</strong>
                <code><?php echo $domain; ?></code>
            </div>
            <div class="info-box">
                <strong>Database:</strong>
                <code><?php echo $database; ?></code>
            </div>
        </div>

        <div class="content">
            <div class="progress-bar">
                <?php for ($i = 1; $i <= 8; $i++): ?>
                    <div class="step-indicator <?php echo $i <= $_SESSION['deployment_step'] ? 'active' : ''; ?> <?php echo $i < $_SESSION['deployment_step'] ? 'completed' : ''; ?>" 
                         onclick="jumpToStep(<?php echo $i; ?>)" title="Step <?php echo $i; ?>"></div>
                <?php endfor; ?>
            </div>

            <div class="alert alert-info">
                <strong>📋 Estimated Time:</strong> 30-40 minutes total | 
                <strong>Current Step:</strong> <?php echo $_SESSION['deployment_step']; ?> / 8
            </div>

            <?php for ($step = 1; $step <= 8; $step++): ?>
                <div class="step-content <?php echo $step === $_SESSION['deployment_step'] ? 'active' : ''; ?>" id="step-<?php echo $step; ?>">
                    <div class="step-title" data-step="<?php echo $step; ?>">
                        <?php echo $steps[$step]['title']; ?>
                    </div>

                    <?php if ($step === 1): ?>
                        <div class="alert alert-warning">
                            ⚠️ Before you start, make sure you have everything ready. This is a one-time setup.
                        </div>
                    <?php elseif ($step === 3): ?>
                        <div class="alert alert-success">
                            ✓ Click the button below to download your database backup
                        </div>
                    <?php elseif ($step === 6): ?>
                        <div class="alert alert-info">
                            ℹ️ Make sure you have the backup SQL file ready before proceeding
                        </div>
                    <?php elseif ($step === 8): ?>
                        <div class="alert alert-success">
                            🎉 Final step! Your system will be live at: <code><?php echo 'https://' . $domain; ?></code>
                        </div>
                    <?php endif; ?>

                    <ul class="tasks">
                        <?php foreach ($steps[$step]['tasks'] as $task): ?>
                            <li><?php echo $task; ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <?php if ($step === 3): ?>
                        <div class="buttons">
                            <a href="export-database.php" class="btn-primary" download>
                                📥 Download Database Backup
                            </a>
                        </div>
                    <?php elseif ($step === 2): ?>
                        <div class="buttons">
                            <a href="https://cp.infinityfree.net" target="_blank" class="btn-primary">
                                🔗 Open Control Panel
                            </a>
                        </div>
                    <?php elseif ($step === 8): ?>
                        <div class="buttons">
                            <a href="https://<?php echo $domain; ?>" target="_blank" class="btn-success">
                                🌍 Visit Your Website
                            </a>
                            <a href="https://<?php echo $domain; ?>/setup-infinityfree.php" target="_blank" class="btn-primary">
                                🔧 System Checker
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endfor; ?>

            <div class="buttons">
                <button onclick="previousStep()" class="btn-secondary">← Previous Step</button>
                <button onclick="nextStep()" class="btn-primary">Next Step →</button>
            </div>
        </div>

        <div class="footer">
            <p><strong>Need Help?</strong> Check <code>setup-infinityfree.php</code> on your live server for troubleshooting</p>
            <p style="margin-top: 10px; font-size: 12px;">Estimated Deployment Time: 38 minutes | Your domain: if0_40558878.infinityfree.net</p>
        </div>
    </div>

    <script>
        function nextStep() {
            let current = <?php echo $_SESSION['deployment_step']; ?>;
            if (current < 8) {
                jumpToStep(current + 1);
            }
        }

        function previousStep() {
            let current = <?php echo $_SESSION['deployment_step']; ?>;
            if (current > 1) {
                jumpToStep(current - 1);
            }
        }

        function jumpToStep(step) {
            // Hide all steps
            for (let i = 1; i <= 8; i++) {
                document.getElementById('step-' + i).classList.remove('active');
            }
            // Show selected step
            document.getElementById('step-' + step).classList.add('active');
            
            // Update progress bar
            const indicators = document.querySelectorAll('.step-indicator');
            indicators.forEach((ind, idx) => {
                if (idx + 1 <= step) {
                    ind.classList.add('active');
                    if (idx + 1 < step) ind.classList.add('completed');
                } else {
                    ind.classList.remove('active', 'completed');
                }
            });

            // Save step via AJAX
            fetch('deploy-step.php?step=' + step);
        }
    </script>
</body>
</html>
