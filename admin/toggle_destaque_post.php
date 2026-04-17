<?php
session_start();
require_once '../includes/conexao.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

$id = intval($_GET['id']);

/* verificar quantos posts já estão em destaque */

$total = $conn->query("
SELECT COUNT(*) as total
FROM posts
WHERE destaque = 1
")->fetch_assoc()['total'];

/* verificar estado atual */

$post = $conn->query("
SELECT destaque
FROM posts
WHERE id = $id
")->fetch_assoc();

if($post['destaque'] == 1){

/* remover destaque */

$conn->query("
UPDATE posts
SET destaque = 0
WHERE id = $id
");

}else{

/* limitar a 2 destaques */

if($total >= 2){

die("Só é permitido 2 posts em destaque.");

}

$conn->query("
UPDATE posts
SET destaque = 1
WHERE id = $id
");

}

header("Location: posts.php");
exit;