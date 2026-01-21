<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . '/../Models/csrf.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../Assets/css/style.css">
</head>
<body>
    <nav>
        <a href="../index.php">HOME</a>
        <a href="blog_list.php">BLOG</a>
        <a href="notice_list.php">NOTICE BOARD</a>
        <a href="gallery.php">GALLERY</a>
        <a href="results.php">RESULTS</a>
        <a href="../Controller/Logout.php">LOGOUT</a>
        <span style="margin-left:auto; color:white; font-weight:bold;">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</span>
    </nav>

    <div class="container">
        <div class="admin-header">
            <h1>Admin Dashboard</h1>
            <div class="header-actions">
                <a class="home-link" href="../index.php">Home</a>
                <a class="btn warn" href="../Controller/Logout.php">Logout</a>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert-success">
                <?php
                $msg = '';
                switch ($_GET['success']) {
                    case 'notice': $msg = 'Notice posted successfully.'; break;
                    case 'blog': $msg = 'Blog published successfully.'; break;
                    case 'gallery': $msg = 'Photo uploaded successfully.'; break;
                    case 'result': $msg = 'Result published successfully.'; break;
                    default: $msg = 'Action completed successfully.'; break;
                }
                echo htmlspecialchars($msg);
                ?>
                &nbsp;&nbsp;<a class="home-link" href="../index.php">Home</a>
            </div>
        <?php endif; ?>

        <div class="card">
            <h2>Post a Notice</h2>
            <form action="../Controller/AdminController.php" method="POST" onsubmit="return validateNoticeForm()">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <div class="form-row"><input type="text" name="title" placeholder="Notice Title (3-200 chars)" required></div>
                <div class="form-row"><textarea name="message" placeholder="Notice Details (5-5000 chars)" required></textarea></div>
                <div class="form-row"><button class="btn" type="submit" name="add_notice">Post Notice</button></div>
            </form>
        </div>

        <div class="card">
            <h2>Write a Blog</h2>
            <form action="../Controller/AdminController.php" method="POST" onsubmit="return validateBlogForm()">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <div class="form-row"><input type="text" name="title" placeholder="Blog Title (3-200 chars)" required></div>
                <div class="form-row"><textarea name="content" placeholder="Blog Content (10-10000 chars)" required></textarea></div>
                <div class="form-row"><button class="btn" type="submit" name="add_blog">Publish Blog</button></div>
            </form>
        </div>

        <div class="card">
            <h2>Upload to Gallery</h2>
            <form action="../Controller/AdminController.php" method="POST" enctype="multipart/form-data" onsubmit="return validateGalleryForm()">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <div class="form-row"><input type="text" name="description" placeholder="Photo Caption (1-500 chars)" required></div>
                <div class="form-row"><input type="file" name="image" accept="image/jpeg,image/png,image/gif" required></div>
                <div class="form-row"><button class="btn" type="submit" name="upload_photo">Upload</button></div>
            </form>
        </div>

        <div class="card">
            <h2>Publish Result</h2>
            <form action="../Controller/AdminController.php" method="POST" onsubmit="return validateResultForm()">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <div class="form-row"><input type="text" name="name" placeholder="Participant Name" required></div>
                <div class="form-row"><input type="text" name="phone" placeholder="Phone Number (10-15 digits)" required></div>
                <div class="form-row"><input type="number" name="qty" placeholder="Selected Photos Qty" min="1" max="500" required></div>
                <div class="form-row"><button class="btn" type="submit" name="publish_result">Publish</button></div>
            </form>
        </div>

    </div>

    <footer>
        <p>All rights reserved by AIUBPC 2026. Contact: 01854056655</p>
    </footer>

    <script>
        function validateNoticeForm() {
            const title = document.querySelector('input[name="title"]').value.trim();
            const message = document.querySelector('textarea[name="message"]').value.trim();
            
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

        function validateBlogForm() {
            const inputs = document.querySelectorAll('input[name="title"]');
            const title = inputs[inputs.length - 1].value.trim();
            const textareas = document.querySelectorAll('textarea');
            const content = textareas[textareas.length - 1].value.trim();
            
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

        function validateGalleryForm() {
            const description = document.querySelector('input[name="description"]').value.trim();
            const fileInput = document.querySelector('input[name="image"]');
            
            if (description.length < 1 || description.length > 500) {
                alert('Description must be between 1 and 500 characters');
                return false;
            }
            if (fileInput.files.length === 0) {
                alert('Please select an image');
                return false;
            }
            
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(fileInput.files[0].type)) {
                alert('Only JPG, PNG, and GIF files are allowed');
                return false;
            }
            
            if (fileInput.files[0].size > 5 * 1024 * 1024) {
                alert('File size must be less than 5MB');
                return false;
            }
            return true;
        }

        function validateResultForm() {
            const name = document.querySelector('input[name="name"]').value.trim();
            const phone = document.querySelector('input[name="phone"]').value.trim();
            const qty = parseInt(document.querySelector('input[name="qty"]').value);
            
            if (name.length < 2 || name.length > 100) {
                alert('Name must be between 2 and 100 characters');
                return false;
            }
            if (!/^[0-9]{10,15}$/.test(phone)) {
                alert('Phone must be 10-15 digits');
                return false;
            }
            if (qty < 1 || qty > 500) {
                alert('Quantity must be between 1 and 500');
                return false;
            }
            return true;
        }
    </script>

</body>
</html>
