<?php
require_once '../includes/db.php';

$id = $_GET['id'];

$enquete = $conn->query("SELECT status FROM enquetes WHERE id=$id")->fetch_assoc();

$novo = ($enquete['status'] == 'ativa') ? 'inativa' : 'ativa';

$conn->query("UPDATE enquetes SET status='$novo' WHERE id=$id");

header("Location: enquetes.php");