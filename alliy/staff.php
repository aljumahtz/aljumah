<?php
/**
 * Staff Directory Page
 * Display all staff members
 */
include 'config/db_config.php';

$sql = "SELECT * FROM staff WHERE status = 'active' ORDER BY position, last_name";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Walimu - Aljumahtz School</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .staff-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .staff-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }
        .staff-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        .staff-photo {
            width: 100%;
            height: 250px;
            background-color: #f0f0f0;
            overflow: hidden;
        }
        .staff-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .staff-info {
            padding: 20px;
        }
        .staff-info h3 {
            color: #333;
            margin: 10px 0;
            font-size: 1.2rem;
        }
        .staff-position {
            color: #FF6B6B;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .staff-info p {
            color: #666;
            font-size: 0.95rem;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="hero" style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('imgs/hero-bg.jpg'); background-size: cover; background-position: center; padding: 100px 0; color: white; text-align: center;">
        <div class="container">
            <h1>Walimu na Waajiri</h1>
            <p>Makubaliano ya Aljumahtz School</p>
        </div>
    </section>

    <section class="section" style="padding: 60px 0;">
        <div class="container">
            <h2 class="section-title">Timu ya Elimu</h2>

            <?php if ($result->num_rows > 0): ?>
                <div class="staff-grid">
                    <?php while ($staff = $result->fetch_assoc()): ?>
                        <div class="staff-card">
                            <div class="staff-photo">
                                <?php if (!empty($staff['image_path'])): ?>
                                    <img src="<?php echo htmlspecialchars($staff['image_path']); ?>" alt="<?php echo htmlspecialchars($staff['first_name'] . ' ' . $staff['last_name']); ?>">
                                <?php else: ?>
                                    <div style="display: flex; align-items: center; justify-content: center; height: 100%; font-size: 3rem; color: #ddd;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="staff-info">
                                <h3><?php echo htmlspecialchars($staff['first_name'] . ' ' . $staff['last_name']); ?></h3>
                                <div class="staff-position"><?php echo htmlspecialchars($staff['position']); ?></div>
                                <?php if (!empty($staff['department'])): ?>
                                    <p><strong>Idara:</strong> <?php echo htmlspecialchars($staff['department']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($staff['qualification'])): ?>
                                    <p><strong>Ujuzi:</strong> <?php echo htmlspecialchars($staff['qualification']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($staff['email'])): ?>
                                    <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($staff['email']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($staff['phone'])): ?>
                                    <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($staff['phone']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($staff['bio'])): ?>
                                    <p style="margin-top: 15px; font-style: italic; color: #777;">
                                        <?php echo htmlspecialchars(substr($staff['bio'], 0, 100)); ?>...
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p style="text-align: center; padding: 40px; color: #666;">Hakuna walimu waliozaliwa kwa sasa.</p>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
