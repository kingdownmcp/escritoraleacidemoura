<?php
require_once '../includes/conexao.php';

$id = intval($_GET['id']);

$conn->query("DELETE FROM comentarios WHERE id=$id");

header("Location: comentarios.php");