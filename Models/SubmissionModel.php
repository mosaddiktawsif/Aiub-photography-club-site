<?php
require_once __DIR__ . '/db.php';

//  single photos
function submission_create($userId, $exhibitionId, $title, $category, $description, $path, $thumb, $size) {
    $r = db_run('INSERT INTO submissions (user_id, exhibition_id, title, category, description, image_path, thumb_path, file_size)
                 VALUES (?,?,?,?,?,?,?,?)', 'iisssssi',
        [$userId, $exhibitionId, $title, $category, $description, $path, $thumb, $size]);
    return $r['id'];
}
function submissions_by_user($userId) {
    return db_all('SELECT s.*, e.title AS exhibition_title, e.type AS exhibition_type
                   FROM submissions s LEFT JOIN exhibitions e ON e.id = s.exhibition_id
                   WHERE s.user_id = ? ORDER BY s.created_at DESC, s.id DESC', 'i', [$userId]);
}
function submissions_all($status = '') {
    $sql = 'SELECT s.*, e.title AS exhibition_title, u.name AS author, u.email AS author_email
            FROM submissions s LEFT JOIN exhibitions e ON e.id = s.exhibition_id
            JOIN users u ON u.id = s.user_id';
    if ($status !== '') {
        return db_all($sql . ' WHERE s.status = ? ORDER BY s.created_at DESC, s.id DESC', 's', [$status]);
    }
    return db_all($sql . ' ORDER BY s.created_at DESC, s.id DESC');
}
function submission_find($id) {
    return db_one('SELECT * FROM submissions WHERE id = ?', 'i', [$id]);
}
function submission_set_status($id, $status, $note) {
    db_run('UPDATE submissions SET status = ?, admin_note = ? WHERE id = ?', 'ssi', [$status, $note, $id]);
}
function submission_counts_by_user($userId) {
    $rows = db_all('SELECT status, COUNT(*) AS c FROM submissions WHERE user_id = ? GROUP BY status', 'i', [$userId]);
    $out = ['Submitted' => 0, 'Accepted' => 0, 'Rejected' => 0];
    foreach ($rows as $r) $out[$r['status']] = (int) $r['c'];
    return $out;
}

// public gallery (= accepted photos) 
function gallery_items($category = '') {
    $sql = "SELECT s.id, s.title, s.category, s.image_path, s.thumb_path, u.name AS photographer
            FROM submissions s JOIN users u ON u.id = s.user_id WHERE s.status = 'Accepted'";
    if ($category !== '') {
        return db_all($sql . ' AND s.category = ? ORDER BY s.created_at DESC, s.id DESC', 's', [$category]);
    }
    return db_all($sql . ' ORDER BY s.created_at DESC, s.id DESC');
}
function gallery_latest($limit, $category = '') {
    $limit = (int) $limit;
    $sql = "SELECT s.id, s.title, s.category, s.image_path, s.thumb_path, u.name AS photographer
            FROM submissions s JOIN users u ON u.id = s.user_id WHERE s.status = 'Accepted'";
    if ($category !== '') {
        return db_all($sql . " AND s.category = ? ORDER BY s.created_at DESC, s.id DESC LIMIT $limit", 's', [$category]);
    }
    return db_all($sql . " ORDER BY s.created_at DESC, s.id DESC LIMIT $limit");
}

//photo stories (3-10 images)
function story_create($userId, $title, $description, array $images) {
    $db = db();
    $db->begin_transaction();
    try {
        $r = db_run('INSERT INTO stories (user_id, title, description) VALUES (?,?,?)', 'iss', [$userId, $title, $description]);
        $storyId = $r['id'];
        foreach ($images as $img) {
            db_run('INSERT INTO story_images (story_id, image_path, thumb_path, file_size) VALUES (?,?,?,?)',
                'issi', [$storyId, $img['path'], $img['thumb'], $img['size']]);
        }
        $db->commit();
        return $storyId;
    } catch (Throwable $e) {
        $db->rollback();
        throw $e;
    }
}
function story_images($storyId) {
    return db_all('SELECT * FROM story_images WHERE story_id = ? ORDER BY id', 'i', [$storyId]);
}
function stories_by_user($userId) {
    $rows = db_all('SELECT * FROM stories WHERE user_id = ? ORDER BY created_at DESC, id DESC', 'i', [$userId]);
    foreach ($rows as &$r) $r['images'] = story_images($r['id']);
    return $rows;
}
function stories_all($status = '') {
    $sql = 'SELECT st.*, u.name AS author, u.email AS author_email FROM stories st JOIN users u ON u.id = st.user_id';
    $rows = $status !== ''
        ? db_all($sql . ' WHERE st.status = ? ORDER BY st.created_at DESC, st.id DESC', 's', [$status])
        : db_all($sql . ' ORDER BY st.created_at DESC, st.id DESC');
    foreach ($rows as &$r) $r['images'] = story_images($r['id']);
    return $rows;
}
function story_find($id) {
    return db_one('SELECT * FROM stories WHERE id = ?', 'i', [$id]);
}
function story_set_status($id, $status, $note) {
    db_run('UPDATE stories SET status = ?, admin_note = ? WHERE id = ?', 'ssi', [$status, $note, $id]);
}
