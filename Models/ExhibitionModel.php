<?php
require_once __DIR__ . '/db.php';

function exhibitions_all() {
    return db_all('SELECT e.*, u.name AS creator,
                   (SELECT COUNT(*) FROM submissions s WHERE s.exhibition_id = e.id) AS submission_count
                   FROM exhibitions e LEFT JOIN users u ON u.id = e.created_by
                   ORDER BY e.deadline DESC, e.id DESC');
}
/** Exhibitions that currently accept submissions. */
function exhibitions_open() {
    return db_all("SELECT * FROM exhibitions WHERE status = 'open' AND deadline >= CURDATE() ORDER BY deadline ASC");
}
function exhibition_find($id) {
    return db_one('SELECT * FROM exhibitions WHERE id = ?', 'i', [$id]);
}
function exhibition_create($title, $type, $category, $deadline, $description, $userId) {
    $r = db_run('INSERT INTO exhibitions (title, type, category, deadline, description, created_by) VALUES (?,?,?,?,?,?)',
        'sssssi', [$title, $type, $category, $deadline, $description, $userId]);
    return $r['id'];
}
function exhibition_set_status($id, $status) {
    db_run('UPDATE exhibitions SET status = ? WHERE id = ?', 'si', [$status, $id]);
}
function exhibition_delete($id) {
    db_run('DELETE FROM exhibitions WHERE id = ?', 'i', [$id]);
}
function exhibition_is_open($e) {
    return $e && $e['status'] === 'open' && $e['deadline'] >= date('Y-m-d');
}
