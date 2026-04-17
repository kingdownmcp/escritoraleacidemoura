<?php

require_once 'includes/conexao.php';

$id = (int)$_GET['id'];

$banner = $conn->query("
SELECT * FROM publicidade_blog
WHERE id=$id
")->fetch_assoc();

$conn->query("
UPDATE publicidade_blog
SET cliques = cliques + 1
WHERE id=$id
");

header("Location: ".$banner['link']);
exit;