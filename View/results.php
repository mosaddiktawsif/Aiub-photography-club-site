<?php
require_once __DIR__ . '/../Models/db.php';
require_once __DIR__ . '/../Models/csrf.php';
session_start();
$admin = !empty($_SESSION['admin_logged_in']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Results - AIUB Photography Club</title>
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
            <h1>Results</h1>
            <a class="home-link" href="../index.php">Home</a>
        </div>

        <?php
        $res = $conn->query("SELECT id, participant_name, contact_number, selected_photo_qty FROM results ORDER BY id DESC");
        if ($res && $res->num_rows > 0) {
            echo '<table>';
            echo '<tr><th>#</th><th>Name</th><th>Contact</th><th>Selected Photos</th><th>Action</th></tr>';
            $i = 1;
            while ($row = $res->fetch_assoc()) {
                echo '<tr>';
                echo '<td>' . $i++ . '</td>';
                echo '<td>' . htmlspecialchars($row['participant_name']) . '</td>';
                echo '<td>' . htmlspecialchars($row['contact_number']) . '</td>';
                echo '<td>' . intval($row['selected_photo_qty']) . '</td>';
                echo '<td>';
                if ($admin) {
                    echo '<button type="button" class="btn secondary editBtn" data-id="' . intval($row['id']) . '" data-name="' . htmlspecialchars($row['participant_name'], ENT_QUOTES) . '" data-phone="' . htmlspecialchars($row['contact_number'], ENT_QUOTES) . '" data-qty="' . intval($row['selected_photo_qty']) . '" style="margin-right:8px;">Edit</button>';
                    echo '<form method="POST" action="../Controller/AdminController.php" style="display:inline;" onsubmit="return confirm(\'Delete this result?\');">';
                    echo '<input type="hidden" name="id" value="' . intval($row['id']) . '">';
                    echo '<button class="btn secondary" type="submit" name="delete_result">Delete</button>';
                    echo '</form>';
                }
                echo '</td>';
                echo '</tr>';
            }
            echo '</table>';
        } else {
            echo '<p>No results published yet.</p>';
        }
        ?>
    </div>

    <footer>
        <p>All rights reserved by AIUBPC 2026. Contact: 01854056655</p>
    </footer>

    <div id="editModal" style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:white;padding:30px;border:1px solid #ccc;border-radius:8px;z-index:2000;box-shadow:0 4px 6px rgba(0,0,0,0.1);width:90%;max-width:500px;">
        <h2>Edit Result</h2>
        <form method="POST" action="../Controller/AdminController.php" onsubmit="return validateEditResultForm()">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
            <input type="hidden" name="id" id="editResultId">
            <div class="form-row">
                <input type="text" name="name" id="editResultName" placeholder="Participant Name" required>
            </div>
            <div class="form-row">
                <input type="text" name="phone" id="editResultPhone" placeholder="Phone (10-15 digits)" required>
            </div>
            <div class="form-row">
                <input type="number" name="qty" id="editResultQty" placeholder="Selected Photos" min="1" max="500" required>
            </div>
            <div class="form-row" style="display:flex;gap:10px;">
                <button class="btn" type="submit" name="edit_result">Save Changes</button>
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
                const name = this.getAttribute('data-name');
                const phone = this.getAttribute('data-phone');
                const qty = this.getAttribute('data-qty');
                openEditModal(id, name, phone, qty);
            });
        });

        function openEditModal(id, name, phone, qty) {
            document.getElementById('editResultId').value = id;
            document.getElementById('editResultName').value = name;
            document.getElementById('editResultPhone').value = phone;
            document.getElementById('editResultQty').value = qty;
            document.getElementById('editModal').style.display = 'block';
            document.getElementById('editOverlay').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
            document.getElementById('editOverlay').style.display = 'none';
        }

        function validateEditResultForm() {
            const name = document.getElementById('editResultName').value.trim();
            const phone = document.getElementById('editResultPhone').value.trim();
            const qty = parseInt(document.getElementById('editResultQty').value);
            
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