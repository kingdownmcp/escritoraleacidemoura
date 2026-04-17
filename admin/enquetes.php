<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

$result = $conn->query("SELECT * FROM enquetes ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<title>Enquetes</title>

<link rel="stylesheet" href="includes/admin_style.css">

<style>

.container{
padding:40px;
}

table{
width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

th, td{
padding:12px;
border-bottom:1px solid #ddd;
text-align:center;
}

th{
background:#1e293b;
color:white;
}

.btn{
padding:6px 12px;
border-radius:6px;
color:white;
text-decoration:none;
font-size:13px;
}

.novo{
background:#22c55e;
}

.toggle{
background:#f59e0b;
}

.btn-gerenciar{
background:#3b82f6;
margin-left:5px;
}

.btn-resultados{
background:#10b981;
margin-left:5px;
}

</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main" id="main">

<div class="header">

<div class="toggle-menu" onclick="toggleSidebar()">☰</div>

<h2>Enquetes</h2>

</div>

<div class="content">

<div class="container">

<h1>Enquetes</h1>

<a href="nova_enquete.php" class="btn novo">+ Nova Enquete</a>

<br><br>

<table>

<tr>
<th>ID</th>
<th>Título</th>
<th>Status</th>
<th>Ações</th>
</tr>

<?php if($result->num_rows > 0): ?>

<?php while($e = $result->fetch_assoc()): ?>

<tr>

<td><?= $e['id'] ?></td>
<td><?= htmlspecialchars($e['titulo']) ?></td>
<td><?= htmlspecialchars($e['status']) ?></td>

<td>

<a class="btn toggle" href="toggle_enquete.php?id=<?= $e['id'] ?>">
Ativar/Desativar
</a>

<a class="btn btn-gerenciar" 
href="perguntas.php?enquete_id=<?= $e['id'] ?>">
Gerenciar
</a>

<a class="btn btn-resultados" 
href="resultado_enquete.php?id=<?= $e['id'] ?>">
Resultados
</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="4">Nenhuma enquete cadastrada.</td>
</tr>

<?php endif; ?>

</table>

</div>

</div>

</div>

<script>
function toggleSidebar(){
const sidebar = document.getElementById("sidebar");
const main = document.getElementById("main");
sidebar.classList.toggle("collapsed");
main.classList.toggle("collapsed");
}
</script>

</body>

</html>