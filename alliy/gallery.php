<?php
/**
 * Photo Gallery Page
 * Display school photos organized by category
 */
include 'config/db_config.php';

$category = isset($_GET['category']) ? $_GET['category'] : '';

if ($category) {
    $sql = "SELECT * FROM gallery WHERE category = ? ORDER BY upload_date DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM gallery ORDER BY upload_date DESC";
    $result = $conn->query($sql);
}

// Get categories
$cat_sql = "SELECT DISTINCT category FROM gallery WHERE category IS NOT NULL";
$cat_result = $conn->query($cat_sql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Picha - Aljumahtz School</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .gallery-filters {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 30px 0;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 10px 20px;
            border: 2px solid #FF6B6B;
            background-color: white;
            color: #FF6B6B;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .filter-btn:hover,
        .filter-btn.active {
            background-color: #FF6B6B;
            color: white;
        }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        .gallery-item:hover {
            transform: scale(1.05);
        }
        .gallery-item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }
        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        .gallery-overlay-content {
            text-align: center;
            color: white;
        }
        .gallery-overlay-content h4 {
            margin: 0 0 10px 0;
        }
        .gallery-overlay-content p {
            margin: 0;
            font-size: 0.9rem;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal.show {
            display: flex;
        }
        .modal-content {
            position: relative;
            max-width: 90%;
            max-height: 90vh;
        }
        .modal-content img {
            max-width: 100%;
            max-height: 90vh;
            object-fit: contain;
        }
        .modal-close {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 2rem;
            color: white;
            cursor: pointer;
            background: none;
            border: none;
        }
        .modal-caption {
            color: white;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="hero" style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('imgs/hero-bg.jpg'); background-size: cover; background-position: center; padding: 100px 0; color: white; text-align: center;">
        <div class="container">
            <h1>Picha</h1>
            <p>Picha na Mifuatano Kutoka Shule Yetu</p>
        </div>
    </section>

    <section class="section" style="padding: 60px 0;">
        <div class="container">
            <h2 class="section-title">Galerio la Picha</h2>

            <!-- Filters -->
            <div class="gallery-filters">
                <a href="gallery.php" class="filter-btn <?php echo $category ? '' : 'active'; ?>">Zote</a>
                <?php while ($cat = $cat_result->fetch_assoc()): ?>
                    <a href="gallery.php?category=<?php echo urlencode($cat['category']); ?>" class="filter-btn <?php echo ($category == $cat['category']) ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($cat['category']); ?>
                    </a>
                <?php endwhile; ?>
            </div>

            <?php if ($result->num_rows > 0): ?>
                <div class="gallery-grid">
                    <?php while ($photo = $result->fetch_assoc()): ?>
                        <div class="gallery-item" onclick="openModal('<?php echo htmlspecialchars($photo['image_path']); ?>', '<?php echo htmlspecialchars($photo['title']); ?>', '<?php echo htmlspecialchars($photo['description'] ?? ''); ?>')">
                            <img src="<?php echo htmlspecialchars($photo['image_path']); ?>" alt="<?php echo htmlspecialchars($photo['title']); ?>">
                            <div class="gallery-overlay">
                                <div class="gallery-overlay-content">
                                    <h4><?php echo htmlspecialchars($photo['title']); ?></h4>
                                    <p><i class="fas fa-search-plus"></i> Angalia</p>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p style="text-align: center; padding: 40px; font-size: 1.1rem; color: #666;">Hakuna picha kwa sasa.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Modal for full size image -->
    <div id="imageModal" class="modal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal()">&times;</button>
            <img id="modalImage" src="" alt="">
            <div class="modal-caption">
                <h3 id="modalTitle"></h3>
                <p id="modalDescription"></p>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
        function openModal(src, title, description) {
            document.getElementById('modalImage').src = src;
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalDescription').textContent = description;
            document.getElementById('imageModal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('imageModal').classList.remove('show');
        }

        // Close modal when clicking outside
        document.getElementById('imageModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    </script>
</body>
</html>
