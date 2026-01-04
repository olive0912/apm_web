<?php

include("../../mysql_connect.php");

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = trim($_POST['id'] ?? '');
    $password = trim($_POST['password'] ?? '');


    $hash_password = hash('md5', $password);

    $sql = "SELECT * FROM users WHERE id='$id' AND password='$hash_password'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);


    if ($row) {
        $_SESSION["id"] = $row['id'];
        header("Location: ../../index.php");
        exit;

    } else {
        echo "
            <script>
                alert(\"로그인 실패.\");
                history.back();
            </script>";
        exit;
    }
}

?>