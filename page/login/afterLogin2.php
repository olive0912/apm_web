<?php include("../../mysql_connect.php"); ?>


<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = trim($_POST['id'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $sql = "select * from users where id='$id'";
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
        if ($row['password'] == $password) {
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







<?php

// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $id = $_POST["id"];
//     $password = $_POST["password"];
//     $validId = "admin";
//     $validPassword = "1234";

//     if ($success = ($id === $validId && $password === $validPassword)) {
//         header("Location:index.php");
//     } else {
//         header("Location:login.php");
//     }

// } else {
//     exit(0);
// }

?>