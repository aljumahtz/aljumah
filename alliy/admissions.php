<?php
/**
 * Admissions Form Page
 * Display admission form and process submissions
 */
include 'config/db_config.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("INSERT INTO admissions (first_name, middle_name, last_name, email, phone, parent_name, parent_email, parent_phone, date_of_birth, grade, class_level, previous_school, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param(
        "ssssssssssis",
        $first_name,
        $middle_name,
        $last_name,
        $email,
        $phone,
        $parent_name,
        $parent_email,
        $parent_phone,
        $date_of_birth,
        $grade,
        $class_level,
        $previous_school,
        $address
    );
    
    $first_name = trim($_POST['first_name']);
    $middle_name = trim($_POST['middle_name'] ?? '');
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $parent_name = trim($_POST['parent_name']);
    $parent_email = trim($_POST['parent_email'] ?? '');
    $parent_phone = trim($_POST['parent_phone']);
    $date_of_birth = $_POST['date_of_birth'] ?? '';
    $grade = $_POST['grade'];
    $class_level = (int)$_POST['class_level'];
    $previous_school = trim($_POST['previous_school'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    if ($stmt->execute()) {
        $message = 'Ombi lako la usajili limerudi kikamilifu! Tutakupigia simu haraka.';
        $message_type = 'success';
    } else {
        $message = 'Hitilafu: ' . $stmt->error;
        $message_type = 'error';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usajili - Aljumahtz School</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .admission-form {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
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
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            font-family: Arial, sans-serif;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #FF6B6B;
            box-shadow: 0 0 5px rgba(255, 107, 107, 0.3);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .btn-submit {
            width: 100%;
            padding: 15px;
            background-color: #FF6B6B;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-submit:hover {
            background-color: #e55a5a;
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
    <?php include 'includes/header.php'; ?>

    <section class="section" style="padding: 60px 0; background-color: #f9f9f9;">
        <div class="container">
            <h1 style="text-align: center; margin-bottom: 10px;">Usajili wa Wanafunzi</h1>
            <p style="text-align: center; color: #666; margin-bottom: 40px;">Jaza fomu hii kuomba kuingia shule yetu</p>

            <div class="admission-form">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <h3 style="margin-bottom: 20px; color: #333;">Taarifa za Wanafunzi</h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">Jina la Kwanza *</label>
                            <input type="text" id="first_name" name="first_name" required>
                        </div>
                        <div class="form-group">
                            <label for="middle_name">Jina la Kati</label>
                            <input type="text" id="middle_name" name="middle_name">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="last_name">Jina la Ukoo *</label>
                        <input type="text" id="last_name" name="last_name" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Barua pepe</label>
                            <input type="email" id="email" name="email">
                        </div>
                        <div class="form-group">
                            <label for="phone">Simu ya Wanafunzi</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="date_of_birth">Tarehe ya Kuzaliwa</label>
                        <input type="date" id="date_of_birth" name="date_of_birth">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="grade">Kiwango *</label>
                            <select id="grade" name="grade" required>
                                <option value="">-- Chagua --</option>
                                <option value="pre-primary">Chekechea</option>
                                <option value="primary">Shule ya Msingi</option>
                                <option value="secondary">Shule ya Sekondari</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="class_level">Daraja *</label>
                            <select id="class_level" name="class_level" required>
                                <option value="">-- Chagua --</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                                <option value="7">7</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="previous_school">Shule ya Awali</label>
                        <input type="text" id="previous_school" name="previous_school">
                    </div>

                    <div class="form-group">
                        <label for="address">Anwani</label>
                        <textarea id="address" name="address" rows="3"></textarea>
                    </div>

                    <h3 style="margin: 30px 0 20px 0; color: #333;">Taarifa za Wazazi/Mlezi</h3>

                    <div class="form-group">
                        <label for="parent_name">Jina la Mzazi *</label>
                        <input type="text" id="parent_name" name="parent_name" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="parent_email">Barua pepe ya Mzazi</label>
                            <input type="email" id="parent_email" name="parent_email">
                        </div>
                        <div class="form-group">
                            <label for="parent_phone">Simu ya Mzazi *</label>
                            <input type="tel" id="parent_phone" name="parent_phone" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Tuma Ombi
                    </button>
                </form>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
