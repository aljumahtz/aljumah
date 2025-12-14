<?php
/**
 * Admin - Manage Admissions
 */
session_start();
include '../config/db_config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

// Update admission status
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $conn->query("UPDATE admissions SET status = 'approved' WHERE id = $id");
}

if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $conn->query("UPDATE admissions SET status = 'rejected' WHERE id = $id");
}

// Fetch all admissions
$sql = "SELECT * FROM admissions ORDER BY application_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idhibiti Usajili - Admin</title>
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
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            border-radius: 5px;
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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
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
        .btn-action {
            padding: 5px 10px;
            margin-right: 5px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .btn-approve {
            background-color: #27ae60;
            color: white;
        }
        .btn-reject {
            background-color: #e74c3c;
            color: white;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }
        .status-rejected {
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
            <a href="news-manage.php"><i class="fas fa-newspaper"></i> Matangazo</a>
            <a href="admissions-manage.php" class="active"><i class="fas fa-file-alt"></i> Usajili</a>
            <a href="staff-manage.php"><i class="fas fa-users"></i> Walimu</a>
            <a href="events-manage.php"><i class="fas fa-calendar"></i> Matukio</a>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>Idhibiti Usajili</h1>
            </div>

            <div class="table-container">
                <?php if ($result->num_rows > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Jina</th>
                                <th>Simu</th>
                                <th>Kiwango</th>
                                <th>Tarehe</th>
                                <th>Hali</th>
                                <th>Vitendo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($app = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($app['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($app['grade']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($app['application_date'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $app['status']; ?>">
                                            <?php 
                                            $status_text = [
                                                'pending' => 'Inasubiri',
                                                'approved' => 'Imeidhinika',
                                                'rejected' => 'Imekataliwa'
                                            ];
                                            echo $status_text[$app['status']] ?? $app['status'];
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($app['status'] == 'pending'): ?>
                                            <a href="?approve=<?php echo $app['id']; ?>" class="btn-action btn-approve">
                                                <i class="fas fa-check"></i> Idhinika
                                            </a>
                                            <a href="?reject=<?php echo $app['id']; ?>" class="btn-action btn-reject">
                                                <i class="fas fa-times"></i> Kataa
                                            </a>
                                        <?php else: ?>
                                            <small>Kimetengeneza</small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Hakuna maombi ya usajili.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
