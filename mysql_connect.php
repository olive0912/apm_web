<?php
$host = 'localhost';
$username = 'webuser';
$password = '1234';
$database = 'apm_web';

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die('DB 연결 실패: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
?>