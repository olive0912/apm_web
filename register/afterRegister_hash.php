<?php include("../mysql_connect.php"); ?>

<?php
$id = trim($_POST['id'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($id === '' || $password === '') {
    echo
        "<script>
        alert('ID나 비밀번호가 비어있습니다.'); 
    history.back();
    </script>";
    exit;
}

$hash = hash('md5', $password);

$sql = "INSERT INTO users (id, password) VALUES ('$id','$hash')";
$result = mysqli_query($conn, $sql);


if ($result) {
    echo "<script>
    alert('회원가입 성공.')
    </script>";
    header('Location:../login.php');
    exit;
} else {
    echo "<script>
    alert('이미 존재하는 ID입니다.'); 
    history.back();
    </script>";
    exit;
}

?>