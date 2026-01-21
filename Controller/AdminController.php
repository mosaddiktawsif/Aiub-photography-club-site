<?php
session_start();
require_once __DIR__ . '/../Models/db.php';
require_once __DIR__ . '/../Models/csrf.php';


if (isset($_POST['register_user'])) {
    // Validate CSRF token
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!validateCSRFToken($csrf_token)) {
        header("Location: ../View/signup.php?error=csrf");
        exit;
    }
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    // Input validation
    if (empty($user) || empty($pass)) {
        header("Location: ../View/signup.php?error=empty");
        exit;
    }
    if (strlen($user) < 3 || strlen($user) > 50) {
        header("Location: ../View/signup.php?error=username_length");
        exit;
    }
    if (strlen($pass) < 6) {
        header("Location: ../View/signup.php?error=password_short");
        exit;
    }

    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    if (!$check) { die("Prepare failed: " . $conn->error); }
    $check->bind_param("s", $user);
    $check->execute();
    $checkRes = $check->get_result();
    if ($checkRes && $checkRes->num_rows > 0) {
        header("Location: ../View/signup.php?error=exists");
        exit;
    }

    // Hash the password
    $hashedPass = password_hash($pass, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    if (!$stmt) { die("Prepare failed: " . $conn->error); }
    $stmt->bind_param("ss", $user, $hashedPass);

    if ($stmt->execute()) {
        header("Location: ../View/signup.php?success=1");
        exit;
    } else {
        die("Error: " . $conn->error);
    }
}


if (isset($_POST['login'])) {
    // Validate CSRF token
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!validateCSRFToken($csrf_token)) {
        header("Location: ../View/login.php?error=csrf");
        exit;
    }

    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    if (empty($user) || empty($pass)) {
        header("Location: ../View/login.php?error=empty");
        exit;
    }

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    if (!$stmt) { die("Prepare failed: " . $conn->error); }
    $stmt->bind_param("s", $user);
    if (!$stmt->execute()) { die("Execute failed: " . $stmt->error); }
    $res = $stmt->get_result();
    
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        // Verify the hashed password
        if (password_verify($pass, $row['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $row['username'];
            header("Location: ../View/dashboard.php");
            exit;
        }
    }
    header("Location: ../View/login.php?error=invalid");
    exit;

}


if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../View/login.php");
    exit;
}


if (isset($_POST['add_notice'])) {
    $title = $_POST['title'] ?? '';
    $message = $_POST['message'] ?? '';
    // Validation
    if (empty($title) || empty($message)) {
        header("Location: ../View/dashboard.php?error=notice_empty");
        exit;
    }
    if (strlen($title) < 3 || strlen($title) > 200) {
        header("Location: ../View/dashboard.php?error=notice_title_length");
        exit;
    }
    if (strlen($message) < 5 || strlen($message) > 5000) {
        header("Location: ../View/dashboard.php?error=notice_message_length");
        exit;
    }
    $stmt = $conn->prepare("INSERT INTO notices (title, message) VALUES (?, ?)");
    if (!$stmt) { die("Prepare failed: " . $conn->error); }
    $stmt->bind_param("ss", $title, $message);

    if ($stmt->execute()) {
        header("Location: ../View/dashboard.php?success=notice");
        exit;
    } else {
        die("Insert failed: " . $stmt->error);
    }
}


if (isset($_POST['add_blog'])) {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    // Validation
    if (empty($title) || empty($content)) {
        header("Location: ../View/dashboard.php?error=blog_empty");
        exit;
    }
    if (strlen($title) < 3 || strlen($title) > 200) {
        header("Location: ../View/dashboard.php?error=blog_title_length");
        exit;
    }
    if (strlen($content) < 10 || strlen($content) > 10000) {
        header("Location: ../View/dashboard.php?error=blog_content_length");
        exit;
    }
    $stmt = $conn->prepare("INSERT INTO blogs (title, content) VALUES (?, ?)");
    if (!$stmt) { die("Prepare failed: " . $conn->error); }
    $stmt->bind_param("ss", $title, $content);

    if ($stmt->execute()) {
        header("Location: ../View/dashboard.php?success=blog");
        exit;
    } else {
        die("Insert failed: " . $stmt->error);
    }
}


if (isset($_POST['upload_photo'])) {
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        header("Location: ../View/dashboard.php?error=upload_error");
        exit;
    }

    $description = $_POST['description'] ?? '';

    // Validation
    if (empty($description)) {
        header("Location: ../View/dashboard.php?error=description_empty");
        exit;
    }
    if (strlen($description) > 500) {
        header("Location: ../View/dashboard.php?error=description_long");
        exit;
    }

    // File type validation
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed = array('jpg', 'jpeg', 'png', 'gif');
    if (!in_array($ext, $allowed)) {
        header("Location: ../View/dashboard.php?error=invalid_file_type");
        exit;
    }

    // File size validation (max 5MB)
    if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
        header("Location: ../View/dashboard.php?error=file_too_large");
        exit;
    }

    $uploadDir = __DIR__ . '/../Assets/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $safeName = uniqid('img_', true) . '.' . $ext;
    $targetPath = $uploadDir . '/' . $safeName;
    $webPath = 'Assets/uploads/' . $safeName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
        header("Location: ../View/dashboard.php?error=move_failed");
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO gallery (description, image_path) VALUES (?, ?)");
    if (!$stmt) { die("Prepare failed: " . $conn->error); }
    $stmt->bind_param("ss", $description, $webPath);

    if ($stmt->execute()) {
        header("Location: ../View/dashboard.php?success=gallery");
        exit;
    } else {
        die("Insert failed: " . $conn->error);
    }
}


if (isset($_POST['publish_result'])) {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $qty = intval($_POST['qty'] ?? 0);
    // Validation
    if (empty($name) || empty($phone) || $qty <= 0) {
        header("Location: ../View/dashboard.php?error=result_empty");
        exit;
    }
    if (strlen($name) < 2 || strlen($name) > 100) {
        header("Location: ../View/dashboard.php?error=name_length");
        exit;
    }
    if (!preg_match('/^[0-9]{10,15}$/', $phone)) {
        header("Location: ../View/dashboard.php?error=phone_invalid");
        exit;
    }
    if ($qty < 1 || $qty > 500) {
        header("Location: ../View/dashboard.php?error=qty_invalid");
        exit;
    }
    $stmt = $conn->prepare("INSERT INTO results (participant_name, contact_number, selected_photo_qty) VALUES (?, ?, ?)");
    if (!$stmt) { die("Prepare failed: " . $conn->error); }
    $stmt->bind_param("ssi", $name, $phone, $qty);

    if ($stmt->execute()) {
        header("Location: ../View/dashboard.php?success=result");
        exit;
    } else {
        die("Insert failed: " . $stmt->error);
    }
}


if (isset($_POST['delete_notice'])) {
    $id = intval($_POST['id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM notices WHERE id = ?");
    if (!$stmt) { die("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: ../View/notice_list.php?deleted=1");
        exit;
    } else {
        die("Delete failed: " . $stmt->error);
    }
}


if (isset($_POST['delete_blog'])) {
    $id = intval($_POST['id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM blogs WHERE id = ?");
    if (!$stmt) { die("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: ../View/blog_list.php?deleted=1");
        exit;
    } else {
        die("Delete failed: " . $stmt->error);
    }
}


if (isset($_POST['delete_photo'])) {
    $id = intval($_POST['id'] ?? 0);


    $q = $conn->prepare("SELECT image_path FROM gallery WHERE id = ?");
    if ($q) {
        $q->bind_param("i", $id);
        $q->execute();
        $r = $q->get_result();
        if ($r && $row = $r->fetch_assoc()) {
            $img = $row['image_path'];
            if ($img) {
                $filePath = __DIR__ . '/../' . ltrim($img, '/');
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
            }
        }
    }

    $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
    if (!$stmt) { die("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: ../View/gallery.php?deleted=1");
        exit;
    } else {
        die("Delete failed: " . $stmt->error);
    }
}


if (isset($_POST['delete_result'])) {
    $id = intval($_POST['id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM results WHERE id = ?");
    if (!$stmt) { die("Prepare failed: " . $conn->error); }
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: ../View/results.php?deleted=1");
        exit;
    } else {
        die("Delete failed: " . $stmt->error);
    }
}


// Edit notice
if (isset($_POST['edit_notice'])) {
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!validateCSRFToken($csrf_token)) {
        header("Location: ../View/notice_list.php?error=csrf");
        exit;
    }
    
    $id = intval($_POST['id'] ?? 0);
    $title = $_POST['title'] ?? '';
    $message = $_POST['message'] ?? '';
    
    if ($id <= 0 || empty($title) || empty($message)) {
        header("Location: ../View/notice_list.php?error=invalid");
        exit;
    }
    if (strlen($title) < 3 || strlen($title) > 200 || strlen($message) < 5 || strlen($message) > 5000) {
        header("Location: ../View/notice_list.php?error=validation");
        exit;
    }
    
    $stmt = $conn->prepare("UPDATE notices SET title = ?, message = ? WHERE id = ?");
    if (!$stmt) { die("Prepare failed: " . $conn->error); }
    $stmt->bind_param("ssi", $title, $message, $id);
    if ($stmt->execute()) {
        header("Location: ../View/notice_list.php?success=updated");
        exit;
    } else {
        die("Update failed: " . $conn->error);
    }
}


// Edit blog
if (isset($_POST['edit_blog'])) {
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!validateCSRFToken($csrf_token)) {
        header("Location: ../View/blog_list.php?error=csrf");
        exit;
    }
    
    $id = intval($_POST['id'] ?? 0);
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    
    if ($id <= 0 || empty($title) || empty($content)) {
        header("Location: ../View/blog_list.php?error=invalid");
        exit;
    }
    if (strlen($title) < 3 || strlen($title) > 200 || strlen($content) < 10 || strlen($content) > 10000) {
        header("Location: ../View/blog_list.php?error=validation");
        exit;
    }
    
    $stmt = $conn->prepare("UPDATE blogs SET title = ?, content = ? WHERE id = ?");
    if (!$stmt) { die("Prepare failed: " . $conn->error); }
    $stmt->bind_param("ssi", $title, $content, $id);
    if ($stmt->execute()) {
        header("Location: ../View/blog_list.php?success=updated");
        exit;
    } else {
        die("Update failed: " . $conn->error);
    }
}


// Edit result
if (isset($_POST['edit_result'])) {
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!validateCSRFToken($csrf_token)) {
        header("Location: ../View/results.php?error=csrf");
        exit;
    }
    
    $id = intval($_POST['id'] ?? 0);
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $qty = intval($_POST['qty'] ?? 0);
    
    if ($id <= 0 || empty($name) || empty($phone) || $qty <= 0) {
        header("Location: ../View/results.php?error=invalid");
        exit;
    }
    if (strlen($name) < 2 || strlen($name) > 100 || !preg_match('/^[0-9]{10,15}$/', $phone) || $qty < 1 || $qty > 500) {
        header("Location: ../View/results.php?error=validation");
        exit;
    }
    
    $stmt = $conn->prepare("UPDATE results SET participant_name = ?, contact_number = ?, selected_photo_qty = ? WHERE id = ?");
    if (!$stmt) { die("Prepare failed: " . $conn->error); }
    $stmt->bind_param("ssii", $name, $phone, $qty, $id);
    if ($stmt->execute()) {
        header("Location: ../View/results.php?success=updated");
        exit;
    } else {
        die("Update failed: " . $conn->error);
    }
}


header("Location: ../View/dashboard.php");
exit;
?>