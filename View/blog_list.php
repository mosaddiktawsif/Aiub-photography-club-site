<?php
require_once __DIR__ . '/../Models/db.php';
require_once __DIR__ . '/../Models/csrf.php';
session_start();
$admin = !empty($_SESSION['admin_logged_in']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Blogs - AIUB Photography Club</title>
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
            <h1>Blogs</h1>
            <a class="home-link" href="../index.php">Home</a>
        </div>

        <div>
            <?php
            $res = $conn->query("SELECT id, title, content, created_at FROM blogs ORDER BY created_at DESC");
            if ($res && $res->num_rows > 0) {
                while ($row = $res->fetch_assoc()) {
                    echo '<article class="list-card">';
                    echo '<div style="display:flex;justify-content:space-between;align-items:flex-start">';
                    echo '<div>';
                    echo '<h2>' . htmlspecialchars($row['title']) . '</h2>';
                    echo '<div>' . nl2br(htmlspecialchars($row['content'])) . '</div>';
                    echo '<small class="small">Posted: ' . htmlspecialchars($row['created_at']) . '</small>';
                    echo '</div>';
                    if ($admin) {
                        echo '<div style="display:flex;gap:8px;">';
                        echo '<button type="button" class="btn secondary editBtn" data-id="' . intval($row['id']) . '" data-title="' . htmlspecialchars($row['title'], ENT_QUOTES) . '" data-content="' . htmlspecialchars($row['content'], ENT_QUOTES) . '">Edit</button>';
                        echo '<form method="POST" action="../Controller/AdminController.php" onsubmit="return confirm(\'Delete this blog?\');" style="margin:0;">';
                        echo '<input type="hidden" name="id" value="' . intval($row['id']) . '">';
                        echo '<button class="btn secondary" type="submit" name="delete_blog">Delete</button>';
                        echo '</form>';
                        echo '</div>';
                    }
                    echo '</div>';
                    echo '</article>';
                }
            } else {
                echo '<p>No blogs yet.</p>';
            }
            ?>
        </div>
    </div>

    <footer>
        <p>All rights reserved by AIUBPC 2026. Contact: 01854056655</p>
    </footer>

    <div id="editModal" style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:white;padding:30px;border:1px solid #ccc;border-radius:8px;z-index:2000;box-shadow:0 4px 6px rgba(0,0,0,0.1);width:90%;max-width:500px;">
        <h2>Edit Blog</h2>
        <form method="POST" action="../Controller/AdminController.php" onsubmit="return validateEditBlogForm()">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
            <input type="hidden" name="id" id="editBlogId">
            <div class="form-row">
                <input type="text" name="title" id="editBlogTitle" placeholder="Title" required>
            </div>
            <div class="form-row">
                <textarea name="content" id="editBlogContent" placeholder="Content" required></textarea>
            </div>
            <div class="form-row" style="display:flex;gap:10px;">
                <button class="btn" type="submit" name="edit_blog">Save Changes</button>
                <button class="btn secondary" type="button" onclick="closeEditModal()">Cancel</button>
            </div>
        </form>
    </div>
    <div id="editOverlay" onclick="closeEditModal()" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1999;"></div>

    <script>
        // Handle edit button clicks
        document.querySelectorAll('.editBtn').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const title = this.getAttribute('data-title');
                const content = this.getAttribute('data-content');
                openEditModal(id, title, content);
            });
        });

        function openEditModal(id, title, content) {
            document.getElementById('editBlogId').value = id;
            document.getElementById('editBlogTitle').value = title;
            document.getElementById('editBlogContent').value = content;
            document.getElementById('editModal').style.display = 'block';
            document.getElementById('editOverlay').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
            document.getElementById('editOverlay').style.display = 'none';
        }

        function validateEditBlogForm() {
            const title = document.getElementById('editBlogTitle').value.trim();
            const content = document.getElementById('editBlogContent').value.trim();
            
            if (title.length < 3 || title.length > 200) {
                alert('Title must be between 3 and 200 characters');
                return false;
            }
            if (content.length < 10 || content.length > 10000) {
                alert('Content must be between 10 and 10000 characters');
                return false;
            }
            return true;
        }
    </script>

</body>
</html>