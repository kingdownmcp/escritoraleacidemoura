<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

$pergunta_id = $_GET['pergunta_id'] ?? 0;

/* BUSCAR PERGUNTA */
$pergunta = $conn->query("
SELECT * FROM perguntas WHERE id=$pergunta_id
")->fetch_assoc();

/* 🔒 VALIDAÇÃO EXTRA */
if(!$pergunta){
die("Pergunta não encontrada.");
}

/* INSERIR OPÇÃO */
if($_SERVER['REQUEST_METHOD'] === 'POST'){

$texto = trim($_POST['texto'] ?? '');

if(!empty($texto)){

$stmt = $conn->prepare("
INSERT INTO opcoes (pergunta_id, texto)
VALUES (?, ?)
");

$stmt->bind_param("is", $pergunta_id, $texto);
$stmt->execute();

}

header("Location: opcoes.php?pergunta_id=".$pergunta_id);
exit;
}

/* LISTAR OPÇÕES */
$opcoes = $conn->query("
SELECT * FROM opcoes WHERE pergunta_id=$pergunta_id ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<title>Opções</title>

<link rel="stylesheet" href="includes/admin_style.css">

<style>

.form-box{
background:white;
padding:20px;
border-radius:10px;
margin-bottom:20px;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.opcao-item{
background:#f9f6f2;
padding:15px;
border-radius:10px;
margin-bottom:10px;
font-weight:bold;
position:relative;
}

.opcao-item a{
position:absolute;
right:15px;
top:15px;
color:red;
text-decoration:none;
}

.alerta{
background:#fff3cd;
padding:15px;
border-radius:10px;
margin-bottom:20px;
color:#856404;
}

</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main" id="main">

<div class="header">

<div class="toggle-menu" onclick="toggleSidebar()">☰</div>

<h2>Opções da Pergunta</h2>

</div>

<div class="content">

<h3><?php echo htmlspecialchars($pergunta['pergunta']); ?></h3>

<?php if($pergunta['tipo'] == 'texto' || $pergunta['tipo'] == 'escala'): ?>

<div class="alerta">
⚠️ Esta pergunta não precisa de opções (tipo: <?php echo $pergunta['tipo']; ?>)
</div>

<?php endif; ?>

<!-- FORM -->

<?php if($pergunta['tipo'] == 'radio' || $pergunta['tipo'] == 'checkbox'): ?>

<div class="form-box">

<h3>➕ Nova Opção</h3>

<form method="POST">

<input name="texto" placeholder="Digite a opção" required>

<button class="btn">Adicionar opção</button>

</form>

</div>

<?php endif; ?>

<!-- LISTA -->

<h3>Opções cadastradas</h3>

<?php if($opcoes->num_rows > 0): ?>

<?php while($o = $opcoes->fetch_assoc()): ?>

<div class="opcao-item">

<?= htmlspecialchars($o['texto']) ?>

<a href="excluir_opcao.php?id=<?= $o['id'] ?>" 
onclick="return confirm('Excluir esta opção?')">

❌

</a>

</div>

<?php endwhile; ?>

<?php else: ?>

<p>Nenhuma opção cadastrada ainda.</p>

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