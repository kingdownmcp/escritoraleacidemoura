<?php

include 'includes/db.php';

/* =========================
1. VALIDAR HASH
========================= */

if (!isset($_GET['hash'])) {
    die("Acesso inválido.");
}

$hash = trim($_GET['hash']);

if (empty($hash)) {
    die("Hash inválido.");
}

/* valida formato do hash */
if (!preg_match('/^[a-f0-9]{32}$/', $hash)) {
    die("Hash inválido.");
}

/* =========================
2. BUSCAR VENDA + LIVRO
========================= */

$stmt = $conn->prepare("
SELECT vendas.*, livros.titulo, livros.arquivo_ebook
FROM vendas
JOIN livros ON vendas.livro_id = livros.id
WHERE vendas.hash = ?
");

$stmt->bind_param("s", $hash);
$stmt->execute();

$result = $stmt->get_result();
$venda = $result->fetch_assoc();

/* =========================
3. VALIDAR VENDA
========================= */

if (!$venda) {
    die("Download não autorizado.");
}

/* =========================
4. VALIDAR EBOOK
========================= */

if (empty($venda['arquivo_ebook'])) {
    die("Este livro não possui ebook disponível.");
}

/* =========================
5. CAMINHO DO ARQUIVO
========================= */

$arquivo = "ebooks/" . $venda['arquivo_ebook'];

if (!file_exists($arquivo)) {
    die("Arquivo não encontrado.");
}

/* =========================
6. FORÇAR DOWNLOAD SEGURO
========================= */

if (ob_get_length()) {
    ob_clean();
}
flush();

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="'.$venda['titulo'].'.pdf"');
header('Content-Length: ' . filesize($arquivo));

readfile($arquivo);
exit;

?>