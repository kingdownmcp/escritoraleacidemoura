<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM livros WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: livros.php");