<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

/* EXCLUIR OPÇÃO */
$conn->query("DELETE FROM opcoes WHERE id=$id");

/* VOLTAR */
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;