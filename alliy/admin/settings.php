<?php
/**
 * Admin - Settings
 */
session_start();
include '../config/db_config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$message = '';
$message_type = '';

// Handle password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'change_password') {
    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    // Get current password hash
    $result = $conn->query("SELECT password FROM admin_users WHERE id = {$_SESSION['admin_id']}");
    $user = $result->fetch_assoc();
    
    // Verify current password
    if (password_verify($current_password, $user['password'])) {
        if ($new_password === $confirm_password) {
            if (strlen($new_password) >= 6) {
                $hashed = password_hash($new_password, PASSWORD_BCRYPT);
                $stmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
                $stmt->bind_param("si", $hashed, $_SESSION['admin_id']);
                
                if ($stmt->execute()) {
                    $message = 'Neno la siri limebadilishwa!';
                    $message_type = 'success';
                } else {
                    $message = 'Error: ' . $stmt->error;
                    $message_type = 'error';
                }
                $stmt->close();
            } else {
                $message = 'Neno la siri lazima liwe na angalau herufi 6.';
                $message_type = 'error';
            }
        } else {
            $message = 'Nenosiri mpya na uthibitisho haulingani.';
            $message_type = 'error';
        }
    } else {
        $message = 'Neno la siri halisi silioko sahihi.';
        $message_type = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mipango - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }
        .admin-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
        }
        .sidebar h2 {
            margin-bottom: 30px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            margin-bottom: 10px;
        }
        .sidebar a.active {
            background-color: #667eea;
        }
        .main-content {
            padding: 30px;
        }
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .settings-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 600px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            font-family: Arial, sans-serif;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        .btn-submit {
            padding: 12px 30px;
            background-color: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-submit:hover {
            background-color: #229954;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .section {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid #eee;
        }
        .section:last-child {
            border-bottom: none;
        }
        .section h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h2><i class="fas fa-cog"></i> Admin</h2>
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="settings.php" class="active"><i class="fas fa-sliders-h"></i> Mipango</a>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>Mipango ya Ziada</h1>
            </div>

            <div class="settings-container">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- Change Password Section -->
                <div class="section">
                    <h3><i class="fas fa-lock"></i> Badilisha Neno la Siri</h3>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="change_password">

                        <div class="form-group">
                            <label for="current_password">Neno la siri halisi *</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>

                        <div class="form-group">
                            <label for="new_password">Neno la siri mpya *</label>
                            <input type="password" id="new_password" name="new_password" required minlength="6">
                            <small style="color: #666;">Angalau herufi 6</small>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Uthibitishe neno la siri mpya *</label>
                            <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                        </div>

                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Badilisha Neno la Siri
                        </button>
                    </form>
                </div>

                <!-- Account Information -->
                <div class="section">
                    <h3><i class="fas fa-user"></i> Taarifa za Akaunti</h3>
                    <?php
                    $admin_result = $conn->query("SELECT username, email, first_name, role, created_at FROM admin_users WHERE id = {$_SESSION['admin_id']}");
                    $admin = $admin_result->fetch_assoc();
                    ?>
                    <div class="form-group">
                        <label>Jina la Mtumiaji</label>
                        <p style="padding: 12px; background-color: #f5f5f5; border-radius: 5px; color: #666;">
                            <?php echo htmlspecialchars($admin['username']); ?>
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Barua pepe</label>
                        <p style="padding: 12px; background-color: #f5f5f5; border-radius: 5px; color: #666;">
                            <?php echo htmlspecialchars($admin['email']); ?>
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Jina Kamili</label>
                        <p style="padding: 12px; background-color: #f5f5f5; border-radius: 5px; color: #666;">
                            <?php echo htmlspecialchars($admin['first_name'] ?? 'N/A'); ?>
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Jukumu</label>
                        <p style="padding: 12px; background-color: #f5f5f5; border-radius: 5px; color: #666;">
                            <?php echo htmlspecialchars(ucfirst($admin['role'])); ?>
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Akaunti Imetengenezwa</label>
                        <p style="padding: 12px; background-color: #f5f5f5; border-radius: 5px; color: #666;">
                            <?php echo date('d M Y', strtotime($admin['created_at'])); ?>
                        </p>
                    </div>
                </div>

                <!-- Help Section -->
                <div class="section">
                    <h3><i class="fas fa-question-circle"></i> Msaada</h3>
                    <ul style="line-height: 1.8; color: #666;">
                        <li><strong>Kumsikiliza kwa ujumbe:</strong> Wagirika hadii taarifa za mawasiliano karibu na haraka.</li>
                        <li><strong>Kuandika habari:</strong> Weka habari ya kupendeza kuweza kusambaza kwa wote.</li>
                        <li><strong>Kusimamia usajili:</strong> Tathmini na idhinike maombi ya wanafunzi wapya.</li>
                        <li><strong>Kusimamia picha:</strong> Weka picha kutoka matukio ya shule.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
