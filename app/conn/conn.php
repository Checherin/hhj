<?php

$conn = null;

$db   = 'dady';
$user = 'root';
$pass = '';

try{
    $conn = new PDO('mysql:host=localhost;dbname=' . $db, $user, $pass);
} catch (PDOException $error){
    echo 'Ошибка подключения:' . $error->getMessage();
}