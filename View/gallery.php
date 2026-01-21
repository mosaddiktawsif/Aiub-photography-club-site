<?php
require_once __DIR__ . '/../Models/db.php';
session_start();
$admin = !empty($_SESSION['admin_logged_in']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gallery - AIUB Photography Club</title>
    <link rel="stylesheet" href="../Assets/css/style.css">
</head>
<body>
    <nav>
        <a href="../index.php">HOME</a>
        <a href="blog_list.php">BLOG</a>
        <a href="notice_list.php">NOTICE BOARD</a>
        <a href="gallery.php">GALLERY</a>
        <a href="results.php">RESULTS</a>
        <?php if (!empty($_SESSION['admin_logged_in'])): ?>
        <a href="dashboard.php">DASHBOARD</a>
        <a href="../Controller/Logout.php">LOGOUT</a>
        <span style="margin-left:auto; color:white; font-weight:bold;">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</span>
        <?php else: ?>
        <a href="login.php">ADMIN LOGIN</a>
        <?php endif; ?>
    </nav>

    <div class="container">
        <div class="h-wrap">
            <h1>Gallery</h1>
            <a class="home-link" href="../index.php">Home</a>
        </div>

        <div class="grid">
            <?php
            $res = $conn->query("SELECT id, description, image_path FROM gallery ORDER BY id DESC");
            if ($res && $res->num_rows > 0) {
                while ($row = $res->fetch_assoc()) {
                    $img = $row['image_path'] ?? '';
                    if ($img && strpos($img, '/') !== 0 && strpos($img, 'http') !== 0) {
                        $imgOut = '../' . ltrim($img, '/');
                    } else {
                        $imgOut = $img;
                    }
                    echo '<div class="gallery-card">';
                    echo '<img src="' . htmlspecialchars($imgOut) . '" alt="' . htmlspecialchars($row['description']) . '">';
                    echo '<div class="gallery-caption">' . htmlspecialchars($row['description']) . '</div>';
                    if ($admin) {
                        echo '<div style="padding:8px;"><form method="POST" action="../Controller/AdminController.php" onsubmit="return confirm(\'Delete this photo?\');">';
                        echo '<input type="hidden" name="id" value="' . intval($row['id']) . '">';
                        echo '<button class="btn secondary" type="submit" name="delete_photo">Delete</button>';
                        echo '</form></div>';
                    }
                    echo '</div>';
                }
            } else {
                echo '<p>No photos uploaded yet.</p>';
            }
            ?>
        </div>
    </div>

    <footer>
        <p>All rights reserved by AIUBPC 2026. Contact: 01854056655</p>
    </footer>

</body>
</html>