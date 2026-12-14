<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$password = getenv('DB_PASSWORD');
if (!$password) {
    http_response_code(503);
    exit('請依 README 設定本機資料庫。');
}
try {
    $conn = mysqli_connect(getenv('DB_HOST') ?: '127.0.0.1', getenv('DB_USER') ?: 'ncu_local',
        $password, getenv('DB_NAME') ?: 'ncu_local', (int)(getenv('DB_PORT') ?: 3306));
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(503);
    exit('本機資料庫尚未就緒，請核對連線設定。');
}
