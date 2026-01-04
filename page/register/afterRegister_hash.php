<?php
// DB 연결
include("../../mysql_connect.php");

header("Content-Type: text/html; charset=UTF-8");

// 입력값 받기
$id = trim($_POST['id'] ?? '');
$password = trim($_POST['password'] ?? '');
$name = '이름없음'; // 기본값
$phone = trim($_POST['phone'] ?? '');

// 빈값 체크
if ($id === '' || $password === '') {
    echo "<script>
        alert('ID나 비밀번호가 비어있습니다.'); 
        history.back();
    </script>";
    exit;
}

// MD5로 해시
$hashed_password = hash('md5', $password);

// users 테이블
$sql = "INSERT INTO users (id, password, name) VALUES ('$id', '$hashed_password', '$name')";
$result = mysqli_query($conn, $sql);

if ($result) {
    $sql_members = "INSERT INTO members (user_id, name, phone) VALUES ('$id', '$name', '$phone')";
    mysqli_query($conn, $sql_members);

    echo "<script>
        alert('회원가입 성공.');
        location.href = '../login/login.php';
    </script>";
} else {
    // 에러 처리
    echo "<script>
        alert('이미 존재하는 ID입니다.'); 
        history.back();
    </script>";
}
?>