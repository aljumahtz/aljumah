<?php
/**
 * News Display Page
 * Displays all published news articles from database
 */
include 'config/db_config.php';

// Get page number for pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 6;
$offset = ($page - 1) * $per_page;

// Fetch news count
$count_query = "SELECT COUNT(*) as total FROM news WHERE status = 'published'";
$count_result = $conn->query($count_query);
$total_rows = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $per_page);

// Fetch paginated news
$sql = "SELECT * FROM news WHERE status = 'published' ORDER BY date_posted DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $per_page, $offset);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matangazo - Aljumahtz School</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 30px 0;
        }
        .pagination a, .pagination span {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            color: #333;
        }
        .pagination a:hover {
            background-color: var(--primary-color);
            color: white;
        }
        .pagination .active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- News Hero -->
    <section class="hero" style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('imgs/hero-bg.jpg'); background-size: cover; background-position: center; padding: 100px 0; color: white; text-align: center;">
        <div class="container">
            <h1>Matangazo na Habari</h1>
            <p>Pata taarifa za hivi punde kutoka shule yetu</p>
        </div>
    </section>

    <!-- News Section -->
    <section class="section" style="padding: 60px 0;">
        <div class="container">
            <h2 class="section-title">Matangazo Ya Hivi Punde</h2>
            
            <?php if ($result->num_rows > 0): ?>
                <div class="news-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 40px;">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="news-card" style="background-color: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); transition: transform 0.3s ease;">
                            <?php if (!empty($row['image_path'])): ?>
                                <div class="news-img" style="height: 200px; overflow: hidden;">
                                    <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            <?php endif; ?>
                            <div class="news-content" style="padding: 20px;">
                                <span style="color: #FF6B6B; font-size: 0.9rem; display: block; margin-bottom: 10px;">
                                    <?php echo date('d M Y', strtotime($row['date_posted'])); ?>
                                </span>
                                <h3 style="color: #333; margin-bottom: 10px; font-size: 1.3rem;">
                                    <?php echo htmlspecialchars($row['title']); ?>
                                </h3>
                                <p style="color: #666; margin-bottom: 15px; line-height: 1.6;">
                                    <?php echo htmlspecialchars(substr($row['excerpt'] ?? $row['content'], 0, 150)); ?>...
                                </p>
                                <a href="news-detail.php?id=<?php echo $row['id']; ?>" class="btn" style="display: inline-block; padding: 10px 20px; background-color: #FF6B6B; color: white; text-decoration: none; border-radius: 5px;">Soma Zaidi</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="news.php?page=1">&laquo; Kwanza</a>
                            <a href="news.php?page=<?php echo $page - 1; ?>">< Nyuma</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <?php if ($i == $page): ?>
                                <span class="active"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="news.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="news.php?page=<?php echo $page + 1; ?>">Mbele ></a>
                            <a href="news.php?page=<?php echo $total_pages; ?>">Mwisho &raquo;</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <p style="text-align: center; padding: 40px; font-size: 1.1rem; color: #666;">Hakuna matangazo kwa sasa.</p>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
