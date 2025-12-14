<?php
/**
 * User Registration - Works on any device/network
 */
include 'config/db_config.php';
session_start();

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $phone = trim($_POST['phone']);

    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($username) || empty($password)) {
        $message = 'Tafadhali jaza mahitaji yote.';
        $message_type = 'error';
    } elseif ($password !== $confirm_password) {
        $message = 'Nenosiri haulingani.';
        $message_type = 'error';
    } elseif (strlen($password) < 6) {
        $message = 'Neno la siri lazima liwe na angalau herufi 6.';
        $message_type = 'error';
    } else {
        // Check if username exists
        $check = $conn->query("SELECT id FROM users WHERE username = '$username'");
        if ($check->num_rows > 0) {
            $message = 'Jina la mtumiaji tayari lipo. Chagua lingine.';
            $message_type = 'error';
        } else {
            // Check if email exists
            $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
            if ($check->num_rows > 0) {
                $message = 'Barua pepe tayari imeundwa. Tumia nyingine au Ingia.';
                $message_type = 'error';
            } else {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, username, password, phone, status) VALUES (?, ?, ?, ?, ?, ?, 'active')");
                $stmt->bind_param("ssssss", $first_name, $last_name, $email, $username, $hashed_password, $phone);
                
                if ($stmt->execute()) {
                    $message = 'Akaunti imeundwa! Sasa ingia na akaunti yako.';
                    $message_type = 'success';
                    header('Refresh: 2; URL=' . BASE_URL . '/user/login.php');
                } else {
                    $message = 'Hitilafu: ' . $stmt->error;
                    $message_type = 'error';
                }
                $stmt->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jisajili - Aljumahtz School</title>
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
            width: 100%;
            max-width: 400px;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 0.9rem;
        }
        .alert {
            padding: 12px;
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
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #333;
            font-size: 0.95rem;
        }
        .form-group input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 0.95rem;
            font-family: Arial, sans-serif;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        .btn-register {
            width: 100%;
            padding: 12px;
            background-color: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1rem;
            transition: background-color 0.3s;
        }
        .btn-register:hover {
            background-color: #5568d3;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .form-row .form-group {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-user-plus"></i> Jisajili</h1>
        <p class="subtitle">Unda akaunti mpya</p>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">Jina la Kwanza *</label>
                    <input type="text" id="first_name" name="first_name" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Jina la Mwisho *</label>
                    <input type="text" id="last_name" name="last_name" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Barua Pepe *</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="username">Jina la Mtumiaji *</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="phone">Simu (Hiyari)</label>
                <input type="tel" id="phone" name="phone">
            </div>

            <div class="form-group">
                <label for="password">Neno la Siri *</label>
                <input type="password" id="password" name="password" required minlength="6">
                <small style="color: #666;">Angalau herufi 6</small>
            </div>

            <div class="form-group">
                <label for="confirm_password">Uthibitishe Neno la Siri *</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
            </div>

            <button type="submit" class="btn-register">
                <i class="fas fa-user-check"></i> Jisajili
            </button>
        </form>

        <div class="login-link">
            Tayari una akaunti? <a href="user/login.php">Ingia hapa</a>
        </div>
    </div>
</body>
</html>
