<?php include("../mysql_connect.php"); ?>

<?php
$id = trim($_POST['id'] ?? '');
$password = trim($_POST['password'] ?? '');

$sql = "INSERT INTO users (id, password) VALUES ('$id','$password')";
$result = mysqli_query($conn, $sql);

if ($result) {
    header('Location:../login.php');
} else {
    header('Location:register.php');
}

?>