<?php
/**
 * Admin - Add/Edit News
 */
session_start();
include '../config/db_config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$news = [];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $result = $conn->query("SELECT * FROM news WHERE id = $id");
    $news = $result->fetch_assoc();
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $excerpt = trim($_POST['excerpt']);
    $author = $_SESSION['admin_name'];
    $status = $_POST['status'];
    $image_path = trim($_POST['image_path'] ?? '');
    
    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE news SET title = ?, content = ?, excerpt = ?, author = ?, status = ?, image_path = ? WHERE id = ?");
        $stmt->bind_param("ssssssi", $title, $content, $excerpt, $author, $status, $image_path, $id);
        if ($stmt->execute()) {
            $message = 'Matangazo yasoma!';
            $message_type = 'success';
        } else {
            $message = 'Error: ' . $stmt->error;
            $message_type = 'error';
        }
    } else {
        $stmt = $conn->prepare("INSERT INTO news (title, content, excerpt, author, status, image_path) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $title, $content, $excerpt, $author, $status, $image_path);
        if ($stmt->execute()) {
            $message = 'Matangazo yameongezwa!';
            $message_type = 'success';
            $_GET['id'] = $conn->insert_id;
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
    <title><?php echo $id > 0 ? 'Hariri' : 'Ongeza'; ?> Matangazo - Admin</title>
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
            font-size: 1.3rem;
            border-bottom: 2px solid #667eea;
            padding-bottom: 15px;
        }
        .sidebar ul {
            list-style: none;
        }
        .sidebar li {
            margin-bottom: 10px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background-color: #667eea;
        }
        .main-content {
            padding: 30px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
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
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        .form-group textarea {
            min-height: 300px;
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
        .btn-submit:hover {
            background-color: #229954;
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
        .btn-cancel:hover {
            background-color: #7f8c8d;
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
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2><i class="fas fa-cog"></i> Admin</h2>
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="news-manage.php" class="active"><i class="fas fa-newspaper"></i> Matangazo</a></li>
                <li><a href="admissions-manage.php"><i class="fas fa-file-alt"></i> Usajili</a></li>
                <li><a href="staff-manage.php"><i class="fas fa-users"></i> Walimu</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1><?php echo $id > 0 ? 'Hariri Matangazo' : 'Ongeza Matangazo Mpya'; ?></h1>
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
                        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($news['title'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="excerpt">Muhtasari</label>
                        <textarea id="excerpt" name="excerpt" rows="3"><?php echo htmlspecialchars($news['excerpt'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="content">Matatizo *</label>
                        <textarea id="content" name="content" required><?php echo htmlspecialchars($news['content'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image_path">Picha URL</label>
                        <input type="text" id="image_path" name="image_path" value="<?php echo htmlspecialchars($news['image_path'] ?? ''); ?>" placeholder="https://example.com/image.jpg">
                    </div>

                    <div class="form-group">
                        <label for="status">Hali *</label>
                        <select id="status" name="status" required>
                            <option value="draft" <?php echo ($news['status'] ?? '') == 'draft' ? 'selected' : ''; ?>>Rasimu</option>
                            <option value="published" <?php echo ($news['status'] ?? '') == 'published' ? 'selected' : ''; ?>>Chapi</option>
                            <option value="archived" <?php echo ($news['status'] ?? '') == 'archived' ? 'selected' : ''; ?>>Kumbukumbu</option>
                        </select>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Hifadhi
                        </button>
                        <a href="news-manage.php" class="btn-cancel">
                            <i class="fas fa-times"></i> Zuia
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
