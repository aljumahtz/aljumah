<?php
/**
 * Admin - Manage Events
 */
session_start();
include '../config/db_config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

// Delete event
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM events WHERE id = $id");
}

// Fetch all events
$sql = "SELECT * FROM events ORDER BY event_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idhibiti Matukio - Admin</title>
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
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th {
            background-color: #f0f0f0;
            padding: 12px;
            text-align: left;
        }
        .table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        .btn-action {
            padding: 5px 10px;
            margin-right: 5px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.9rem;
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
            <a href="admissions-manage.php"><i class="fas fa-file-alt"></i> Usajili</a>
            <a href="staff-manage.php"><i class="fas fa-users"></i> Walimu</a>
            <a href="events-manage.php" class="active"><i class="fas fa-calendar"></i> Matukio</a>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>Idhibiti Matukio</h1>
                <a href="event-add.php" class="btn-add"><i class="fas fa-plus"></i> Ongeza Tukio</a>
            </div>

            <div class="table-container">
                <?php if ($result->num_rows > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kichwa</th>
                                <th>Tarehe</th>
                                <th>Mahali</th>
                                <th>Hali</th>
                                <th>Vitendo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($event = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($event['title']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($event['event_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($event['location'] ?? ''); ?></td>
                                    <td><?php echo ucfirst($event['status']); ?></td>
                                    <td>
                                        <a href="event-edit.php?id=<?php echo $event['id']; ?>" class="btn-action" style="background-color: #3498db; color: white;">
                                            <i class="fas fa-edit"></i> Hariri
                                        </a>
                                        <a href="?delete=<?php echo $event['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Hakika kufuta?')">
                                            <i class="fas fa-trash"></i> Futa
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Hakuna matukio.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
