<?php
/**
 * User Settings
 */
session_start();
include '../config/db_config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$message = '';
$message_type = '';

// Get user info
$user_result = $conn->query("SELECT * FROM users WHERE id = {$_SESSION['user_id']}");
$user = $user_result->fetch_assoc();

// Handle password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'change_password') {
    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (password_verify($current_password, $user['password'])) {
        if ($new_password === $confirm_password) {
            if (strlen($new_password) >= 6) {
                $hashed = password_hash($new_password, PASSWORD_BCRYPT);
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->bind_param("si", $hashed, $_SESSION['user_id']);
                
                if ($stmt->execute()) {
                    $message = 'Neno la siri limebadilishwa!';
                    $message_type = 'success';
                } else {
                    $message = 'Hitilafu: ' . $stmt->error;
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
    <title>Mipango - Akaunti Yako</title>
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
        .container {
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
            border-radius: 5px;
        }
        .sidebar a.active {
            background-color: #667eea;
        }
        .sidebar a:hover {
            background-color: #34495e;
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
        .header h1 {
            color: #333;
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
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        .form-group input:focus {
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
            font-size: 1.1rem;
        }
        .info-box {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2><i class="fas fa-user"></i> Akaunti Yako</h2>
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="profile.php"><i class="fas fa-user-circle"></i> Wasifu</a>
            <a href="settings.php" class="active"><i class="fas fa-cog"></i> Mipango</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Toka</a>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-cog"></i> Mipango ya Akaunti</h1>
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

                <!-- Account Info Section -->
                <div class="section">
                    <h3><i class="fas fa-info-circle"></i> Taarifa za Akaunti</h3>
                    <div class="info-box">
                        <p><strong>Jina la Mtumiaji:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                        <p><strong>Barua Pepe:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                        <p><strong>Kuundwa:</strong> <?php echo date('d M Y H:i', strtotime($user['created_at'])); ?></p>
                        <p><strong>Hali:</strong> <span style="color: #27ae60; font-weight: bold;"><?php echo ucfirst($user['status']); ?></span></p>
                    </div>
                </div>

                <!-- Privacy Section -->
                <div class="section">
                    <h3><i class="fas fa-shield-alt"></i> Faragha na Usalama</h3>
                    <div class="info-box">
                        <p><strong>Taarifa zako ni salama:</strong></p>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Nenosiri limewekwa kwa bcrypt hashing</li>
                            <li>Taarifa zinahifadhiwa kwa secure na encrypted</li>
                            <li>Ushahidi wa kwa njia ya SSL/TLS</li>
                            <li>Hakuna taarifa zinazoshirikiwa na wahusika wengine</li>
                        </ul>
                    </div>
                </div>

                <!-- Support Section -->
                <div class="section">
                    <h3><i class="fas fa-question-circle"></i> Msaada</h3>
                    <div class="info-box">
                        <p><strong>Haja ya msaada?</strong></p>
                        <p style="margin-top: 10px;">Tembea kwenye ukurasa wa Wasiliana nasi kwa maswali yako au pendekezo.</p>
                        <a href="../contact.php" style="color: #667eea; text-decoration: none; font-weight: bold; margin-top: 10px; display: inline-block;">Wasiliana nasi →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
