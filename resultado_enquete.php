<?php
include 'includes/header.php';
include 'includes/db.php';

$id = $_GET['id'] ?? 0;

/* BUSCAR ENQUETE */

$enquete = $conn->query("
SELECT * FROM enquetes WHERE id=$id
")->fetch_assoc();

if(!$enquete){
die("Enquete não encontrada");
}

/* BUSCAR PERGUNTAS */

$perguntas = $conn->query("
SELECT * FROM perguntas WHERE enquete_id=$id
");

?>

<style>

.resultado-container{
max-width:800px;
margin:50px auto;
background:white;
padding:40px;
border-radius:16px;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.pergunta{
margin-bottom:25px;
}

.barra{
height:20px;
background:#e5d3bd;
border-radius:10px;
overflow:hidden;
margin-bottom:8px;
}

.barra-fill{
height:100%;
background:#8b4a3a;
}

.opcao{
margin-bottom:10px;
}

</style>

<div class="resultado-container">

<h1><?php echo htmlspecialchars($enquete['titulo']); ?></h1>

<?php while($p = $perguntas->fetch_assoc()): ?>

<div class="pergunta">

<p><strong><?php echo htmlspecialchars($p['pergunta']); ?></strong></p>

<?php

/* TOTAL RESPOSTAS */
$total = $conn->query("
SELECT COUNT(*) as t FROM respostas 
WHERE pergunta_id=".$p['id']
)->fetch_assoc()['t'];

/* OPÇÕES */
$opcoes = $conn->query("
SELECT * FROM opcoes WHERE pergunta_id=".$p['id']
);

while($o = $opcoes->fetch_assoc()){

$qtd = $conn->query("
SELECT COUNT(*) as t FROM respostas
WHERE pergunta_id=".$p['id']."
AND resposta LIKE '%".$o['texto']."%'
")->fetch_assoc()['t'];

$percent = ($total > 0) ? ($qtd / $total) * 100 : 0;

echo "<div class='opcao'>";
echo $o['texto']." (".round($percent)."%)";

echo "<div class='barra'>
<div class='barra-fill' style='width:".$percent."%'></div>
</div>";

echo "</div>";
}

?>

</div>

<?php endwhile; ?>

</div>

<?php include 'includes/footer.php'; ?>