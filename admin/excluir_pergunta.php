<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

/* EXCLUIR OPÇÕES PRIMEIRO */
$conn->query("DELETE FROM opcoes WHERE pergunta_id=$id");

/* EXCLUIR RESPOSTAS */
$conn->query("DELETE FROM respostas WHERE pergunta_id=$id");

/* EXCLUIR PERGUNTA */
$conn->query("DELETE FROM perguntas WHERE id=$id");

/* VOLTAR */
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;