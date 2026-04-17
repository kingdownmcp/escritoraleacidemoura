<?php

$host = "localhost";
$user = "root";
$password = "Guevaraxispe";
$database = "leacide_db";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Erro de conexão com o banco: " . $conn->connect_error);
}

?>