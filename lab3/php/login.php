<?php
session_start();

$users = json_decode(file_get_contents("users.json"), true);

$username = $_POST['username'];
$password = $_POST['password'];

foreach ($users as $u) {
    if ($u['username'] === $username && password_verify($password, $u['password'])) {
        $_SESSION['user'] = $username;
        $_SESSION['img'] = $img;
        echo $_SESSION['img'];
        //header("Location: ../index.php");
        //exit;
    }
}
echo "Login inválido";