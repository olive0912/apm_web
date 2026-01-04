<?php
include("../../mysql_connect.php");

header("Content-Type: text/html; charset=UTF-8");

$id = trim($_POST['id'] ?? '');
$password = trim($_POST['password'] ?? '');
$name = trim($_POST['name'] ?? '이름없음');
$phone = trim($_POST['phone'] ?? '');

if ($id === '' || $password === '') {
    echo "<script>
        alert('ID나 비밀번호가 비어있습니다.'); 
        history.back();
    </script>";
    exit;
}

$check_sql = "SELECT * FROM users WHERE id = '$id'";
$check_result = mysqli_query($conn, $check_sql);

if (mysqli_num_rows($check_result) > 0) {
    echo "<script>alert('이미 존재하는 아이디입니다.'); history.back();</script>";
    exit;
}

$sql = "INSERT INTO users (id, password, name) VALUES ('$id', '$password', '$name')";
$result = mysqli_query($conn, $sql);

if ($result) {
    $sql_members = "INSERT INTO members (user_id, name, phone) VALUES ('$id', '$name', '$phone')";
    mysqli_query($conn, $sql_members);

    echo "<script>alert('회원가입이 완료되었습니다.'); location.href='../login/login.php';</script>";
} else {
    echo "<script>alert('회원가입에 실패했습니다. (DB 오류)'); location.href='register.php';</script>";
}
?>