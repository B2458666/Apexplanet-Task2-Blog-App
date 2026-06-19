<?php

session_start();
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username'";
$result = $conn->query($sql);

$user = $result->fetch_assoc();

if($user && password_verify($password, $user['password']))
{
    echo "Login Successful";
}
else
{
    echo "Invalid Username or Password";
}

?>