<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

$titulo = trim($_POST['titulo'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$tipo = $_POST['tipo'] ?? 'simples';

if(!empty($titulo)){

$stmt = $conn->prepare("
INSERT INTO enquetes (titulo, descricao, tipo, status)
VALUES (?, ?, ?, 'ativa')
");

$stmt->bind_param("sss", $titulo, $descricao, $tipo);
$stmt->execute();

header("Location: enquetes.php");
exit;

}

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<title>Nova Enquete</title>

<link rel="stylesheet" href="includes/admin_style.css">

<style>

.form{
max-width:600px;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

input, textarea, select{
width:100%;
padding:10px;
margin-bottom:15px;
border-radius:6px;
border:1px solid #ccc;
}

button{
padding:12px;
background:#22c55e;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}

button:hover{
background:#16a34a;
}

</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main" id="main">

<div class="header">

<div class="toggle-menu" onclick="toggleSidebar()">☰</div>

<h2>Nova Enquete</h2>

</div>

<div class="content">

<div class="form">

<h2>Nova Enquete</h2>

<form method="POST">

<label>Título</label>
<input name="titulo" required>

<label>Descrição</label>
<textarea name="descricao"></textarea>

<label>Tipo</label>
<select name="tipo">
<option value="simples">Simples</option>
<option value="multipla">Múltipla</option>
<option value="aberta">Aberta</option>
<option value="mista">Mista (completa)</option>
</select>

<button>Criar Enquete</button>

</form>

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