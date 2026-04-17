<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$titulo = $_POST['titulo'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];
$categoria = $_POST['categoria'];
$tipo = $_POST['tipo'];
$status = $_POST['status'];
$autor = $_POST['autor'];
$ano = $_POST['ano'];
$edicao = $_POST['edicao'];
$isbn = $_POST['isbn'];
$paginas = $_POST['paginas'];

$imagemNome = null;
$ebookNome = null; // 🔥 NOVO

/* upload da capa */

if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {

$ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));

$permitidas = ['jpg','jpeg','png','webp'];

if(in_array($ext,$permitidas)){

$imagemNome = uniqid() . "." . $ext;

move_uploaded_file(
$_FILES['imagem']['tmp_name'],
"../assets/" . $imagemNome
);

}

}

/* =========================
UPLOAD DO EBOOK (PDF) 🔥 NOVO
========================= */

if (($tipo == 'ebook' || $tipo == 'ambos') && isset($_FILES['ebook']) && $_FILES['ebook']['error'] === 0) {

$ext = strtolower(pathinfo($_FILES['ebook']['name'], PATHINFO_EXTENSION));

if($ext === 'pdf'){

$ebookNome = uniqid() . ".pdf";

move_uploaded_file(
$_FILES['ebook']['tmp_name'],
"../ebooks/" . $ebookNome
);

}

}

/* salvar livro */

$stmt = $conn->prepare("
INSERT INTO livros 
(titulo, descricao, preco, imagem, categoria, tipo, status, autor, ano, edicao, isbn, paginas, arquivo_ebook)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
"ssdssssssisis",
$titulo,
$descricao,
$preco,
$imagemNome,
$categoria,
$tipo,
$status,
$autor,
$ano,
$edicao,
$isbn,
$paginas,
$ebookNome
);

$stmt->execute();

header("Location: livros.php");
exit;

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Novo Livro</title>

<link rel="stylesheet" href="includes/admin_style.css">

<style>

body{
margin:0;
font-family:Arial;
background:#f4f6f9;
}

/* SIDEBAR DESATIVADO (usa admin_style.css)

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

*/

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

/* MAIN DESATIVADO

.main{
margin-left:250px;
min-height:100vh;
}

*/

/* HEADER */

.header{
background:white;
padding:20px 40px;
box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

.content{
padding:40px;
}

/* FORM */

.form-container{
max-width:720px;
background:white;
padding:40px;
border-radius:12px;
box-shadow:0 15px 40px rgba(0,0,0,0.1);
}

.form-group{
display:flex;
flex-direction:column;
margin-bottom:25px;
}

.form-group label{
font-weight:bold;
margin-bottom:6px;
}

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

.form-row{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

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

.preview img{
max-width:120px;
border-radius:6px;
box-shadow:0 3px 10px rgba(0,0,0,0.2);
margin-top:10px;
}

/* BOTÕES */

.botoes{
margin-top:20px;
}

.btn-view{

display:inline-block;

padding:10px 18px;

background:#0284c7;

color:white;

border-radius:6px;

text-decoration:none;

margin-left:10px;

}

.btn-view:hover{
background:#0369a1;
}

</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main" id="main">

<?php include 'includes/header_admin.php'; ?>

<div class="header">
<h2>Novo Livro</h2>
</div>

<div class="content">

<div class="form-container">

<h1>📚 Adicionar Novo Livro</h1>

<form method="POST" enctype="multipart/form-data">

<div class="form-group">
<label>Título</label>
<input name="titulo" required>
</div>

<div class="form-group">
<label>Descrição</label>
<textarea name="descricao" rows="5"></textarea>
</div>

<div class="form-row">

<div class="form-group">
<label>Preço</label>
<input name="preco" required>
</div>

<div class="form-group">
<label>Categoria do Livro</label>

<select name="categoria" required>

<option value="">Selecione</option>

<option value="autoral">Autoral (Solo)</option>

<option value="organizacao">Organizações (Produção da Obra)</option>

<option value="antologia">Participações em Antologias</option>

</select>

</div>

</div>


<div class="form-row">

<div class="form-group">
<label>Autor</label>
<input name="autor">
</div>

<div class="form-group">
<label>Ano</label>
<input name="ano">
</div>

</div>


<div class="form-row">

<div class="form-group">
<label>Edição</label>
<input name="edicao">
</div>

<div class="form-group">
<label>Páginas</label>
<input name="paginas">
</div>

</div>


<div class="form-group">
<label>ISBN</label>
<input name="isbn">
</div>


<div class="form-group">

<label>Tipo do Livro</label>

<select name="tipo" id="tipoLivro">
<option value="fisico">Livro físico</option>
<option value="ebook">Ebook</option>
<option value="ambos">Físico + Ebook</option>
</select>

</div>


<!-- 🔥 CAMPO EBOOK NOVO -->

<div class="form-group" id="campoEbook" style="display:none;">

<label>Arquivo do Ebook (PDF)</label>

<input type="file" name="ebook">

</div>


<div class="form-group">

<label>Status do Livro</label>

<select name="status">

<option value="estoque">Em estoque</option>

<option value="esgotado">Esgotado</option>

<option value="divulgacao" selected>Apenas divulgação</option>

</select>

</div>


<div class="form-group">

<label>Capa do Livro</label>

<input type="file" name="imagem" id="imagem">

<div class="preview">
<img id="preview">
</div>

</div>

<div class="botoes">

<button class="btn-salvar">
Salvar Livro
</button>

<a class="btn-view" href="livros.php">
← Biblioteca
</a>

<a class="btn-view" href="../vendas.php" target="_blank">
🌐 Ver página de livros
</a>

</div>

</form>

</div>

</div>

</div>

<script>

/* preview imagem */

document.getElementById("imagem").addEventListener("change",function(e){

let reader = new FileReader();

reader.onload = function(){
document.getElementById("preview").src = reader.result;
}

reader.readAsDataURL(e.target.files[0]);

});

/* 🔥 MOSTRAR CAMPO EBOOK */

document.getElementById("tipoLivro").addEventListener("change", function(){

let tipo = this.value;
let campo = document.getElementById("campoEbook");

if(tipo === "ebook" || tipo === "ambos"){
campo.style.display = "block";
}else{
campo.style.display = "none";
}

});

</script>

</body>

</html>