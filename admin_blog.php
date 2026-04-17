<?php
require_once 'includes/conexao.php';

$result = $conn->query("SELECT * FROM posts ORDER BY data_publicacao DESC");
?>

<?php include 'includes/header.php'; ?>

<style>

.admin-container{
max-width:900px;
margin:80px auto;
padding:20px;
}

.admin-card{
background:white;
padding:40px;
border-radius:12px;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.admin-card h1{
font-family:'Playfair Display', serif;
margin-bottom:30px;
}

table{
width:100%;
border-collapse:collapse;
}

table th, table td{
padding:12px;
border-bottom:1px solid #eee;
text-align:left;
}

.btn{
padding:8px 14px;
border-radius:20px;
text-decoration:none;
color:white;
font-size:14px;
}

.btn-editar{
background:#3b82f6;
}

.btn-excluir{
background:#ef4444;
}

.btn-novo{
background:#8b4a3a;
padding:12px 20px;
display:inline-block;
margin-bottom:20px;
}

</style>

<div class="admin-container">

<div class="admin-card">

<h1>Gerenciar Blog</h1>

<a class="btn btn-novo" href="post.php">
+ Novo Post
</a>

<table>

<tr>
<th>Título</th>
<th>Data</th>
<th>Ações</th>
</tr>

<?php while($post = $result->fetch_assoc()): ?>

<tr>

<td><?php echo htmlspecialchars($post['titulo']); ?></td>

<td>
<?php echo date('d/m/Y', strtotime($post['data_publicacao'])); ?>
</td>

<td>

<a class="btn btn-editar"
href="editar_post.php?id=<?php echo $post['id']; ?>">
Editar
</a>

<a class="btn btn-excluir"
href="excluir_post.php?id=<?php echo $post['id']; ?>">
Excluir
</a>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

<?php include 'includes/footer.php'; ?>