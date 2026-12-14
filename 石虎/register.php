<?php
session_start();
require __DIR__ . '/conn.php';
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$country = filter_input(INPUT_POST, 'country', FILTER_VALIDATE_INT);
$profession = $_POST['profession'] ?? '';
if (!preg_match('/^[a-zA-Z0-9_]{1,64}$/D', $username) || !$password || strlen($password) > 72
    || $country < 1 || $country > 10 || !in_array($profession, ['government','business','conservation'], true)) {
    $_SESSION['sign_msg'] = '請確認帳號、密碼、國家與職業。';
    header('Location: signup.php');
    exit;
}
$name = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8');
$school = htmlspecialchars(trim($_POST['school'] ?? ''), ENT_QUOTES, 'UTF-8');
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare('INSERT INTO `user` (uname,username,password,school,country,profession) VALUES (?,?,?,?,?,?)');
$stmt->bind_param('ssssis', $name, $username, $hash, $school, $country, $profession);
try {
    $stmt->execute();
} catch (mysqli_sql_exception $e) {
    $_SESSION['sign_msg'] = $e->getCode() === 1062 ? '帳號已使用。' : '無法註冊，請檢查輸入。';
    header('Location: signup.php');
    exit;
}
$_SESSION['msg'] = '註冊成功，請登入。';
header('Location: enter.php');
