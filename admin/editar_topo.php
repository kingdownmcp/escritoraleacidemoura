<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

$config = $conn->query("SELECT * FROM configuracoes_site LIMIT 1")->fetch_assoc();

if(isset($_POST['salvar'])){

$nome = $_POST['nome_autora'];
$subtitulo = $_POST['subtitulo_autora'];
$foto = $config['foto_autora'];

/* upload da foto */

if(isset($_FILES['foto_autora']) && $_FILES['foto_autora']['error']===0){

$ext = strtolower(pathinfo($_FILES['foto_autora']['name'],PATHINFO_EXTENSION));

$permitidas=['jpg','jpeg','png','webp'];

if(in_array($ext,$permitidas)){

$arquivo = time().'_'.$_FILES['foto_autora']['name'];

$tmp = $_FILES['foto_autora']['tmp_name'];

move_uploaded_file($tmp,"../uploads/".$arquivo);

$foto = $arquivo;

}

}

$stmt = $conn->prepare("UPDATE configuracoes_site SET foto_autora=?, nome_autora=?, subtitulo_autora=? WHERE id=1");
$stmt->bind_param("sss",$foto,$nome,$subtitulo);
$stmt->execute();

header("Location: editar_topo.php");
exit;
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Editar Topo</title>
<link rel="stylesheet" href="includes/admin_style.css">

<style>

body{
margin:0;
font-family:Arial;
background:#f1f5f9;
}

/* MAIN */

.main{
margin-left:250px;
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

.card{
background:white;
padding:40px;
border-radius:14px;
max-width:800px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* GRID */

.form-grid{
display:grid;
grid-template-columns:200px 1fr;
gap:40px;
align-items:center;
}

/* PREVIEW */

.preview img{
width:160px;
border-radius:10px;
box-shadow:0 6px 20px rgba(0,0,0,0.2);
margin-bottom:10px;
}

/* FORM */

label{
display:block;
margin-top:15px;
font-weight:bold;
}

input{
width:100%;
padding:12px;
border-radius:8px;
border:1px solid #ccc;
margin-top:5px;
}

/* BOTÃO */

button{
margin-top:20px;
padding:12px 25px;
background:#0284c7;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
}

button:hover{
background:#0369a1;
}

/* BOTÕES AUX */

.botoes{
margin-top:20px;
}

.btn-view{

display:inline-block;

padding:10px 18px;

background:#16a34a;

color:white;

border-radius:6px;

text-decoration:none;

margin-left:10px;

}

.btn-view:hover{
background:#15803d;
}

</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">

<div class="header">
<h2>Editar Topo do Site</h2>
</div>

<div class="content">

<div class="card">

<form method="POST" enctype="multipart/form-data">

<div class="form-grid">

<div class="preview">

<?php if(!empty($config['foto_autora'])){ ?>

<img id="preview" src="../uploads/<?php echo htmlspecialchars($config['foto_autora']); ?>">

<?php }else{ ?>

<img id="preview">

<?php } ?>

<p>Foto atual</p>

</div>

<div>

<label>Nome da autora</label>

<input type="text" name="nome_autora"
value="<?php echo htmlspecialchars($config['nome_autora']); ?>">

<label>Subtítulo</label>

<input type="text" name="subtitulo_autora"
value="<?php echo htmlspecialchars($config['subtitulo_autora']); ?>">

<label>Alterar foto</label>

<input type="file" name="foto_autora" id="foto_autora">

<div class="botoes">

<button type="submit" name="salvar">
Salvar alterações
</button>

<a class="btn-view" href="../index.php" target="_blank">
🌐 Ver topo no site
</a>

</div>

</div>

</div>

</form>

</div>

</div>

</div>

<script>

/* preview da nova foto */

document.getElementById("foto_autora").addEventListener("change",function(e){

let reader = new FileReader();

reader.onload = function(){
document.getElementById("preview").src = reader.result;
}

reader.readAsDataURL(e.target.files[0]);

});

</script>

</body>
</html>