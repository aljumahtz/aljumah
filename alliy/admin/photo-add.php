<?php
/**
 * Admin - Add/Edit Gallery Photos
 */
session_start();
include '../config/db_config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$photo = [];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $result = $conn->query("SELECT * FROM gallery WHERE id = $id");
    $photo = $result->fetch_assoc();
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $image_path = trim($_POST['image_path']);
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $event_date = $_POST['event_date'] ?? '';
    
    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE gallery SET title=?, image_path=?, description=?, category=?, event_date=? WHERE id=?");
        $stmt->bind_param("sssssi", $title, $image_path, $description, $category, $event_date, $id);
        if ($stmt->execute()) {
            $message = 'Picha yasoma!';
            $message_type = 'success';
        } else {
            $message = 'Error: ' . $stmt->error;
            $message_type = 'error';
        }
    } else {
        $stmt = $conn->prepare("INSERT INTO gallery (title, image_path, description, category, event_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $title, $image_path, $description, $category, $event_date);
        if ($stmt->execute()) {
            $message = 'Picha limeongezwa!';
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
    <title><?php echo $id > 0 ? 'Hariri' : 'Ongeza'; ?> Picha - Admin</title>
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
        .preview-img {
            max-width: 300px;
            margin-top: 10px;
            border-radius: 5px;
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
            <a href="gallery-manage.php" class="active"><i class="fas fa-images"></i> Picha</a>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><?php echo $id > 0 ? 'Hariri Picha' : 'Ongeza Picha Mpya'; ?></h1>
            </div>

            <div class="form-container">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="title">Kichwa *</label>
                        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($photo['title'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="image_path">Picha URL *</label>
                        <input type="text" id="image_path" name="image_path" value="<?php echo htmlspecialchars($photo['image_path'] ?? ''); ?>" placeholder="https://example.com/image.jpg" required>
                        <?php if (!empty($photo['image_path'])): ?>
                            <img src="<?php echo htmlspecialchars($photo['image_path']); ?>" alt="Preview" class="preview-img">
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="description">Maelezo</label>
                        <textarea id="description" name="description"><?php echo htmlspecialchars($photo['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="category">Kategori</label>
                        <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($photo['category'] ?? ''); ?>" placeholder="e.g. Events, Facilities, Sports">
                    </div>

                    <div class="form-group">
                        <label for="event_date">Tarehe ya Tukio</label>
                        <input type="date" id="event_date" name="event_date" value="<?php echo htmlspecialchars($photo['event_date'] ?? ''); ?>">
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Hifadhi
                        </button>
                        <a href="gallery-manage.php" class="btn-cancel">
                            <i class="fas fa-times"></i> Zuia
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
