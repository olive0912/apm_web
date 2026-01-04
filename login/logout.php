<?php
session_start(); //이
session_unset(); // 세션 변수 전체 제거
session_destroy(); // 세션 파기


setcookie(session_name(), '', time() - 3600, '/');



header("Location: /index.php");


exit;
?>