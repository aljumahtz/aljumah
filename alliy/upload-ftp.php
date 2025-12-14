<?php
/**
 * FTP Upload Helper for InfinityFree Deployment
 * This script helps you upload all files to InfinityFree via FTP
 */

// Your InfinityFree credentials
$ftp_host = 'ftp.infinityfree.com';
$ftp_user = 'if0_40558878';
$ftp_pass = 'Jumadaud2004';
$ftp_port = 21;
$remote_dir = '/htdocs/';

// Files to upload (relative to alliy folder)
$files_to_upload = [
    // Root PHP files
    'index.php',
    'register.php',
    'login.php',
    'export-database.php',
    'deploy.php',
    'deploy-step.php',
    '.htaccess',
    '.env.example',
    '.gitignore',
    'vercel.json',
    
    // Admin folder
    'admin/' => [
        'dashboard.php',
        'users.php',
        'news.php',
        'admissions.php',
        'staff.php',
        'events.php',
        'gallery.php',
        'contacts.php',
        'subjects.php',
        'students.php',
        'settings.php',
        'profile.php',
        'logout.php',
        'add-user.php',
        'add-news.php',
        'add-admission.php',
        'add-staff.php',
        'add-event.php',
        'add-gallery.php',
        'add-subject.php',
        'add-student.php',
        'edit-user.php',
        'edit-news.php',
        'edit-staff.php',
        'edit-event.php',
        'delete-user.php',
        'delete-news.php',
        'delete-admission.php',
        'delete-staff.php',
        'delete-event.php',
        'delete-gallery.php',
        'delete-subject.php',
        'delete-student.php',
    ],
    
    // User folder
    'user/' => [
        'dashboard.php',
        'profile.php',
        'settings.php',
        'login.php',
        'logout.php',
        'apply.php',
        'applications.php',
    ],
    
    // Config folder
    'config/' => [
        'db_config.php',
        'environment.php',
        'functions.php',
    ],
    
    // Includes folder
    'includes/' => [
        'header.php',
        'footer.php',
        'navbar.php',
        'admin-sidebar.php',
    ],
    
    // CSS folder
    'css/' => [
        'style.css',
    ],
    
    // JS folder
    'js/' => [
        'main.js',
    ],
    
    // Images folder (keep existing images)
    'imgs/' => [],
    
    // Form folder
    'form/' => [],
];

// Function to connect via FTP
function connect_ftp() {
    global $ftp_host, $ftp_user, $ftp_pass, $ftp_port;
    
    $conn = @ftp_connect($ftp_host, $ftp_port);
    if (!$conn) {
        return ['error' => 'Could not connect to FTP server'];
    }
    
    $login = @ftp_login($conn, $ftp_user, $ftp_pass);
    if (!$login) {
        ftp_close($conn);
        return ['error' => 'FTP login failed'];
    }
    
    // Enable passive mode
    ftp_pasv($conn, true);
    
    return ['success' => true, 'connection' => $conn];
}

// Process upload request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'upload') {
        $result = connect_ftp();
        if (isset($result['error'])) {
            echo json_encode(['error' => $result['error']]);
            exit;
        }
        
        $conn = $result['connection'];
        $uploaded = 0;
        $failed = 0;
        
        // Upload files
        foreach ($files_to_upload as $file => $subfiles) {
            if (is_array($subfiles)) {
                // This is a directory
                $dir = $file;
                foreach ($subfiles as $subfile) {
                    $local_file = __DIR__ . '/' . $dir . $subfile;
                    $remote_file = $remote_dir . $dir . $subfile;
                    
                    if (file_exists($local_file)) {
                        if (ftp_put($conn, $remote_file, $local_file, FTP_BINARY)) {
                            $uploaded++;
                        } else {
                            $failed++;
                        }
                    }
                }
            } else {
                // This is a file
                $local_file = __DIR__ . '/' . $file;
                $remote_file = $remote_dir . $file;
                
                if (file_exists($local_file)) {
                    if (ftp_put($conn, $remote_file, $local_file, FTP_BINARY)) {
                        $uploaded++;
                    } else {
                        $failed++;
                    }
                }
            }
        }
        
        ftp_close($conn);
        
        echo json_encode([
            'success' => true,
            'uploaded' => $uploaded,
            'failed' => $failed,
            'total' => $uploaded + $failed
        ]);
        exit;
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>InfinityFree FTP Upload</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container { 
            max-width: 800px; 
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
        header h1 { font-size: 24px; margin-bottom: 10px; }
        .content { padding: 30px; }
        .info-box {
            padding: 20px;
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .info-box strong { color: #667eea; display: block; margin-bottom: 5px; }
        .file-list {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 5px;
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 20px;
            padding: 15px;
        }
        .file-list ul { list-style: none; }
        .file-list li { padding: 8px 0; border-bottom: 1px solid #eee; }
        .file-list li:before { content: "📄 "; margin-right: 8px; }
        .file-list li.folder:before { content: "📁 "; }
        .button-group {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 30px;
        }
        button {
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-upload {
            background: #4caf50;
            color: white;
        }
        .btn-upload:hover { 
            background: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
        }
        .btn-manual {
            background: #667eea;
            color: white;
        }
        .btn-manual:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .status {
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            display: none;
        }
        .status.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            display: block;
        }
        .status.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            display: block;
        }
        .progress {
            width: 100%;
            height: 20px;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 20px;
            display: none;
        }
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            width: 0%;
            transition: width 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            font-weight: bold;
        }
        .instructions {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .instructions h3 { color: #1565c0; margin-bottom: 10px; }
        .instructions ol { margin-left: 20px; }
        .instructions li { margin-bottom: 8px; }
        code {
            background: #f0f0f0;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
        .footer {
            padding: 20px;
            background: #f8f9fa;
            text-align: center;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>📤 Upload to InfinityFree</h1>
            <p>Aljumahtz School System</p>
        </header>

        <div class="content">
            <div class="info-box">
                <strong>✓ FTP Credentials Ready</strong>
                <p style="margin-top: 8px; font-size: 14px;">
                    Account: <code>if0_40558878</code> | 
                    Host: <code>ftp.infinityfree.com</code> | 
                    Upload to: <code>/htdocs/</code>
                </p>
            </div>

            <div class="instructions">
                <h3>📝 Upload Instructions</h3>
                <p style="margin-bottom: 10px;"><strong>Option 1: Automatic Upload (Recommended)</strong></p>
                <ol>
                    <li>Make sure database already exists on InfinityFree</li>
                    <li>Click "Upload All Files" button below</li>
                    <li>Wait for upload to complete</li>
                    <li>Check status message</li>
                </ol>
                <p style="margin-top: 15px; margin-bottom: 10px;"><strong>Option 2: Manual FTP (FileZilla)</strong></p>
                <ol>
                    <li>Download FileZilla: https://filezilla-project.org</li>
                    <li>Host: ftp.infinityfree.com | User: if0_40558878 | Pass: Jumadaud2004</li>
                    <li>Drag all folders to /htdocs/ on remote server</li>
                    <li>Wait for all files to upload</li>
                </ol>
            </div>

            <h3 style="margin-bottom: 15px;">📋 Files to Upload</h3>
            <div class="file-list">
                <ul>
                    <li class="folder">admin/ (24 files)</li>
                    <li class="folder">user/ (7 files)</li>
                    <li class="folder">config/ (3 files)</li>
                    <li class="folder">includes/ (4 files)</li>
                    <li class="folder">css/ (1 file)</li>
                    <li class="folder">js/ (1 file)</li>
                    <li class="folder">imgs/ (existing images)</li>
                    <li class="folder">form/ (existing files)</li>
                    <li>index.php</li>
                    <li>register.php</li>
                    <li>login.php</li>
                    <li>export-database.php</li>
                    <li>deploy.php</li>
                    <li>setup-infinityfree.php</li>
                    <li>.htaccess</li>
                    <li>.env.example</li>
                </ul>
            </div>

            <div class="button-group">
                <button class="btn-upload" onclick="uploadAll()">📤 Upload All Files</button>
                <button class="btn-manual" onclick="manualUpload()">📖 Manual FTP Instructions</button>
            </div>

            <div class="progress">
                <div class="progress-bar" style="width: 0%;">0%</div>
            </div>

            <div class="status" id="status"></div>
        </div>

        <div class="footer">
            <p>Upload time depends on server speed. Typical: 2-5 minutes for all files</p>
            <p style="margin-top: 10px;">After upload, test at: https://if0_40558878.infinityfree.net</p>
        </div>
    </div>

    <script>
        function uploadAll() {
            const btn = event.target;
            const status = document.getElementById('status');
            const progress = document.querySelector('.progress');
            const progressBar = document.querySelector('.progress-bar');
            
            btn.disabled = true;
            btn.textContent = '⏳ Uploading...';
            progress.style.display = 'block';
            status.style.display = 'none';

            fetch('upload-ftp.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'action=upload'
            })
            .then(response => response.json())
            .then(data => {
                progress.style.display = 'none';
                btn.disabled = false;
                btn.textContent = '📤 Upload All Files';

                if (data.error) {
                    status.className = 'status error';
                    status.innerHTML = `<strong>❌ Error:</strong> ${data.error}`;
                } else if (data.success) {
                    const percent = Math.round((data.uploaded / data.total) * 100);
                    progressBar.style.width = percent + '%';
                    progressBar.textContent = percent + '%';
                    
                    status.className = 'status success';
                    status.innerHTML = `<strong>✅ Upload Complete!</strong><br>
                        Uploaded: ${data.uploaded}/${data.total} files<br>
                        Next: <a href="https://if0_40558878.infinityfree.net" target="_blank" style="color: #155724; text-decoration: underline;">Visit your website</a>`;
                }
            })
            .catch(error => {
                progress.style.display = 'none';
                btn.disabled = false;
                btn.textContent = '📤 Upload All Files';
                
                status.className = 'status error';
                status.innerHTML = `<strong>❌ Error:</strong> ${error.message}`;
            });
        }

        function manualUpload() {
            const instructions = `
MANUAL FTP UPLOAD INSTRUCTIONS
==============================

1. Download FileZilla (free): https://filezilla-project.org/

2. Open FileZilla and configure:
   - Host: ftp.infinityfree.com
   - Username: if0_40558878
   - Password: Jumadaud2004
   - Port: 21

3. Click "Quickconnect"

4. Navigate to /htdocs/ on remote server

5. From your local machine (c:\\xampp\\htdocs\\alliy):
   - Select all folders and files
   - Drag to /htdocs/ on remote server
   
6. Wait for all files to upload (should see green checkmarks)

7. After upload:
   - Edit config/db_config.php
   - Update database credentials
   - Upload updated file

8. Test at: https://if0_40558878.infinityfree.net

FOLDERS TO UPLOAD:
- admin/
- user/
- config/
- includes/
- css/
- js/
- imgs/
- form/

FILES TO UPLOAD:
- index.php
- register.php
- login.php
- export-database.php
- deploy.php
- deploy-step.php
- setup-infinityfree.php
- .htaccess
- .env.example
- .gitignore
- vercel.json
            `;
            
            alert(instructions);
        }
    </script>
</body>
</html>
