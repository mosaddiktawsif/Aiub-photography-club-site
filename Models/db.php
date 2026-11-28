<?php
/** Database connection + small prepared-statement helpers.*/

function db() {
    static $conn = null;
    if ($conn === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
            $conn->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            die('Database connection failed. Start MySQL, import database/schema.sql and check config/config.php.'
                . (DEBUG ? ' (' . htmlspecialchars($e->getMessage()) . ')' : ''));
        }
    }
    return $conn;
}

function db_stmt($sql, $types = '', $params = []) {
    $st = db()->prepare($sql);
    if ($types !== '') {
        $st->bind_param($types, ...$params);
    }
    $st->execute();
    return $st;
}

/** SELECT many rows -> array of assoc arrays */
function db_all($sql, $types = '', $params = []) {
    $st = db_stmt($sql, $types, $params);
    $res = $st->get_result();
    $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    $st->close();
    return $rows;
}

/** SELECT one row -> assoc array or null */
function db_one($sql, $types = '', $params = []) {
    $rows = db_all($sql, $types, $params);
    return $rows ? $rows[0] : null;
}

/** SELECT a single value */
function db_val($sql, $types = '', $params = []) {
    $row = db_one($sql, $types, $params);
    return $row ? reset($row) : null;
}

/** INSERT/UPDATE/DELETE -> ['affected' => n, 'id' => last insert id] */
function db_run($sql, $types = '', $params = []) {
    $st = db_stmt($sql, $types, $params);
    $out = ['affected' => $st->affected_rows, 'id' => $st->insert_id];
    $st->close();
    return $out;
}
