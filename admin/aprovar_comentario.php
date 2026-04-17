<?php
require_once '../includes/conexao.php';

$id = intval($_GET['id']);

$conn->query("
UPDATE comentarios
SET status = 1
WHERE id = $id
");

header("Location: comentarios.php");