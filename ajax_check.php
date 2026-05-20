<?php
include 'app/config.php';

$email = $_GET['email'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "exists";
} else {
    echo "ok";
}
?>