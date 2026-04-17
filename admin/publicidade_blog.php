<?php
session_start();
require_once '../includes/conexao.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

/* SALVAR BANNER */

if(isset($_POST['salvar'])){

$link = $_POST['link'];

if(!empty($_FILES['imagem']['name'])){

$nome = time().'_'.$_FILES['imagem']['name'];

move_uploaded_file(
$_FILES['imagem']['tmp_name'],
'../uploads/'.$nome
);

$stmt = $conn->prepare("
INSERT INTO publicidade_blog (imagem,link)
VALUES (?,?)
");

$stmt->bind_param("ss",$nome,$link);
$stmt->execute();

}

}

/* EXCLUIR */

if(isset($_GET['excluir'])){

$id = (int)$_GET['excluir'];

$conn->query("DELETE FROM publicidade_blog WHERE id=$id");

}

/* ATIVAR/DESATIVAR */

if(isset($_GET['toggle'])){

$id = (int)$_GET['toggle'];

$conn->query("
UPDATE publicidade_blog
SET ativo = IF(ativo=1,0,1)
WHERE id=$id
");

}

/* LISTAR */

$banners = $conn->query("
SELECT * FROM publicidade_blog
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<title>Publicidade do Blog</title>

<link rel="stylesheet" href="includes/admin_style.css">

<style>

.card{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
margin-bottom:30px;
max-width:700px;
}

.table{
width:100%;
background:white;
border-collapse:collapse;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.table th{
background:#0f172a;
color:white;
padding:12px;
}

.table td{
padding:10px;
border-bottom:1px solid #eee;
}

.banner-preview{
width:200px;
border-radius:8px;
}

.btn{
padding:6px 10px;
border-radius:6px;
color:white;
text-decoration:none;
font-size:13px;
}

.btn-red{background:#ef4444;}
.btn-green{background:#16a34a;}

</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">

<?php include 'includes/header_admin.php'; ?>

<div class="content">

<h1>Publicidade do Blog</h1>

<div class="card">

<h2>Novo Banner</h2>

<form method="POST" enctype="multipart/form-data">

<label>Imagem</label>
<input type="file" name="imagem" required>

<br><br>

<label>Link</label>
<input type="text" name="link" placeholder="https://...">

<br><br>

<button class="btn btn-green" name="salvar">
Salvar Banner
</button>

</form>

</div>

<h2>Banners cadastrados</h2>

<table class="table">

<tr>
<th>ID</th>
<th>Banner</th>
<th>Cliques</th>
<th>Status</th>
<th>Ações</th>
</tr>

<?php while($b = $banners->fetch_assoc()): ?>

<tr>

<td><?php echo $b['id']; ?></td>

<td>
<img class="banner-preview"
src="../uploads/<?php echo $b['imagem']; ?>">
</td>

<td><?php echo $b['cliques']; ?></td>

<td>
<?php echo $b['ativo'] ? 'Ativo' : 'Inativo'; ?>
</td>

<td>

<a class="btn btn-green"
href="?toggle=<?php echo $b['id']; ?>">
Ativar/Desativar
</a>

<a class="btn btn-red"
href="?excluir=<?php echo $b['id']; ?>">
Excluir
</a>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

</body>
</html>