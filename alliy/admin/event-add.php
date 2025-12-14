<?php
/**
 * Admin - Add/Edit Events
 */
session_start();
include '../config/db_config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$event = [];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $result = $conn->query("SELECT * FROM events WHERE id = $id");
    $event = $result->fetch_assoc();
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description'] ?? '');
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $organizer = trim($_POST['organizer'] ?? '');
    $image_path = trim($_POST['image_path'] ?? '');
    $status = $_POST['status'];
    
    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE events SET title=?, description=?, event_date=?, event_time=?, location=?, organizer=?, image_path=?, status=? WHERE id=?");
        $stmt->bind_param("ssssssssi", $title, $description, $event_date, $event_time, $location, $organizer, $image_path, $status, $id);
        if ($stmt->execute()) {
            $message = 'Tukio yasoma!';
            $message_type = 'success';
        } else {
            $message = 'Error: ' . $stmt->error;
            $message_type = 'error';
        }
    } else {
        $stmt = $conn->prepare("INSERT INTO events (title, description, event_date, event_time, location, organizer, image_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $title, $description, $event_date, $event_time, $location, $organizer, $image_path, $status);
        if ($stmt->execute()) {
            $message = 'Tukio limeongezwa!';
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
    <title><?php echo $id > 0 ? 'Hariri' : 'Ongeza'; ?> Tukio - Admin</title>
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
            <a href="events-manage.php" class="active"><i class="fas fa-calendar"></i> Matukio</a>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><?php echo $id > 0 ? 'Hariri Tukio' : 'Ongeza Tukio Mpya'; ?></h1>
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
                        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($event['title'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Maelezo</label>
                        <textarea id="description" name="description"><?php echo htmlspecialchars($event['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="event_date">Tarehe *</label>
                            <input type="date" id="event_date" name="event_date" value="<?php echo htmlspecialchars($event['event_date'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="event_time">Saa</label>
                            <input type="time" id="event_time" name="event_time" value="<?php echo htmlspecialchars($event['event_time'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="location">Mahali</label>
                        <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($event['location'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="organizer">Mtoa Huduma</label>
                        <input type="text" id="organizer" name="organizer" value="<?php echo htmlspecialchars($event['organizer'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="image_path">Picha URL</label>
                        <input type="text" id="image_path" name="image_path" value="<?php echo htmlspecialchars($event['image_path'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="status">Hali *</label>
                        <select id="status" name="status" required>
                            <option value="upcoming" <?php echo ($event['status'] ?? '') == 'upcoming' ? 'selected' : ''; ?>>Inayokuja</option>
                            <option value="ongoing" <?php echo ($event['status'] ?? '') == 'ongoing' ? 'selected' : ''; ?>>Inaendelea</option>
                            <option value="completed" <?php echo ($event['status'] ?? '') == 'completed' ? 'selected' : ''; ?>>Imekamilika</option>
                        </select>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Hifadhi
                        </button>
                        <a href="events-manage.php" class="btn-cancel">
                            <i class="fas fa-times"></i> Zuia
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
