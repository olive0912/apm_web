<?php

include("../../mysql_connect.php");

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = trim($_POST['id'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $hash_password = hash('md5', $password);

    $sql = "SELECT * FROM users WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);


    if (!$row) {
        echo "
            <script>
                alert(\"아이디를 찾을 수 없습니다.\");
                history.back();
            </script>";
        exit;
    } else {
        if ($row['password'] == $hash_password) {
            $_SESSION['id'] = $row['id'];
            mysqli_close($conn);
            header("Location: ../../index.php");
            exit;
        } else {
            echo "
            <script>
                alert(\"비밀번호가 일치하지 않습니다.\");
                history.back();
            </script>";
            exit;
        }
    }
}

?>