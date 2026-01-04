<?php
include "../../mysql_connect.php";
session_start();

$id = $_POST['id'] ?? '';
$password = $_POST['password'] ?? '';

// 사용자가 엔터 포함해서 입력했을 경우 그대로 해시됨
$hash_password = md5($password);

$sql = "SELECT * FROM users 
        WHERE username='$id' 
        AND password='$hash_password'";

$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    $_SESSION['id'] = $row['username'];
    header("Location: ../../index.php");
    exit;
}

echo "<script>alert('로그인 실패'); history.back();</script>";
