<?php
/**
 * Events Calendar Page
 * Display upcoming school events
 */
include 'config/db_config.php';

$sql = "SELECT * FROM events ORDER BY event_date ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matukio - Aljumahtz School</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .events-list {
            margin-top: 40px;
        }
        .event-card {
            background: white;
            border-left: 5px solid #FF6B6B;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 5px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }
        .event-date {
            background-color: #FF6B6B;
            color: white;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            min-width: 100px;
            flex-shrink: 0;
        }
        .event-date .day {
            font-size: 2rem;
            font-weight: bold;
        }
        .event-date .month {
            font-size: 0.9rem;
            text-transform: uppercase;
        }
        .event-content h3 {
            color: #333;
            margin: 0 0 10px 0;
            font-size: 1.3rem;
        }
        .event-content p {
            color: #666;
            margin: 8px 0;
            line-height: 1.6;
        }
        .event-meta {
            display: flex;
            gap: 20px;
            font-size: 0.95rem;
            color: #999;
            margin-top: 10px;
        }
        .event-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            margin-top: 10px;
        }
        .status-upcoming {
            background-color: #e3f2fd;
            color: #1976d2;
        }
        .status-ongoing {
            background-color: #fff3e0;
            color: #f57c00;
        }
        .status-completed {
            background-color: #e8f5e9;
            color: #388e3c;
        }
        @media (max-width: 600px) {
            .event-card {
                flex-direction: column;
            }
            .event-date {
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="hero" style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('imgs/hero-bg.jpg'); background-size: cover; background-position: center; padding: 100px 0; color: white; text-align: center;">
        <div class="container">
            <h1>Matukio</h1>
            <p>Kalenda ya Matukio ya Shule</p>
        </div>
    </section>

    <section class="section" style="padding: 60px 0;">
        <div class="container">
            <h2 class="section-title">Matukio ya Shule</h2>

            <?php if ($result->num_rows > 0): ?>
                <div class="events-list">
                    <?php while ($event = $result->fetch_assoc()): ?>
                        <div class="event-card">
                            <div class="event-date">
                                <div class="day"><?php echo date('d', strtotime($event['event_date'])); ?></div>
                                <div class="month"><?php echo date('M', strtotime($event['event_date'])); ?></div>
                            </div>
                            <div class="event-content" style="flex: 1;">
                                <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                                <?php if (!empty($event['description'])): ?>
                                    <p><?php echo htmlspecialchars(substr($event['description'], 0, 200)); ?></p>
                                <?php endif; ?>
                                <div class="event-meta">
                                    <?php if (!empty($event['event_time'])): ?>
                                        <span><i class="fas fa-clock"></i> <?php echo date('H:i', strtotime($event['event_time'])); ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($event['location'])): ?>
                                        <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($event['organizer'])): ?>
                                        <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($event['organizer']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <span class="status-badge status-<?php echo $event['status']; ?>">
                                    <?php 
                                    $status_text = [
                                        'upcoming' => 'Inayokuja',
                                        'ongoing' => 'Inaendelea',
                                        'completed' => 'Imekamilika'
                                    ];
                                    echo $status_text[$event['status']] ?? $event['status'];
                                    ?>
                                </span>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p style="text-align: center; padding: 40px; font-size: 1.1rem; color: #666;">Hakuna matukio kwa sasa.</p>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
