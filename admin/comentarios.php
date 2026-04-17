<?php
session_start();
require_once '../includes/conexao.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

$filtro = $_GET['status'] ?? 'todos';
$busca = $_GET['buscar'] ?? '';

$sql = "
SELECT comentarios.*, posts.titulo
FROM comentarios
LEFT JOIN posts ON posts.id = comentarios.post_id
WHERE 1
";

if($filtro == "pendentes"){
$sql .= " AND comentarios.status = 0 ";
}

if($filtro == "aprovados"){
$sql .= " AND comentarios.status = 1 ";
}

if($busca){
$sql .= " AND comentarios.comentario LIKE '%$busca%' ";
}

$sql .= " ORDER BY data_comentario DESC";

$comentarios = $conn->query($sql);

/* contadores */

$pendentes = $conn->query("
SELECT COUNT(*) as total FROM comentarios WHERE status=0
")->fetch_assoc()['total'];

$aprovados = $conn->query("
SELECT COUNT(*) as total FROM comentarios WHERE status=1
")->fetch_assoc()['total'];

$total = $conn->query("
SELECT COUNT(*) as total FROM comentarios
")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Comentários</title>

<link rel="stylesheet" href="includes/admin_style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* TÍTULO */

.page-title{
margin-bottom:10px;
}

/* FILTROS */

.filtros{
margin-top:10px;
margin-bottom:20px;
}

.filtros a{
text-decoration:none;
margin-right:10px;
padding:6px 10px;
border-radius:6px;
background:#e2e8f0;
font-size:13px;
}

.filtros a.active{
background:#0284c7;
color:white;
}

/* BUSCA */

.search-box{
margin-bottom:20px;
}

.search-box input{
padding:10px;
width:260px;
border-radius:6px;
border:1px solid #ddd;
}

/* TABELA */

.table-comments{
width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 8px 25px rgba(0,0,0,0.08);
border-radius:10px;
overflow:hidden;
}

.table-comments th{
background:#0f172a;
color:white;
padding:12px;
font-size:14px;
}

.table-comments td{
padding:12px;
border-bottom:1px solid #eee;
vertical-align:top;
}

.table-comments tr:hover{
background:#f8fafc;
}

/* STATUS */

.badge{
padding:4px 8px;
border-radius:6px;
font-size:12px;
font-weight:bold;
}

.badge-pendente{
background:#facc15;
}

.badge-aprovado{
background:#22c55e;
color:white;
}

/* SPAM */

.badge-spam{
background:#ef4444;
color:white;
margin-left:6px;
}

/* AÇÕES */

.actions{
display:flex;
gap:6px;
}

.btn{
padding:6px 10px;
border-radius:6px;
font-size:13px;
text-decoration:none;
color:white;
display:inline-flex;
align-items:center;
gap:4px;
}

.approve{
background:#22c55e;
}

.delete{
background:#ef4444;
}

.approve:hover{
background:#16a34a;
}

.delete:hover{
background:#dc2626;
}

/* MODERAÇÃO */

.bulk-actions{
margin-bottom:15px;
display:flex;
gap:10px;
}

.bulk-actions button{
border:none;
cursor:pointer;
}

/* ALERTA SPAM */

.spam-warning{
background:#fff3f3;
border-left:4px solid #ef4444;
padding:6px 8px;
font-size:12px;
margin-top:6px;
border-radius:4px;
}

</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">

<?php include 'includes/header_admin.php'; ?>

<div class="content">

<h1 class="page-title">💬 Comentários</h1>

<p>

Total: <b><?php echo $total; ?></b> |

Pendentes: <b><?php echo $pendentes; ?></b> |

Aprovados: <b><?php echo $aprovados; ?></b>

</p>

<div class="filtros">

<a href="?status=todos" class="<?php if($filtro=='todos') echo 'active'; ?>">
Todos
</a>

<a href="?status=pendentes" class="<?php if($filtro=='pendentes') echo 'active'; ?>">
Pendentes
</a>

<a href="?status=aprovados" class="<?php if($filtro=='aprovados') echo 'active'; ?>">
Aprovados
</a>

</div>

<div class="search-box">

<form method="GET">

<input type="text"
name="buscar"
placeholder="Buscar comentário"
value="<?php echo htmlspecialchars($busca); ?>">

<button class="btn approve">
<i class="fa fa-search"></i> Buscar
</button>

</form>

</div>

<form method="POST" action="moderar_comentarios.php">

<div class="bulk-actions">

<button class="btn approve" name="acao" value="aprovar">
<i class="fa fa-check"></i> Aprovar selecionados
</button>

<button class="btn delete" name="acao" value="excluir">
<i class="fa fa-trash"></i> Excluir selecionados
</button>

</div>

<table class="table-comments">

<tr>

<th></th>
<th>ID</th>
<th>Autor</th>
<th>Comentário</th>
<th>Post</th>
<th>Data</th>
<th>Status</th>
<th>Ação</th>

</tr>

<?php while($c = $comentarios->fetch_assoc()): ?>

<?php

/* DETECÇÃO SIMPLES DE SPAM */

$comentarioTexto = strtolower($c['comentario']);

$temLink = preg_match('/http|www|\.com|\.ru|\.xyz/', $comentarioTexto);

$palavrasSpam = ['viagra','casino','bitcoin','forex','loan','porn'];

$palavraSuspeita = false;

foreach($palavrasSpam as $p){
if(strpos($comentarioTexto,$p)!==false){
$palavraSuspeita=true;
}
}

/* spam repetido */

$spamRepetido = $conn->query("
SELECT COUNT(*) as total
FROM comentarios
WHERE comentario = '". $conn->real_escape_string($c['comentario']) ."'
")->fetch_assoc()['total'] > 2;

?>

<tr>

<td>
<input type="checkbox" name="comentarios[]" value="<?php echo $c['id']; ?>">
</td>

<td><?php echo $c['id']; ?></td>

<td>
<strong><?php echo htmlspecialchars($c['nome']); ?></strong>
</td>

<td>

<?php echo htmlspecialchars($c['comentario']); ?>

<?php if($temLink || $palavraSuspeita || $spamRepetido): ?>

<div class="spam-warning">

⚠ Possível spam

<?php if($temLink) echo " • link suspeito"; ?>
<?php if($palavraSuspeita) echo " • palavra proibida"; ?>
<?php if($spamRepetido) echo " • comentário repetido"; ?>

</div>

<?php endif; ?>

</td>

<td>
<?php echo htmlspecialchars($c['titulo']); ?>
</td>

<td>
<?php echo date("d/m/Y H:i", strtotime($c['data_comentario'])); ?>
</td>

<td>

<?php if($c['status']): ?>

<span class="badge badge-aprovado">
<i class="fa fa-check"></i> Aprovado
</span>

<?php else: ?>

<span class="badge badge-pendente">
<i class="fa fa-clock"></i> Pendente
</span>

<?php endif; ?>

</td>

<td>

<div class="actions">

<?php if(!$c['status']): ?>

<a class="btn approve"
href="aprovar_comentario.php?id=<?php echo $c['id']; ?>">

<i class="fa fa-check"></i>

</a>

<?php endif; ?>

<a class="btn delete"
href="excluir_comentario.php?id=<?php echo $c['id']; ?>"
onclick="return confirm('Excluir comentário?')">

<i class="fa fa-trash"></i>

</a>

</div>

</td>

</tr>

<?php endwhile; ?>

</table>

</form>

</div>

</div>

</body>
</html>