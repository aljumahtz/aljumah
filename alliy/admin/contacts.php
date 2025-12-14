<?php
/**
 * Admin - Contact Messages
 */
session_start();
include '../config/db_config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

// Mark as read
if (isset($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    $conn->query("UPDATE contact_messages SET status = 'read' WHERE id = $id");
}

// Delete message
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM contact_messages WHERE id = $id");
}

// Fetch messages
$sql = "SELECT * FROM contact_messages ORDER BY message_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujumbe - Admin</title>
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
        .message-row {
            cursor: pointer;
        }
        .message-row.new {
            background-color: #e3f2fd;
            font-weight: bold;
        }
        .btn-action {
            padding: 5px 10px;
            margin-right: 5px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .btn-view {
            background-color: #3498db;
            color: white;
        }
        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
        }
        .status-new {
            background-color: #e3f2fd;
            color: #1976d2;
        }
        .status-read {
            background-color: #f5f5f5;
            color: #666;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal.show {
            display: flex;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
        }
        .modal-close {
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
        }
        .message-detail {
            margin: 15px 0;
        }
        .message-detail label {
            font-weight: bold;
            color: #333;
            display: block;
            margin-bottom: 5px;
        }
        .message-detail p {
            color: #666;
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f5f5f5;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h2><i class="fas fa-cog"></i> Admin</h2>
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="contacts.php" class="active"><i class="fas fa-envelope"></i> Ujumbe</a>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>Ujumbe wa Mawasiliano</h1>
            </div>

            <div class="table-container">
                <?php if ($result->num_rows > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Jina</th>
                                <th>Barua pepe</th>
                                <th>Simu</th>
                                <th>Somo</th>
                                <th>Tarehe</th>
                                <th>Hali</th>
                                <th>Vitendo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($msg = $result->fetch_assoc()): ?>
                                <tr class="message-row <?php echo $msg['status'] == 'new' ? 'new' : ''; ?>">
                                    <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                    <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                    <td><?php echo htmlspecialchars($msg['phone'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars(substr($msg['subject'], 0, 30)); ?></td>
                                    <td><?php echo date('d M Y', strtotime($msg['message_date'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $msg['status']; ?>">
                                            <?php 
                                            $status_text = ['new' => 'Mpya', 'read' => 'Kusoma', 'responded' => 'Imejawabwa'];
                                            echo $status_text[$msg['status']] ?? $msg['status'];
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn-action btn-view" onclick="openMessage(<?php echo $msg['id']; ?>, '<?php echo htmlspecialchars($msg['name'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($msg['email'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($msg['phone'] ?? '', ENT_QUOTES); ?>', '<?php echo htmlspecialchars($msg['subject'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($msg['message'], ENT_QUOTES); ?>')">
                                            <i class="fas fa-eye"></i> Angalia
                                        </button>
                                        <a href="?delete=<?php echo $msg['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Hakika kufuta?')">
                                            <i class="fas fa-trash"></i> Futa
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Hakuna ujumbe.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Message Modal -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalSubject"></h2>
                <button type="button" class="modal-close" onclick="closeMessage()">&times;</button>
            </div>
            <div class="message-detail">
                <label>Jina:</label>
                <p id="modalName"></p>
            </div>
            <div class="message-detail">
                <label>Barua pepe:</label>
                <p id="modalEmail"></p>
            </div>
            <div class="message-detail">
                <label>Simu:</label>
                <p id="modalPhone"></p>
            </div>
            <div class="message-detail">
                <label>Ujumbe:</label>
                <p id="modalMessage"></p>
            </div>
            <button type="button" class="btn-action btn-view" onclick="closeMessage()">Funga</button>
        </div>
    </div>

    <script>
        function openMessage(id, name, email, phone, subject, message) {
            document.getElementById('modalSubject').textContent = subject;
            document.getElementById('modalName').textContent = name;
            document.getElementById('modalEmail').textContent = email;
            document.getElementById('modalPhone').textContent = phone || 'N/A';
            document.getElementById('modalMessage').textContent = message;
            document.getElementById('messageModal').classList.add('show');
            
            // Mark as read
            fetch('?mark_read=' + id);
        }

        function closeMessage() {
            document.getElementById('messageModal').classList.remove('show');
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeMessage();
            }
        });
    </script>
</body>
</html>
