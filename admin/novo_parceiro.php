<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

if($_SERVER['REQUEST_METHOD']=='POST'){

$nome=$_POST['nome'];
$descricao=$_POST['descricao'];
$link=$_POST['link'];
$destaque=isset($_POST['destaque'])?1:0;

$imagem=null;

/* upload da logo */

if(isset($_FILES['imagem']) && $_FILES['imagem']['error']===0){

$ext=strtolower(pathinfo($_FILES['imagem']['name'],PATHINFO_EXTENSION));

$permitidas=['jpg','jpeg','png','webp'];

if(in_array($ext,$permitidas)){

$imagem=uniqid().".".$ext;

move_uploaded_file(
$_FILES['imagem']['tmp_name'],
"../uploads/".$imagem
);

}

}

$stmt=$conn->prepare("
INSERT INTO parceiros (nome,descricao,imagem,link,destaque)
VALUES (?,?,?,?,?)
");

$stmt->bind_param("ssssi",$nome,$descricao,$imagem,$link,$destaque);

$stmt->execute();

header("Location: parceiros.php");
exit;
}
?>

<!DOCTYPE html>
<html>

<head>

<head>

<title>Novo Parceiro</title>

<link rel="stylesheet" href="includes/admin_style.css">

<style>

body{
margin:0;
font-family:Arial;
background:#f1f5f9;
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

/* CARD */

.form-container{
max-width:720px;
background:white;
padding:35px;
border-radius:12px;
box-shadow:0 15px 40px rgba(0,0,0,0.1);
}

.form-group{
display:flex;
flex-direction:column;
margin-bottom:20px;
}

.form-group label{
font-weight:bold;
margin-bottom:6px;
}

input, textarea{
padding:12px;
border-radius:8px;
border:1px solid #ddd;
font-size:15px;
}

input:focus, textarea:focus{
outline:none;
border-color:#22c55e;
box-shadow:0 0 0 3px rgba(34,197,94,0.15);
}

/* BOTÃO */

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

/* BOTÕES AUX */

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

/* preview */

.preview img{
max-width:120px;
border-radius:6px;
margin-top:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main" id="main">

<?php include 'includes/header_admin.php'; ?>

<div class="header">
<h2>Novo Parceiro</h2>
</div>

<div class="content">

<div class="form-container">

<h1>🤝 Adicionar Novo Parceiro</h1>

<form method="POST" enctype="multipart/form-data">

<div class="form-group">
<label>Nome</label>
<input name="nome" required>
</div>

<div class="form-group">
<label>Descrição</label>
<textarea name="descricao" rows="4"></textarea>
</div>

<div class="form-group">
<label>Link (opcional)</label>
<input name="link">
</div>

<div class="form-group">
<label>Logo do Parceiro</label>
<input type="file" name="imagem" id="imagem">

<div class="preview">
<img id="preview">
</div>

</div>

<div class="form-group">

<label>

<input type="checkbox" name="destaque">

 Destacar parceiro na página inicial

</label>

</div>

<div class="botoes">

<button class="btn-salvar">
Salvar Parceiro
</button>

<a class="btn-view" href="parceiros.php">
← Voltar para parceiros
</a>

<a class="btn-view" href="../index.php#parceiros" target="_blank">
🌐 Ver parceiros no site
</a>

</div>

</form>

</div>

</div>

</div>

<script>

document.getElementById("imagem").addEventListener("change",function(e){

let reader = new FileReader();

reader.onload = function(){
document.getElementById("preview").src = reader.result;
}

reader.readAsDataURL(e.target.files[0]);

});

</script>

</body>
</html>