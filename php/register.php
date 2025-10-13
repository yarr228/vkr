<?php
	require_once("db.php");
$login = $_POST['login'];
$password = $_POST['password'];

$sql = "INSERT INTO `users` (login, password) VALUES ('$login', '$password')";


$conn -> query($sql);