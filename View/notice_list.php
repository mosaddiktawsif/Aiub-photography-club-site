<?php
require_once __DIR__ . '/../Models/db.php';
require_once __DIR__ . '/../Models/csrf.php';
session_start();
$admin = !empty($_SESSION['admin_logged_in']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Notices - AIUB Photography Club</title>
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
            <h1>Notices</h1>
            <a class="home-link" href="../index.php">Home</a>
        </div>

        <div>
            <?php
            $res = $conn->query("SELECT id, title, message, created_at FROM notices ORDER BY created_at DESC");
            if ($res && $res->num_rows > 0) {
                while ($row = $res->fetch_assoc()) {
                    echo '<div class="list-card">';
                    echo '<div style="display:flex;justify-content:space-between;align-items:flex-start">';
                    echo '<div><h3>' . htmlspecialchars($row['title']) . '</h3>';
                    echo '<p>' . nl2br(htmlspecialchars($row['message'])) . '</p>';
                    echo '<small class="small">Posted: ' . htmlspecialchars($row['created_at']) . '</small></div>';
                    if ($admin) {
                        echo '<div style="display:flex;gap:8px;">';
                        echo '<button type="button" class="btn secondary editBtn" data-id="' . intval($row['id']) . '" data-title="' . htmlspecialchars($row['title'], ENT_QUOTES) . '" data-message="' . htmlspecialchars($row['message'], ENT_QUOTES) . '">Edit</button>';
                        echo '<form method="POST" action="../Controller/AdminController.php" onsubmit="return confirm(\'Delete this notice?\');" style="margin:0;">';
                        echo '<input type="hidden" name="id" value="' . intval($row['id']) . '">';
                        echo '<button class="btn secondary" type="submit" name="delete_notice">Delete</button>';
                        echo '</form>';
                        echo '</div>';
                    }
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<p>No notices yet.</p>';
            }
            ?>
        </div>
    </div>

    <footer>
        <p>All rights reserved by AIUBPC 2026. Contact: 01854056655</p>
    </footer>

    <div id="editModal" style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:white;padding:30px;border:1px solid #ccc;border-radius:8px;z-index:2000;box-shadow:0 4px 6px rgba(0,0,0,0.1);width:90%;max-width:500px;">
        <h2>Edit Notice</h2>
        <form method="POST" action="../Controller/AdminController.php" onsubmit="return validateEditNoticeForm()">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
            <input type="hidden" name="id" id="editNoticeId">
            <div class="form-row">
                <input type="text" name="title" id="editNoticeTitle" placeholder="Title" required>
            </div>
            <div class="form-row">
                <textarea name="message" id="editNoticeMessage" placeholder="Message" required></textarea>
            </div>
            <div class="form-row" style="display:flex;gap:10px;">
                <button class="btn" type="submit" name="edit_notice">Save Changes</button>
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
                const message = this.getAttribute('data-message');
                openEditModal(id, title, message);
            });
        });

        function openEditModal(id, title, message) {
            document.getElementById('editNoticeId').value = id;
            document.getElementById('editNoticeTitle').value = title;
            document.getElementById('editNoticeMessage').value = message;
            document.getElementById('editModal').style.display = 'block';
            document.getElementById('editOverlay').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
            document.getElementById('editOverlay').style.display = 'none';
        }

        function validateEditNoticeForm() {
            const title = document.getElementById('editNoticeTitle').value.trim();
            const message = document.getElementById('editNoticeMessage').value.trim();
            
            if (title.length < 3 || title.length > 200) {
                alert('Title must be between 3 and 200 characters');
                return false;
            }
            if (message.length < 5 || message.length > 5000) {
                alert('Message must be between 5 and 5000 characters');
                return false;
            }
            return true;
        }
    </script>

</body>
</html>