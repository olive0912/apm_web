<?php

include("../../mysql_connect.php");

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $password = $_POST['password'];
    //동시에 그대로 검증한다.
    $sql = "SELECT * FROM users WHERE id='$id' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);


    if ($row) {
        $_SESSION["id"] = $row['id'];
        header("Location: ../../index.php");
        exit;
        //없으면 실패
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