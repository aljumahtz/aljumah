<?php
/**
 * Admin - Add/Edit Staff
 */
session_start();
include '../config/db_config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$staff = [];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $result = $conn->query("SELECT * FROM staff WHERE id = $id");
    $staff = $result->fetch_assoc();
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $position = trim($_POST['position']);
    $department = trim($_POST['department'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $qualification = trim($_POST['qualification'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $image_path = trim($_POST['image_path'] ?? '');
    $status = $_POST['status'];
    
    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE staff SET first_name=?, last_name=?, position=?, department=?, email=?, phone=?, qualification=?, bio=?, image_path=?, status=? WHERE id=?");
        $stmt->bind_param("ssssssssssi", $first_name, $last_name, $position, $department, $email, $phone, $qualification, $bio, $image_path, $status, $id);
        if ($stmt->execute()) {
            $message = 'Mwalimu yasoma!';
            $message_type = 'success';
        } else {
            $message = 'Error: ' . $stmt->error;
            $message_type = 'error';
        }
    } else {
        $stmt = $conn->prepare("INSERT INTO staff (first_name, last_name, position, department, email, phone, qualification, bio, image_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssss", $first_name, $last_name, $position, $department, $email, $phone, $qualification, $bio, $image_path, $status);
        if ($stmt->execute()) {
            $message = 'Mwalimu yameongezwa!';
            $message_type = 'success';
        } else {
            $message = 'Error: ' . $stmt->error;
            $message_type = 'error';
        }
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id > 0 ? 'Hariri' : 'Ongeza'; ?> Mwalimu - Admin</title>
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
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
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
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            font-family: Arial, sans-serif;
        }
        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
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
        .btn-cancel {
            padding: 12px 30px;
            background-color: #95a5a6;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h2><i class="fas fa-cog"></i> Admin</h2>
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="staff-manage.php" class="active"><i class="fas fa-users"></i> Walimu</a>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><?php echo $id > 0 ? 'Hariri Mwalimu' : 'Ongeza Mwalimu Mpya'; ?></h1>
            </div>

            <div class="form-container">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">Jina la Kwanza *</label>
                            <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($staff['first_name'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">Jina la Ukoo *</label>
                            <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($staff['last_name'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="position">Nafasi *</label>
                        <input type="text" id="position" name="position" value="<?php echo htmlspecialchars($staff['position'] ?? ''); ?>" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="department">Idara</label>
                            <input type="text" id="department" name="department" value="<?php echo htmlspecialchars($staff['department'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="email">Barua pepe</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($staff['email'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Simu</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($staff['phone'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="qualification">Ujuzi</label>
                            <input type="text" id="qualification" name="qualification" value="<?php echo htmlspecialchars($staff['qualification'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="image_path">Picha URL</label>
                        <input type="text" id="image_path" name="image_path" value="<?php echo htmlspecialchars($staff['image_path'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="bio">Wasilisho</label>
                        <textarea id="bio" name="bio"><?php echo htmlspecialchars($staff['bio'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="status">Hali *</label>
                        <select id="status" name="status" required>
                            <option value="active" <?php echo ($staff['status'] ?? '') == 'active' ? 'selected' : ''; ?>>Nzuri</option>
                            <option value="inactive" <?php echo ($staff['status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Hatizuri</option>
                        </select>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Hifadhi
                        </button>
                        <a href="staff-manage.php" class="btn-cancel">
                            <i class="fas fa-times"></i> Zuia
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
