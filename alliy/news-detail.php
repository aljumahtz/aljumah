<?php
/**
 * News Detail Page
 * Display single news article
 */
include 'config/db_config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Invalid news ID");
}

$sql = "SELECT * FROM news WHERE id = ? AND status = 'published'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("News not found");
}

$news = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($news['title']); ?> - Aljumahtz School</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .news-detail {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .news-detail h1 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 20px;
        }
        .news-meta {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 30px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }
        .news-detail img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        .news-detail p {
            line-height: 1.8;
            color: #555;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="section" style="padding: 60px 0;">
        <div class="container">
            <div class="news-detail">
                <a href="news.php" style="color: #FF6B6B; text-decoration: none; margin-bottom: 20px; display: inline-block;">
                    <i class="fas fa-arrow-left"></i> Rudi Nyuma
                </a>

                <h1><?php echo htmlspecialchars($news['title']); ?></h1>
                
                <div class="news-meta">
                    <span><strong>Tarehe:</strong> <?php echo date('d M Y', strtotime($news['date_posted'])); ?></span>
                    <?php if (!empty($news['author'])): ?>
                        <span style="margin-left: 20px;"><strong>Mwandishi:</strong> <?php echo htmlspecialchars($news['author']); ?></span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($news['image_path'])): ?>
                    <img src="<?php echo htmlspecialchars($news['image_path']); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>">
                <?php endif; ?>

                <div style="font-size: 1.05rem; color: #555; line-height: 1.8;">
                    <?php echo nl2br(htmlspecialchars($news['content'])); ?>
                </div>

                <div style="margin-top: 40px; padding-top: 30px; border-top: 1px solid #eee;">
                    <h3>Habari Zaidi</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
                        <?php
                        $related_sql = "SELECT id, title, date_posted FROM news WHERE status = 'published' AND id != ? ORDER BY date_posted DESC LIMIT 3";
                        $related_stmt = $conn->prepare($related_sql);
                        $related_stmt->bind_param("i", $id);
                        $related_stmt->execute();
                        $related_result = $related_stmt->get_result();

                        while ($related = $related_result->fetch_assoc()) {
                            echo '<a href="news-detail.php?id=' . $related['id'] . '" style="text-decoration: none; color: #333; padding: 15px; border: 1px solid #eee; border-radius: 5px; display: block; hover-color: #FF6B6B;">';
                            echo '<h4 style="margin: 0 0 10px 0; color: #FF6B6B;">' . htmlspecialchars($related['title']) . '</h4>';
                            echo '<small style="color: #999;">' . date('d M Y', strtotime($related['date_posted'])) . '</small>';
                            echo '</a>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
