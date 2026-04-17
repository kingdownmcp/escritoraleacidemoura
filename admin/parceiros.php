<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

$result = $conn->query("SELECT * FROM parceiros ORDER BY destaque DESC, id DESC");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Parceiros</title>

<link rel="stylesheet" href="includes/admin_style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
margin:0;
font-family:Arial;
background:#f4f6f9;
}

/* SIDEBAR */

.sidebar{
position:fixed;
left:0;
top:0;
width:250px;
height:100vh;
background:#0f172a;
color:white;
padding:30px 20px;
}

.sidebar h2{
margin-bottom:40px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:10px;
border-radius:6px;
margin-bottom:5px;
}

.sidebar a:hover{
background:#1e293b;
}

/* MAIN */

.main{
margin-left:250px;
min-height:100vh;
}

/* HEADER */

.header{
background:white;
padding:20px 40px;
box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

.content{
padding:40px;
}

/* BOTÕES SUPERIORES */

.top-actions{
margin-bottom:20px;
}

.btn-new{
background:#22c55e;
color:white;
padding:10px 16px;
border-radius:6px;
text-decoration:none;
margin-right:10px;
font-size:14px;
}

.btn-view{
background:#0284c7;
color:white;
padding:10px 16px;
border-radius:6px;
text-decoration:none;
font-size:14px;
}

.btn-new:hover{
background:#16a34a;
}

.btn-view:hover{
background:#0369a1;
}

/* TABELA */

table{
width:100%;
border-collapse:collapse;
background:white;
margin-top:20px;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
border-radius:10px;
overflow:hidden;
}

th, td{
padding:14px;
border-bottom:1px solid #eee;
text-align:left;
}

th{
background:#1e293b;
color:white;
font-size:14px;
}

tr:hover{
background:#f8fafc;
}

/* BADGE DESTAQUE */

.badge{
background:#facc15;
padding:4px 8px;
border-radius:6px;
font-size:12px;
font-weight:bold;
}

/* BOTÕES AÇÃO */

.actions{
display:flex;
gap:6px;
}

.btn{
padding:6px 10px;
border-radius:5px;
font-size:13px;
text-decoration:none;
color:white;
display:inline-flex;
align-items:center;
gap:4px;
}

.edit{
background:#38bdf8;
}

.delete{
background:#ef4444;
}

.edit:hover{
background:#0ea5e9;
}

.delete:hover{
background:#dc2626;
}

/* LOGO */

.logo-img{
width:60px;
border-radius:4px;
box-shadow:0 4px 10px rgba(0,0,0,0.2);
}

</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">

<div class="header">
<h2>🤝 Parceiros e Colaboradores</h2>
</div>

<div class="content">

<div class="top-actions">

<a href="novo_parceiro.php" class="btn-new">
<i class="fa fa-plus"></i> Novo Parceiro
</a>

<a href="../index.php#parceiros" target="_blank" class="btn-view">
<i class="fa fa-globe"></i> Ver Parceiros no Site
</a>

</div>

<table>

<tr>
<th>ID</th>
<th>Logo</th>
<th>Nome</th>
<th>Destaque</th>
<th>Ações</th>
</tr>

<?php while($row=$result->fetch_assoc()): ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>

<?php if(!empty($row['imagem'])){ ?>

<img class="logo-img"
src="../uploads/<?php echo htmlspecialchars($row['imagem']); ?>">

<?php } ?>

</td>

<td>
<strong><?php echo htmlspecialchars($row['nome']); ?></strong>
</td>

<td>

<?php if($row['destaque']){ ?>

<span class="badge">
⭐ Destaque
</span>

<?php } else { ?>

<span style="color:#888;">
Não
</span>

<?php } ?>

</td>

<td>

<div class="actions">

<a class="btn edit"
href="editar_parceiro.php?id=<?php echo $row['id']; ?>">

<i class="fa fa-pen"></i>

</a>

<a class="btn delete"
href="excluir_parceiro.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Excluir parceiro?')">

<i class="fa fa-trash"></i>

</a>

</div>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

</body>
</html>