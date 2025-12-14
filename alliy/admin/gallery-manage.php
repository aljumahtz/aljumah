<?php
/**
 * Admin - Manage Gallery
 */
session_start();
include '../config/db_config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

// Delete photo
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM gallery WHERE id = $id");
}

// Fetch all photos
$sql = "SELECT * FROM gallery ORDER BY upload_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idhibiti Picha - Admin</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
        .btn-add {
            background-color: #27ae60;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        .photo-card {
            background: white;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .photo-img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .photo-info {
            padding: 10px;
        }
        .photo-info h4 {
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        .btn-action {
            padding: 5px 10px;
            margin-right: 5px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.85rem;
        }
        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h2><i class="fas fa-cog"></i> Admin</h2>
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="news-manage.php"><i class="fas fa-newspaper"></i> Matangazo</a>
            <a href="gallery-manage.php" class="active"><i class="fas fa-images"></i> Picha</a>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>Idhibiti Picha</h1>
                <a href="photo-add.php" class="btn-add"><i class="fas fa-plus"></i> Ongeza Picha</a>
            </div>

            <div class="gallery-grid">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($photo = $result->fetch_assoc()): ?>
                        <div class="photo-card">
                            <img src="<?php echo htmlspecialchars($photo['image_path']); ?>" alt="<?php echo htmlspecialchars($photo['title']); ?>" class="photo-img">
                            <div class="photo-info">
                                <h4><?php echo htmlspecialchars(substr($photo['title'], 0, 20)); ?></h4>
                                <small><?php echo htmlspecialchars($photo['category'] ?? ''); ?></small>
                                <br><br>
                                <a href="photo-edit.php?id=<?php echo $photo['id']; ?>" class="btn-action" style="background-color: #3498db; color: white;">
                                    <i class="fas fa-edit"></i> Hariri
                                </a>
                                <a href="?delete=<?php echo $photo['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Hakika kufuta?')">
                                    <i class="fas fa-trash"></i> Futa
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Hakuna picha.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
