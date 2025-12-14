<?php
/**
 * Admin - Manage Users
 */
session_start();
include '../config/db_config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$message = '';
$message_type = '';

// Handle user status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'toggle_status') {
        $user_id = intval($_POST['user_id']);
        $new_status = ($_POST['current_status'] == 'active') ? 'inactive' : 'active';
        
        $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $user_id);
        
        if ($stmt->execute()) {
            $message = 'Hali ya mtumiaji imebadilishwa!';
            $message_type = 'success';
        } else {
            $message = 'Hitilafu: ' . $stmt->error;
            $message_type = 'error';
        }
        $stmt->close();
    } elseif ($_POST['action'] == 'delete_user') {
        $user_id = intval($_POST['user_id']);
        
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        
        if ($stmt->execute()) {
            $message = 'Mtumiaji amefutwa!';
            $message_type = 'success';
        } else {
            $message = 'Hitilafu: ' . $stmt->error;
            $message_type = 'error';
        }
        $stmt->close();
    }
}

// Get all users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

// Get statistics
$total_users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$active_users = $conn->query("SELECT COUNT(*) as total FROM users WHERE status = 'active'")->fetch_assoc()['total'];
$inactive_users = $conn->query("SELECT COUNT(*) as total FROM users WHERE status = 'inactive'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simamia Watumiaji - Admin</title>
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
            margin-bottom: 10px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .stat-card h3 {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
        }
        .users-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table thead {
            background-color: #f5f5f5;
        }
        table th,
        table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table tr:hover {
            background-color: #f9f9f9;
        }
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }
        .status.active {
            background-color: #d4edda;
            color: #155724;
        }
        .status.inactive {
            background-color: #f8d7da;
            color: #721c24;
        }
        .actions {
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-block;
        }
        .btn-toggle {
            background-color: #3498db;
            color: white;
        }
        .btn-toggle:hover {
            background-color: #2980b9;
        }
        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }
        .btn-delete:hover {
            background-color: #c0392b;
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
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h2><i class="fas fa-cog"></i> Admin</h2>
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="users-manage.php" class="active"><i class="fas fa-users"></i> Watumiaji</a>
            <a href="news-manage.php"><i class="fas fa-newspaper"></i> Habari</a>
            <a href="admissions-manage.php"><i class="fas fa-pencil-alt"></i> Maombi</a>
            <a href="staff-manage.php"><i class="fas fa-users-cog"></i> Walimu</a>
            <a href="events-manage.php"><i class="fas fa-calendar"></i> Matukio</a>
            <a href="gallery-manage.php"><i class="fas fa-images"></i> Picha</a>
            <a href="contacts.php"><i class="fas fa-envelope"></i> Ujumbe</a>
            <a href="settings.php"><i class="fas fa-sliders-h"></i> Mipango</a>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-users"></i> Simamia Watumiaji</h1>
                <p style="color: #666; margin-top: 5px;">Simamia akaunti za watumiaji wenye usajili</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Jumla ya Watumiaji</h3>
                    <div class="stat-number"><?php echo $total_users; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Watumiaji Wanzo</h3>
                    <div class="stat-number" style="color: #27ae60;"><?php echo $active_users; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Watumiaji Simu</h3>
                    <div class="stat-number" style="color: #e74c3c;"><?php echo $inactive_users; ?></div>
                </div>
            </div>

            <div class="users-table">
                <?php if ($users->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Jina Kamili</th>
                                <th>Jina la Mtumiaji</th>
                                <th>Barua Pepe</th>
                                <th>Simu</th>
                                <th>Tarehe ya Kuundwa</th>
                                <th>Hali</th>
                                <th>Hatua</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($user = $users->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                                    <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <span class="status <?php echo strtolower($user['status']); ?>">
                                            <?php echo ucfirst($user['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="action" value="toggle_status">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <input type="hidden" name="current_status" value="<?php echo $user['status']; ?>">
                                                <button type="submit" class="btn btn-toggle">
                                                    <?php echo ($user['status'] == 'active') ? '<i class="fas fa-times"></i> Funga' : '<i class="fas fa-check"></i> Fungua'; ?>
                                                </button>
                                            </form>
                                            <form method="POST" style="display:inline;" onsubmit="return confirm('Je, una uhakika wa kufuta mtumiaji huyu?');">
                                                <input type="hidden" name="action" value="delete_user">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" class="btn btn-delete">
                                                    <i class="fas fa-trash"></i> Futa
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-data">
                        <p><i class="fas fa-inbox"></i></p>
                        <p>Hakuna watumiaji wajasajili.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
