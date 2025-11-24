<?php

$host = 'localhost';
$db   = 'tour_agency';
$user = 'root';
$pass = ''; // пока что пустой 
$charset = 'utf8mb4';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Conexiunea la baza de date a eșuat: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>