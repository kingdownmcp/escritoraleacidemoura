<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

if(isset($_POST['salvar'])){

$id=$_POST['id'];

$card = $conn->query("SELECT * FROM home_cards WHERE id=$id")->fetch_assoc();

$imagem = $card['imagem'];

/* upload da nova imagem */

if(isset($_FILES['imagem']) && $_FILES['imagem']['error']===0){

$ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));

$permitidas=['jpg','jpeg','png','webp'];

if(in_array($ext,$permitidas)){

$arquivo=time().'_'.$_FILES['imagem']['name'];

$tmp=$_FILES['imagem']['tmp_name'];

move_uploaded_file($tmp,"../uploads/".$arquivo);

$imagem=$arquivo;

}

}

$stmt=$conn->prepare("UPDATE home_cards SET imagem=? WHERE id=?");
$stmt->bind_param("si",$imagem,$id);
$stmt->execute();

header("Location: editar_cards.php");
exit;
}

$cards = $conn->query("SELECT * FROM home_cards");
?>

<!DOCTYPE html>
<html>

<head>

<title>Cards da Home</title>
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

/* GRID */

.cards-grid{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:30px;
}

/* CARD */

.card{
background:white;
padding:25px;
border-radius:14px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.card img{
width:100%;
border-radius:10px;
margin-bottom:15px;
}

/* FORM */

input[type=file]{
width:100%;
margin-top:10px;
padding:10px;
border-radius:6px;
border:1px solid #ccc;
}

/* BOTÃO */

button{
margin-top:10px;
padding:10px 20px;
background:#0284c7;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
}

button:hover{
background:#0369a1;
}

/* BOTÃO SITE */

.btn-view{

display:inline-block;

margin-top:20px;

padding:10px 18px;

background:#16a34a;

color:white;

border-radius:6px;

text-decoration:none;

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
<h2>Editar Cards da Home</h2>
</div>

<div class="content">

<a class="btn-view" href="../index.php" target="_blank">
🌐 Ver página inicial
</a>

<br><br>

<div class="cards-grid">

<?php while($card=$cards->fetch_assoc()){ ?>

<div class="card">

<?php if(!empty($card['imagem'])){ ?>

<img id="preview_<?php echo $card['id']; ?>" 
src="../uploads/<?php echo htmlspecialchars($card['imagem']); ?>">

<?php }else{ ?>

<img id="preview_<?php echo $card['id']; ?>">

<?php } ?>

<h3><?php echo htmlspecialchars($card['titulo']); ?></h3>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $card['id']; ?>">

<input type="file" name="imagem"
onchange="previewImagem(event,'preview_<?php echo $card['id']; ?>')">

<button type="submit" name="salvar">
Alterar imagem
</button>

</form>

</div>

<?php } ?>

</div>

</div>

</div>

<script>

/* preview das imagens */

function previewImagem(event,id){

let reader = new FileReader();

reader.onload = function(){
document.getElementById(id).src = reader.result;
}

reader.readAsDataURL(event.target.files[0]);

}

</script>

</body>
</html>