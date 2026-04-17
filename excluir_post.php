<?php
require_once 'includes/conexao.php';

$id = intval($_GET['id']);

$conn->query("DELETE FROM posts WHERE id=$id");

header("Location: admin_blog.php");
exit;