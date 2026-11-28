<?php
require_once __DIR__ . '/db.php';

function user_find($id) {
    return db_one('SELECT * FROM users WHERE id = ?', 'i', [$id]);
}
function user_find_by_email($email) {
    return db_one('SELECT * FROM users WHERE email = ?', 's', [$email]);
}
function user_email_taken($email, $exceptId = 0) {
    return (bool) db_one('SELECT id FROM users WHERE email = ? AND id <> ?', 'si', [$email, $exceptId]);
}
function user_create($name, $email, $hash, $photoRole, $token) {
    $r = db_run('INSERT INTO users (name, email, password_hash, photo_role, verify_token) VALUES (?,?,?,?,?)',
        'sssss', [$name, $email, $hash, $photoRole, $token]);
    return $r['id'];
}
function user_verify_token($token) {
    $u = db_one('SELECT id FROM users WHERE verify_token = ? AND email_verified = 0', 's', [$token]);
    if (!$u) return false;
    db_run('UPDATE users SET email_verified = 1, verify_token = NULL WHERE id = ?', 'i', [$u['id']]);
    return true;
}
function user_set_token($id, $token) {
    db_run('UPDATE users SET verify_token = ? WHERE id = ?', 'si', [$token, $id]);
}
function user_touch_login($id) {
    db_run('UPDATE users SET last_login = NOW() WHERE id = ?', 'i', [$id]);
}
function user_set_photo_role($id, $role) {
    db_run('UPDATE users SET photo_role = ? WHERE id = ?', 'si', [$role, $id]);
}
function users_all($search = '') {
    if ($search !== '') {
        $like = '%' . $search . '%';
        return db_all('SELECT * FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY created_at DESC', 'ss', [$like, $like]);
    }
    return db_all('SELECT * FROM users ORDER BY created_at DESC');
}
function user_admin_update($id, $name, $email, $role, $photoRole) {
    db_run('UPDATE users SET name = ?, email = ?, role = ?, photo_role = ? WHERE id = ?',
        'ssssi', [$name, $email, $role, $photoRole, $id]);
}
function user_set_status($id, $status) {
    db_run('UPDATE users SET status = ? WHERE id = ?', 'si', [$status, $id]);
}
function user_count_admins() {
    return (int) db_val("SELECT COUNT(*) FROM users WHERE role = 'admin' AND status = 'active'");
}
