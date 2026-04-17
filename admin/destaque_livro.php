<?php

require_once '../includes/db.php';

$id = $_POST['id'];

$destaque = isset($_POST['destaque']) ? 1 : 0;

$conn->query("UPDATE livros SET destaque=$destaque WHERE id=$id");

header("Location: livros.php");