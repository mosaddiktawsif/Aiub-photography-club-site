<?php
require_once __DIR__ . '/db.php';

//  blogs 
function blogs_page($page, $perPage) {
    $perPage = (int) $perPage;
    $offset  = max(0, ((int) $page - 1) * $perPage);
    return db_all("SELECT b.*, u.name AS author FROM blogs b LEFT JOIN users u ON u.id = b.author_id
                   ORDER BY b.created_at DESC, b.id DESC LIMIT $perPage OFFSET $offset");
}
function blogs_count() {
    return (int) db_val('SELECT COUNT(*) FROM blogs');
}
function blogs_latest($limit) {
    $limit = (int) $limit;
    return db_all("SELECT b.*, u.name AS author FROM blogs b LEFT JOIN users u ON u.id = b.author_id ORDER BY b.created_at DESC, b.id DESC LIMIT $limit");
}
function blog_find($id) {
    return db_one('SELECT b.*, u.name AS author FROM blogs b LEFT JOIN users u ON u.id = b.author_id WHERE b.id = ?', 'i', [$id]);
}
function blog_create($title, $content, $image, $authorId) {
    return db_run('INSERT INTO blogs (title, content, image_path, author_id) VALUES (?,?,?,?)',
        'sssi', [$title, $content, $image, $authorId])['id'];
}
function blog_update($id, $title, $content, $image) {
    db_run('UPDATE blogs SET title = ?, content = ?, image_path = ? WHERE id = ?', 'sssi', [$title, $content, $image, $id]);
}
function blog_delete($id) {
    db_run('DELETE FROM blogs WHERE id = ?', 'i', [$id]);
}

//notices 
function notices_all() {
    return db_all('SELECT n.*, u.name AS author FROM notices n LEFT JOIN users u ON u.id = n.created_by ORDER BY n.created_at DESC, n.id DESC');
}
function notices_latest($limit) {
    $limit = (int) $limit;
    return db_all("SELECT * FROM notices ORDER BY created_at DESC, id DESC LIMIT $limit");
}
function notice_find($id) {
    return db_one('SELECT * FROM notices WHERE id = ?', 'i', [$id]);
}
function notice_create($title, $body, $userId) {
    return db_run('INSERT INTO notices (title, body, created_by) VALUES (?,?,?)', 'ssi', [$title, $body, $userId])['id'];
}
function notice_update($id, $title, $body) {
    db_run('UPDATE notices SET title = ?, body = ? WHERE id = ?', 'ssi', [$title, $body, $id]);
}
function notice_delete($id) {
    db_run('DELETE FROM notices WHERE id = ?', 'i', [$id]);
}

//  results 
function results_search($term = '') {
    $sql = 'SELECT r.*, e.title AS exhibition_title FROM results r LEFT JOIN exhibitions e ON e.id = r.exhibition_id';
    if ($term !== '') {
        $like = '%' . $term . '%';
        return db_all($sql . ' WHERE r.participant_name LIKE ? OR r.participant_email LIKE ? ORDER BY r.created_at DESC, r.id DESC',
            'ss', [$like, $like]);
    }
    return db_all($sql . ' ORDER BY r.created_at DESC, r.id DESC');
}
function result_create($exhibitionId, $name, $email, $award, $photoTitle) {
    return db_run('INSERT INTO results (exhibition_id, participant_name, participant_email, award, photo_title) VALUES (?,?,?,?,?)',
        'issss', [$exhibitionId, $name, $email, $award, $photoTitle])['id'];
}
function result_delete($id) {
    db_run('DELETE FROM results WHERE id = ?', 'i', [$id]);
}
