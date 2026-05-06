<?php
session_start();

$file = "users.json";
$users = json_decode(file_get_contents($file), true);

$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];

// upload
$img = "";
if (!empty($_FILES['profile_pic']['name'])) {
    $img = "uploads/" . time() . "_" . $_FILES['profile_pic']['name'];
    move_uploaded_file($_FILES['profile_pic']['tmp_name'], $img);
}

// verificar duplicado
foreach ($users as $u) {
    if ($u['username'] === $username) {
        die("Utilizador já existe!");
    }
}

$users[] = [
    "username"=>$username,
    "email"=>$email,
    "password"=>$password,
    "role"=>$role,
    "img"=>$img
];

file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

$_SESSION['user'] = $username;
$_SESSION['img'] = $img;

header("Location: ../index.php");