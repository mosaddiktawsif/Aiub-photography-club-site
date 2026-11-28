<?php

function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function url($path = '') { return BASE_URL . '/' . ltrim($path, '/'); }
function asset($path) { return BASE_URL . '/Assets/' . ltrim($path, '/'); }
function upload_url($path) { return BASE_URL . '/uploads/' . ltrim($path, '/'); }
function redirect($path) { header('Location: ' . url($path)); exit; }
function fmt_date($d, $withTime = false) {
    if (!$d) return '';
    return date($withTime ? 'd M Y, H:i' : 'd M Y', strtotime($d));
}
function fmt_bytes($b) {
    if ($b >= 1048576) return round($b / 1048576, 1) . ' MB';
    if ($b >= 1024) return round($b / 1024) . ' KB';
    return $b . ' B';
}
function excerpt($html, $len = 160) {
    $t = trim(preg_replace('/\s+/', ' ', strip_tags(str_replace(['</p>', '<br>', '<br/>', '</li>'], ' ', $html))));
    return mb_strlen($t) > $len ? mb_substr($t, 0, $len - 1) . '…' : $t;
}
function mask_email($email) {
    $p = explode('@', $email, 2);
    if (count($p) < 2) return $email;
    return mb_substr($p[0], 0, 2) . str_repeat('*', max(2, mb_strlen($p[0]) - 2)) . '@' . $p[1];
}
function status_badge($status) {
    $cls = ['Submitted' => 'badge-pending', 'Accepted' => 'badge-ok', 'Rejected' => 'badge-bad',
            'open' => 'badge-ok', 'closed' => 'badge-bad', 'active' => 'badge-ok', 'blocked' => 'badge-bad'];
    return '<span class="badge ' . (isset($cls[$status]) ? $cls[$status] : '') . '">' . e($status) . '</span>';
}

// ---------- flash messages & old input -----------------------------------------
function flash($type, $msg) { $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg]; }
function flash_pull() { $f = isset($_SESSION['flash']) ? $_SESSION['flash'] : []; unset($_SESSION['flash']); return $f; }
function old_set(array $data) { unset($data['password'], $data['password_confirm'], $data['csrf']); $_SESSION['old'] = $data; }
function old($key, $default = '') {
    return isset($_SESSION['old'][$key]) ? $_SESSION['old'][$key] : $default;
}
function old_clear() { unset($_SESSION['old']); }

// ---------- CSRF -----------------------------------------------------------------
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check() {
    $ok = isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
    if (!$ok) {
        // A POST that exceeds post_max_size arrives completely empty
        if (empty($_POST) && !empty($_SERVER['CONTENT_LENGTH'])) {
            flash('error', 'The upload was too large for the server (post_max_size = ' . ini_get('post_max_size') . '). Try fewer or smaller photos.');
        } else {
            flash('error', 'Your session expired. Please try again.');
        }
        redirect(current_user() ? 'Views/dashboard.php' : 'Views/login.php');
    }
}

// ---------- auth -------------------------------------------------------------------
function current_user() {
    static $user = false;
    if ($user !== false) return $user;
    $user = null;
    if (!empty($_SESSION['user_id'])) {
        $u = user_find((int) $_SESSION['user_id']);
        if ($u && $u['status'] === 'active') {
            $user = $u;
        } else {
            unset($_SESSION['user_id']);   
        }
    }
    return $user;
}
function is_admin() { $u = current_user(); return $u && $u['role'] === 'admin'; }
function require_login() {
    $u = current_user();
    if (!$u) { flash('error', 'Please log in to continue.'); redirect('Views/login.php'); }
    return $u;
}
function require_admin() {
    $u = require_login();
    if ($u['role'] !== 'admin') { flash('error', 'Admin access only.'); redirect('Views/dashboard.php'); }
    return $u;
}
function require_verified() {
    $u = require_login();
    if (!$u['email_verified']) {
        flash('error', 'Please verify your email address before submitting photos.');
        redirect('Views/dashboard.php');
    }
    return $u;
}
function require_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
    csrf_check();
}

// email verification 
function verification_link($token) {
    $https  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $scheme = $https ? 'https' : 'http';
    $host   = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    return $scheme . '://' . $host . url('Views/verify.php?token=' . urlencode($token));
}
function send_verification_mail($name, $email, $token) {
    $link = verification_link($token);
    $subject = 'Verify your ' . APP_NAME . ' account';
    $body = "Hi $name,\r\n\r\nPlease verify your email address by opening this link:\r\n$link\r\n\r\nIf you did not register, ignore this email.";
    $sent = @mail($email, $subject, $body, 'From: ' . MAIL_FROM);
   // mail as local storage
    $dir = ROOT_PATH . '/storage';
    if (is_dir($dir) && is_writable($dir)) {
        @file_put_contents($dir . '/mail.log', '[' . date('Y-m-d H:i:s') . "] To: $email | $link\n", FILE_APPEND | LOCK_EX);
    }
    if (DEV_SHOW_VERIFY_LINK) $_SESSION['dev_verify_link'] = $link;
    return $sent;
}


function sanitize_html($html) {
    $allowed = ['p', 'br', 'b', 'strong', 'i', 'em', 'u', 'h2', 'h3', 'ul', 'ol', 'li', 'a', 'blockquote'];
    if (trim($html) === '') return '';
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8"><div id="root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    $root = $doc->getElementById('root');
    if (!$root) return e(strip_tags($html));
    $clean = function (DOMNode $node) use (&$clean, $allowed) {
        for ($i = $node->childNodes->length - 1; $i >= 0; $i--) {
            $child = $node->childNodes->item($i);
            if ($child->nodeType === XML_ELEMENT_NODE) {
                $tag = strtolower($child->nodeName);
                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed'], true)) {
                    $node->removeChild($child);
                    continue;
                }
                $clean($child);
                if (!in_array($tag, $allowed, true)) {
                    while ($child->firstChild) $node->insertBefore($child->firstChild, $child);
                    $node->removeChild($child);
                    continue;
                }
                $href = ($tag === 'a') ? $child->getAttribute('href') : '';
                while ($child->attributes->length) $child->removeAttributeNode($child->attributes->item(0));
                if ($tag === 'a' && preg_match('#^(https?://|mailto:)#i', $href)) {
                    $child->setAttribute('href', $href);
                    $child->setAttribute('rel', 'noopener noreferrer nofollow');
                    $child->setAttribute('target', '_blank');
                }
            } elseif ($child->nodeType !== XML_TEXT_NODE) {
                $node->removeChild($child);
            }
        }
    };
    $clean($root);
    $out = '';
    foreach ($root->childNodes as $c) $out .= $doc->saveHTML($c);
    return trim($out);
}


function post_str($key, $max = 255) {
    $v = isset($_POST[$key]) ? trim((string) $_POST[$key]) : '';
    return mb_substr($v, 0, $max);
}
function valid_date($d) {
    $t = DateTime::createFromFormat('Y-m-d', $d);
    return $t && $t->format('Y-m-d') === $d;
}
