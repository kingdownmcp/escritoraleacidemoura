<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

$id=$_GET['id'];

$conn->query("DELETE FROM parceiros WHERE id=$id");

header("Location: parceiros.php");