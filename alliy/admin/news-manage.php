<?php
/**
 * Admin - Manage News
 */
session_start();
include '../config/db_config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

// Delete news
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM news WHERE id = $id");
    header('Location: news-manage.php');
    exit();
}

// Fetch all news
$sql = "SELECT * FROM news ORDER BY date_posted DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idhibiti Matangazo - Admin Panel</title>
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
        .btn-add {
            background-color: #27ae60;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-add:hover {
            background-color: #229954;
        }
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th {
            background-color: #f0f0f0;
            padding: 12px;
            text-align: left;
            color: #333;
            font-weight: bold;
        }
        .table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        .table tr:hover {
            background-color: #f9f9f9;
        }
        .btn-action {
            padding: 5px 10px;
            margin-right: 5px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .btn-edit {
            background-color: #3498db;
            color: white;
        }
        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }
        .btn-delete:hover {
            background-color: #c0392b;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
        }
        .status-published {
            background-color: #d4edda;
            color: #155724;
        }
        .status-draft {
            background-color: #fff3cd;
            color: #856404;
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
                <li><a href="events-manage.php"><i class="fas fa-calendar"></i> Matukio</a></li>
                <li><a href="gallery-manage.php"><i class="fas fa-images"></i> Picha</a></li>
                <li><a href="contacts.php"><i class="fas fa-envelope"></i> Ujumbe</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Idhibiti Matangazo</h1>
                <a href="news-add.php" class="btn-add">
                    <i class="fas fa-plus"></i> Ongeza Matangazo
                </a>
            </div>

            <div class="table-container">
                <?php if ($result->num_rows > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kichwa</th>
                                <th>Mwandishi</th>
                                <th>Tarehe</th>
                                <th>Hali</th>
                                <th>Vitendo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($news = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars(substr($news['title'], 0, 50)); ?></td>
                                    <td><?php echo htmlspecialchars($news['author'] ?? 'N/A'); ?></td>
                                    <td><?php echo date('d M Y', strtotime($news['date_posted'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $news['status']; ?>">
                                            <?php 
                                            $status_text = [
                                                'published' => 'Imechapishwa',
                                                'draft' => 'Rasimu',
                                                'archived' => 'Kumbukumbu'
                                            ];
                                            echo $status_text[$news['status']] ?? $news['status'];
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="news-edit.php?id=<?php echo $news['id']; ?>" class="btn-action btn-edit">
                                            <i class="fas fa-edit"></i> Hariri
                                        </a>
                                        <a href="news-manage.php?delete=<?php echo $news['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Hakika kufuta?')">
                                            <i class="fas fa-trash"></i> Futa
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Hakuna matangazo.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
