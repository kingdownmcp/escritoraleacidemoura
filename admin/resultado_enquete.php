<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

$enquete_id = $_GET['id'] ?? 0;

/* BUSCAR ENQUETE */
$enquete = $conn->query("
SELECT * FROM enquetes WHERE id=$enquete_id
")->fetch_assoc();

/* BUSCAR PERGUNTAS */
$perguntas = $conn->query("
SELECT * FROM perguntas WHERE enquete_id=$enquete_id
");
?>

<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<title>Resultado da Enquete</title>

<link rel="stylesheet" href="includes/admin_style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.box{
background:white;
padding:20px;
border-radius:10px;
margin-bottom:20px;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
}
</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main" id="main">

<div class="header">
<div class="toggle-menu" onclick="toggleSidebar()">☰</div>
<h2>Resultados da Enquete</h2>
</div>

<div class="content">

<h2><?php echo htmlspecialchars($enquete['titulo']); ?></h2>
<p><?php echo htmlspecialchars($enquete['descricao']); ?></p>

<?php while($p = $perguntas->fetch_assoc()): ?>

<div class="box">

<h3><?php echo htmlspecialchars($p['pergunta']); ?></h3>

<?php

/* TOTAL RESPOSTAS */
$total = $conn->query("
SELECT COUNT(*) as total 
FROM respostas 
WHERE pergunta_id=".$p['id']
)->fetch_assoc()['total'];

/* OPÇÕES */
$opcoes = $conn->query("
SELECT * FROM opcoes WHERE pergunta_id=".$p['id']
);

$labels = [];
$dados = [];
?>

<?php if($p['tipo'] == 'radio' || $p['tipo'] == 'checkbox'): ?>

<?php while($o = $opcoes->fetch_assoc()): 

$count = $conn->query("
SELECT COUNT(*) as total 
FROM respostas 
WHERE pergunta_id=".$p['id']." 
AND resposta LIKE '%".$o['texto']."%'
")->fetch_assoc()['total'];

$percent = $total > 0 ? round(($count/$total)*100) : 0;

$labels[] = $o['texto'];
$dados[] = $count;
?>

<p>
<?= $o['texto'] ?> — 
<strong><?= $count ?> votos (<?= $percent ?>%)</strong>
</p>

<?php endwhile; ?>

<canvas id="chart<?= $p['id'] ?>"></canvas>

<script>
new Chart(document.getElementById('chart<?= $p['id'] ?>'), {
type: 'bar',
data: {
labels: <?= json_encode($labels) ?>,
datasets: [{
label: 'Respostas',
data: <?= json_encode($dados) ?>,
borderWidth: 1
}]
},
options: {
responsive: true,
plugins: { legend: { display: false } }
}
});
</script>

<?php else: ?>

<?php
$respostas = $conn->query("
SELECT resposta FROM respostas 
WHERE pergunta_id=".$p['id']." 
ORDER BY id DESC LIMIT 10
");

while($r = $respostas->fetch_assoc()){
echo "<p>🗨️ ".$r['resposta']."</p>";
}
?>

<?php endif; ?>

</div>

<?php endwhile; ?>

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