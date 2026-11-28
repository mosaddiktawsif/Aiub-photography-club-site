<?php

require_once __DIR__ . '/bootstrap.php';
require_post();

$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {

    case 'register': {                                             
        $name  = post_str('name', 100);
        $email = strtolower(post_str('email', 150));
        $pass  = isset($_POST['password']) ? (string) $_POST['password'] : '';
        $pass2 = isset($_POST['password_confirm']) ? (string) $_POST['password_confirm'] : '';
        $role  = post_str('photo_role', 30);
        $errors = [];

        if (mb_strlen($name) < 2) $errors[] = 'Please enter your full name.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
        if (strlen($pass) < MIN_PASSWORD) $errors[] = 'Password must be at least ' . MIN_PASSWORD . ' characters.';
        if ($pass !== $pass2) $errors[] = 'Passwords do not match.';
        if (!in_array($role, PHOTO_ROLES, true)) $errors[] = 'Please choose a valid photography category.';
        if (!$errors && user_email_taken($email)) $errors[] = 'That email is already registered. Try logging in.';

        if ($errors) {
            foreach ($errors as $er) flash('error', $er);
            old_set($_POST);
            redirect('Views/register.php');
        }

        $token = bin2hex(random_bytes(32));
        try {
            user_create($name, $email, password_hash($pass, PASSWORD_DEFAULT), $role, $token);
        } catch (mysqli_sql_exception $ex) {                        
            flash('error', 'That email is already registered. Try logging in.');
            old_set($_POST);
            redirect('Views/register.php');
        }
        old_clear();
        send_verification_mail($name, $email, $token);
        flash('success', 'Account created! Please verify your email, then log in.');
        redirect('Views/verify.php?sent=1');
    }

    case 'login': {                                                
        $email = strtolower(post_str('email', 150));
        $pass  = isset($_POST['password']) ? (string) $_POST['password'] : '';
        $user  = ($email !== '') ? user_find_by_email($email) : null;

        if (!$user || !password_verify($pass, $user['password_hash'])) {
            flash('error', 'Incorrect email or password.');
            old_set(['email' => $email]);
            redirect('Views/login.php');
        }
        if ($user['status'] === 'blocked') {
            flash('error', 'Your account has been blocked. Please contact a club admin.');
            redirect('Views/login.php');
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        user_touch_login($user['id']);
        old_clear();
        flash('success', 'Welcome back, ' . $user['name'] . '!');
        redirect('Views/dashboard.php');
    }

    case 'logout': {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        session_start();
        flash('success', 'You have been logged out.');
        redirect('index.php');
    }

    case 'update_role': {                                         
        $u = require_login();
        $role = post_str('photo_role', 30);
        if (!in_array($role, PHOTO_ROLES, true)) {
            flash('error', 'Please choose a valid photography category.');
        } else {
            user_set_photo_role($u['id'], $role);
            flash('success', 'Your photography category is now "' . $role . '".');
        }
        redirect('Views/dashboard.php');
    }

    case 'resend_verification': {                                   
        $u = require_login();
        if ($u['email_verified']) {
            flash('info', 'Your email is already verified.');
        } else {
            $token = bin2hex(random_bytes(32));
            user_set_token($u['id'], $token);
            send_verification_mail($u['name'], $u['email'], $token);
            flash('success', 'A new verification link has been sent.');
        }
        redirect('Views/dashboard.php');
    }

    default:
        redirect('index.php');
}
