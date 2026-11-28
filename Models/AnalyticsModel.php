<?php
require_once __DIR__ . '/db.php';

function analytics_summary() {
    $days = (int) ACTIVE_DAYS;
    return [
        'users'        => (int) db_val('SELECT COUNT(*) FROM users'),
        'verified'     => (int) db_val('SELECT COUNT(*) FROM users WHERE email_verified = 1'),
        'active_users' => (int) db_val("SELECT COUNT(*) FROM users WHERE last_login >= (NOW() - INTERVAL $days DAY)"),
        'submissions'  => (int) db_val('SELECT COUNT(*) FROM submissions'),
        'submitted'    => (int) db_val("SELECT COUNT(*) FROM submissions WHERE status = 'Submitted'"),
        'accepted'     => (int) db_val("SELECT COUNT(*) FROM submissions WHERE status = 'Accepted'"),
        'rejected'     => (int) db_val("SELECT COUNT(*) FROM submissions WHERE status = 'Rejected'"),
        'stories'      => (int) db_val('SELECT COUNT(*) FROM stories'),
        'exhibitions'  => (int) db_val('SELECT COUNT(*) FROM exhibitions'),
        'storage'      => (int) db_val('SELECT COALESCE((SELECT SUM(file_size) FROM submissions),0) + COALESCE((SELECT SUM(file_size) FROM story_images),0)'),
    ];
}
function analytics_by_category() {
    return db_all('SELECT category AS label, COUNT(*) AS value FROM submissions GROUP BY category ORDER BY value DESC');
}
function analytics_per_day($days = 14) {
    $days = (int) $days;
    $rows = db_all("SELECT DATE(created_at) AS d, COUNT(*) AS c FROM submissions
                    WHERE created_at >= (CURDATE() - INTERVAL " . ($days - 1) . " DAY) GROUP BY DATE(created_at)");
    $map = [];
    foreach ($rows as $r) $map[$r['d']] = (int) $r['c'];
    $out = [];
    for ($i = $days - 1; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-$i day"));
        $out[] = ['label' => date('d M', strtotime($d)), 'value' => isset($map[$d]) ? $map[$d] : 0];
    }
    return $out;
}
function analytics_top_exhibitions($limit = 5) {
    $limit = (int) $limit;
    return db_all("SELECT e.title AS label, COUNT(s.id) AS value FROM exhibitions e
                   LEFT JOIN submissions s ON s.exhibition_id = e.id GROUP BY e.id, e.title ORDER BY value DESC, e.id DESC LIMIT $limit");
}
function analytics_top_photographers($limit = 5) {
    $limit = (int) $limit;
    return db_all("SELECT u.name AS label, COUNT(s.id) AS value FROM users u JOIN submissions s ON s.user_id = u.id
                   GROUP BY u.id, u.name ORDER BY value DESC LIMIT $limit");
}
