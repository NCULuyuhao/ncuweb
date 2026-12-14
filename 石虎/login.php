<?php
session_start();
require __DIR__ . '/conn.php';
$stmt = $conn->prepare('SELECT * FROM `user` WHERE username = ?');
$stmt->bind_param('s', $_POST['username']);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row || !password_verify($_POST['password'] ?? '', $row['password'])) {
    $_SESSION['msg'] = '登入失敗，請確認帳號及密碼。';
    header('Location: enter.php');
    exit;
}
session_regenerate_id(true);
$_SESSION['id'] = $row['id'];
$_SESSION['name'] = $row['uname'];
$_SESSION['profession'] = $row['profession'];
$_SESSION['country'] = $row['country'];
header('Location: index2.php');
