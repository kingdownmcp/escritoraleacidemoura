<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

$result = $conn->query("SELECT * FROM livros ORDER BY criado_em DESC");
?>

<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<title>Biblioteca</title>

<link rel="stylesheet" href="includes/admin_style.css">

<style>

.btn-new{
background:#22c55e;
color:white;
padding:10px 16px;
border-radius:6px;
text-decoration:none;
}

.btn-view{
background:#6366f1;
color:white;
padding:10px 16px;
border-radius:6px;
text-decoration:none;
}

.admin-table{
width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.admin-table th,
.admin-table td{
padding:12px;
border-bottom:1px solid #ddd;
text-align:center;
}

.admin-table th{
background:#1e293b;
color:white;
}

.btn{
padding:6px 10px;
border-radius:5px;
font-size:13px;
color:white;
text-decoration:none;
}

.edit{
background:#38bdf8;
}

.delete{
background:#ef4444;
}

/* =========================
ESTRELA DE DESTAQUE
========================= */

.estrela input{
display:none;
}

.star{
font-size:22px;
cursor:pointer;
color:#ccc;
transition:0.3s;
}

.star::before{
content:"⭐";
}

.estrela input:checked + .star{
color:gold;
text-shadow:
0 0 6px gold,
0 0 12px gold;
transform:scale(1.2);
}

.form-destaque{
display:flex;
justify-content:center;
}

</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main" id="main">

<?php include 'includes/header_admin.php'; ?>

<div class="content">

<h2>Biblioteca</h2>

<div style="display:flex; gap:10px; margin-bottom:20px;">

<a class="btn-new" href="novo_livro.php">
+ Novo Livro
</a>

<a class="btn-view" href="../vendas.php" target="_blank">
🌐 Ver página pública de livros
</a>

</div>

<table class="admin-table">

<tr>
<th>ID</th>
<th>Capa</th>
<th>Título</th>
<th>Preço</th>
<th>Destaque</th>
<th>Ações</th>
</tr>

<?php if($result->num_rows > 0): ?>

<?php while($row = $result->fetch_assoc()): ?>

<tr>

<td><?= $row['id'] ?></td>

<td>
<?php if(!empty($row['imagem'])): ?>
<img src="../assets/<?= $row['imagem'] ?>" style="width:60px;border-radius:4px;">
<?php endif; ?>
</td>

<td><?= htmlspecialchars($row['titulo']) ?></td>

<td>R$ <?= number_format($row['preco'],2,",",".") ?></td>

<!-- COLUNA DESTAQUE -->

<td>

<form method="post" action="destaque_livro.php" class="form-destaque">

<input type="hidden" name="id" value="<?= $row['id'] ?>">

<label class="estrela">

<input 
type="checkbox"
name="destaque"
onchange="this.form.submit()"
<?= ($row['destaque'] ?? 0) ? 'checked' : '' ?>
>

<span class="star"></span>

</label>

</form>

</td>

<td>

<a class="btn edit" href="editar_livro.php?id=<?= $row['id'] ?>">
Editar
</a>

<a class="btn delete" href="excluir_livro.php?id=<?= $row['id'] ?>"
onclick="return confirm('Excluir livro?')">
Excluir
</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="6">Nenhum livro cadastrado.</td>
</tr>

<?php endif; ?>

</table>

</div>

</div>

<script>

/* SIDEBAR TOGGLE (PADRÃO HEADER_ADMIN) */

function toggleMenu(){
let sidebar = document.querySelector(".sidebar");
let main = document.querySelector(".main");
sidebar.classList.toggle("collapsed");
main.classList.toggle("expand");
}

</script>

</body>

</html>