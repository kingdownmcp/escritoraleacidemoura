<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

$enquete_id = $_GET['enquete_id'] ?? 0;

/* BUSCAR ENQUETE */
$enquete = $conn->query("SELECT * FROM enquetes WHERE id=$enquete_id")->fetch_assoc();

/* 🔒 VALIDAÇÃO */
if(!$enquete){
die("Enquete não encontrada.");
}

/* INSERIR PERGUNTA */
if($_SERVER['REQUEST_METHOD'] === 'POST'){

$pergunta = trim($_POST['pergunta'] ?? '');
$tipo = $_POST['tipo'] ?? 'radio';

if(!empty($pergunta)){

$stmt = $conn->prepare("
INSERT INTO perguntas (enquete_id, pergunta, tipo)
VALUES (?, ?, ?)
");

$stmt->bind_param("iss", $enquete_id, $pergunta, $tipo);
$stmt->execute();

}

header("Location: perguntas.php?enquete_id=".$enquete_id);
exit;

}

/* LISTAR PERGUNTAS */
$perguntas = $conn->query("
SELECT * FROM perguntas WHERE enquete_id=$enquete_id ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<title>Perguntas</title>

<link rel="stylesheet" href="includes/admin_style.css">

<style>

.form-box{
background:white;
padding:20px;
border-radius:10px;
margin-bottom:20px;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.pergunta-item{
background:#f9f6f2;
padding:15px;
border-radius:10px;
margin-bottom:10px;
display:flex;
justify-content:space-between;
align-items:center;
gap:10px;
flex-wrap:wrap;
}

.pergunta-acoes{
display:flex;
gap:8px;
}

.btn-opcoes{
background:#3b82f6;
color:white;
padding:6px 12px;
border-radius:6px;
text-decoration:none;
font-size:13px;
}

.btn-excluir{
background:#ef4444;
color:white;
padding:6px 12px;
border-radius:6px;
text-decoration:none;
font-size:13px;
}

</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main" id="main">

<div class="header">

<div class="toggle-menu" onclick="toggleSidebar()">☰</div>

<h2>Perguntas da Enquete</h2>

</div>

<div class="content">

<h3><?php echo htmlspecialchars($enquete['titulo']); ?></h3>
<p><?php echo htmlspecialchars($enquete['descricao']); ?></p>

<!-- FORM -->

<div class="form-box">

<form method="POST">

<input name="pergunta" placeholder="Digite a pergunta" required>

<select name="tipo">
<option value="radio">Escolha única</option>
<option value="checkbox">Múltipla escolha</option>
<option value="texto">Resposta aberta</option>
<option value="escala">Escala (1 a 5)</option>
</select>

<button class="btn">Adicionar pergunta</button>

</form>

</div>

<!-- LISTA -->

<h3>Perguntas cadastradas</h3>

<?php if($perguntas->num_rows > 0): ?>

<?php while($p = $perguntas->fetch_assoc()): ?>

<div class="pergunta-item">

<div>
<strong><?= htmlspecialchars($p['pergunta']) ?></strong><br>
<small>Tipo: <?= htmlspecialchars($p['tipo']) ?></small>
</div>

<div class="pergunta-acoes">

<a href="opcoes.php?pergunta_id=<?= $p['id'] ?>" class="btn-opcoes">
Opções
</a>

<a href="excluir_pergunta.php?id=<?= $p['id'] ?>" 
class="btn-excluir"
onclick="return confirm('Deseja excluir esta pergunta?')">

Excluir

</a>

</div>

</div>

<?php endwhile; ?>

<?php else: ?>

<p>Nenhuma pergunta cadastrada ainda.</p>

<?php endif; ?>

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