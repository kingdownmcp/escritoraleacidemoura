<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

$id = $_GET['id'] ?? 0;

/* BUSCAR LIVRO */

$stmt = $conn->prepare("SELECT * FROM livros WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();
$livro = $result->fetch_assoc();

if(!$livro){
echo "Livro não encontrado.";
exit;
}


/* ATUALIZAR LIVRO */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$titulo = $_POST['titulo'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];
$categoria = $_POST['categoria'];
$tipo = $_POST['tipo'];
$autor = $_POST['autor'];
$ano = $_POST['ano'];
$edicao = $_POST['edicao'];
$isbn = $_POST['isbn'];
$paginas = $_POST['paginas'];

$imagem = $livro['imagem'];

/* upload da nova capa */

if(!empty($_FILES['imagem']['name'])){

$ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);

$nomeImagem = uniqid().".".$ext;

move_uploaded_file($_FILES['imagem']['tmp_name'], "../assets/".$nomeImagem);

$imagem = $nomeImagem;

}

$stmt = $conn->prepare("

UPDATE livros SET

titulo=?,
descricao=?,
preco=?,
imagem=?,
categoria=?,
tipo=?,
autor=?,
ano=?,
edicao=?,
isbn=?,
paginas=?

WHERE id=?

");

$stmt->bind_param(

"ssdssssisssi",

$titulo,
$descricao,
$preco,
$imagem,
$categoria,
$tipo,
$autor,
$ano,
$edicao,
$isbn,
$paginas,
$id

);

$stmt->execute();

header("Location: livros.php");
exit;

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Editar Livro</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:40px;
margin:0;
}

/* título */

.titulo-admin{
font-size:36px;
margin-bottom:30px;
}

/* card */

.form-container{

max-width:720px;
margin:auto;

background:white;

padding:40px;

border-radius:12px;

box-shadow:0 15px 40px rgba(0,0,0,0.1);

}

/* grupos */

.form-group{

display:flex;
flex-direction:column;

margin-bottom:25px;

}

.form-group label{

font-weight:bold;
margin-bottom:6px;

}

/* inputs */

input, textarea, select{

padding:12px;

border-radius:8px;

border:1px solid #ddd;

font-size:15px;

transition:0.3s;

}

input:focus, textarea:focus, select:focus{

border-color:#22c55e;
outline:none;
box-shadow:0 0 0 3px rgba(34,197,94,0.15);

}

/* linha dupla */

.form-row{

display:grid;

grid-template-columns:1fr 1fr;

gap:20px;

}

/* botão */

.btn-salvar{

background:#22c55e;

color:white;

border:none;

padding:14px;

border-radius:8px;

font-size:16px;

cursor:pointer;

transition:0.3s;

}

.btn-salvar:hover{

background:#16a34a;

transform:translateY(-2px);

box-shadow:0 6px 18px rgba(0,0,0,0.2);

}

/* preview */

.preview{

margin-top:10px;

}

.preview img{

max-width:120px;

border-radius:6px;

box-shadow:0 3px 10px rgba(0,0,0,0.2);

}

</style>

</head>

<body>

<h1 class="titulo-admin">Editar Livro</h1>

<div class="form-container">

<form method="POST" enctype="multipart/form-data">

<div class="form-group">

<label>Título</label>

<input name="titulo" value="<?= $livro['titulo'] ?>" required>

</div>


<div class="form-group">

<label>Descrição</label>

<textarea name="descricao" rows="5"><?= $livro['descricao'] ?></textarea>

</div>


<div class="form-row">

<div class="form-group">

<label>Preço</label>

<input name="preco" value="<?= $livro['preco'] ?>">

</div>

<div class="form-group">

<label>Categoria</label>

<input name="categoria" value="<?= $livro['categoria'] ?>">

</div>

</div>


<div class="form-group">

<label>Tipo do Livro</label>

<select name="tipo">

<option value="fisico" <?= $livro['tipo']=="fisico"?'selected':'' ?>>Livro físico</option>

<option value="ebook" <?= $livro['tipo']=="ebook"?'selected':'' ?>>Ebook</option>

<option value="ambos" <?= $livro['tipo']=="ambos"?'selected':'' ?>>Físico + Ebook</option>

</select>

</div>


<div class="form-row">

<div class="form-group">

<label>Autor</label>

<input name="autor" value="<?= $livro['autor'] ?>">

</div>

<div class="form-group">

<label>Ano</label>

<input name="ano" value="<?= $livro['ano'] ?>">

</div>

</div>


<div class="form-row">

<div class="form-group">

<label>Edição</label>

<input name="edicao" value="<?= $livro['edicao'] ?>">

</div>

<div class="form-group">

<label>ISBN</label>

<input name="isbn" value="<?= $livro['isbn'] ?>">

</div>

</div>


<div class="form-group">

<label>Páginas</label>

<input name="paginas" value="<?= $livro['paginas'] ?>">

</div>


<div class="form-group">

<label>Capa atual</label>

<div class="preview">

<img src="../assets/<?= $livro['imagem'] ?>">

</div>

</div>


<div class="form-group">

<label>Trocar capa</label>

<input type="file" name="imagem">

</div>


<button class="btn-salvar">Atualizar Livro</button>

</form>

</div>

</body>

</html>