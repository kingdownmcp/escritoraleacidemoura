<?php
require_once 'includes/conexao.php';

if(!isset($_GET['id'])){
echo "Poesia não encontrada.";
exit;
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM posts WHERE id=$id";

$result = $conn->query($sql);

if($result->num_rows == 0){
echo "Poesia não encontrada.";
exit;
}

$post = $result->fetch_assoc();
?>

<?php include 'includes/header.php'; ?>

<style>

/* CONTAINER */

.pagina-poesia{
max-width:1100px;
margin:80px auto;
padding:20px;
}

/* LIVRO */

.livro-poesia{

display:grid;

grid-template-columns:1fr 1fr;

background:#fffaf5;

border-radius:12px;

box-shadow:0 20px 50px rgba(0,0,0,0.15);

overflow:hidden;

}

/* PAGINA ESQUERDA */

.pagina-esquerda{

padding:50px;

border-right:1px solid #e8dccc;

text-align:center;

}

.pagina-esquerda h2{

font-family:'Playfair Display', serif;

font-size:34px;

margin-bottom:25px;

color:#5a4634;

}

.pagina-esquerda img{

max-width:260px;

border-radius:10px;

box-shadow:0 10px 25px rgba(0,0,0,0.2);

}

/* PAGINA DIREITA */

.pagina-direita{

padding:60px;

font-family:'Playfair Display', serif;

font-size:20px;

line-height:2;

color:#4a3a2a;

}

/* BOTÃO VOLTAR */

.voltar-poesias{

text-align:center;

margin-top:40px;

}

.voltar-poesias a{

background:#8b4a3a;

color:white;

padding:10px 20px;

border-radius:30px;

text-decoration:none;

transition:0.3s;

}

.voltar-poesias a:hover{

background:#a75b49;

}

/* RESPONSIVO */

@media(max-width:768px){

.livro-poesia{

grid-template-columns:1fr;

}

.pagina-esquerda{

border-right:none;

border-bottom:1px solid #e8dccc;

}

}

</style>


<div class="pagina-poesia">

<div class="livro-poesia">

<div class="pagina-esquerda">

<h2><?php echo htmlspecialchars($post['titulo']); ?></h2>

<?php if(!empty($post['imagem'])){ ?>

<img src="uploads/<?php echo $post['imagem']; ?>">

<?php } ?>

</div>


<div class="pagina-direita">

<p>

<?php echo nl2br(htmlspecialchars($post['conteudo'])); ?>

</p>

</div>

</div>


<div class="voltar-poesias">

<a href="poesias.php">← Voltar para poesias</a>

</div>

</div>

<?php include 'includes/footer.php'; ?>