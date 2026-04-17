<?php

include 'includes/db.php';

/* =========================
1. VALIDAR DADOS RECEBIDOS
========================= */

if (!isset($_POST['livro_id']) || !isset($_POST['email'])) {
    die("Dados inválidos.");
}

$livro_id = intval($_POST['livro_id']);
$email = trim($_POST['email']);

/* =========================
2. BUSCAR DADOS DO LIVRO
========================= */

$stmt = $conn->prepare("SELECT preco FROM livros WHERE id = ?");
$stmt->bind_param("i", $livro_id);
$stmt->execute();

$result = $stmt->get_result();
$livro = $result->fetch_assoc();

if (!$livro) {
    die("Livro não encontrado.");
}

$valor = $livro['preco'];

/* =========================
3. GERAR HASH ÚNICO
========================= */

$hash = bin2hex(random_bytes(16));

/* =========================
4. REGISTRAR VENDA
========================= */

$stmt = $conn->prepare("
INSERT INTO vendas 
(livro_id, email_cliente, valor, status, hash, data_venda)
VALUES (?, ?, ?, 'pendente', ?, NOW())
");

$stmt->bind_param("isds", $livro_id, $email, $valor, $hash);

$stmt->execute();

/* =========================
5. REDIRECIONAR PARA DOWNLOAD SEGURO
========================= */

header("Location: download.php?hash=" . $hash);
exit;

?>