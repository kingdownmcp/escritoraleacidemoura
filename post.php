<?php
require_once 'includes/conexao.php';

if (!isset($_GET['id'])) {
    header("Location: poesias.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

if (!$post) {
    echo "Post não encontrado.";
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<style>

body{
background:#f4efe9;
}

/* CONTAINER */

.post-container{
max-width:900px;
margin:80px auto;
padding:20px;
}

/* CARD DO POST */

.post-single{

background:#fffaf5;

padding:50px;

border-radius:16px;

box-shadow:0 15px 40px rgba(0,0,0,0.12);

border:1px solid rgba(212,175,55,0.35);

}

/* IMAGEM */

.post-single img{

width:100%;

border-radius:12px;

margin-bottom:30px;

box-shadow:0 10px 30px rgba(0,0,0,0.15);

}

/* TITULO */

.post-single h1{

font-family:'Playfair Display', serif;

font-size:38px;

margin-bottom:10px;

color:#5a4634;

text-align:center;

}

/* DATA */

.post-data{

text-align:center;

color:#8b7355;

margin-bottom:30px;

font-size:14px;

}

/* TEXTO */

.post-texto{

font-family:'Playfair Display', serif;

font-size:20px;

line-height:2;

color:#4a3a2a;

max-width:700px;

margin:auto;

text-align:center;

}

/* BOTÕES */

.post-botoes{

text-align:center;

margin-top:40px;

}

.voltar-blog{

display:inline-block;

margin:10px;

padding:12px 22px;

background:#8b4a3a;

color:white;

border-radius:30px;

text-decoration:none;

transition:0.3s;

}

.voltar-blog:hover{

background:#a75b49;

}

/* RESPONSIVO */

@media(max-width:768px){

.post-single{
padding:30px;
}

.post-single h1{
font-size:30px;
}

.post-texto{
font-size:18px;
}

}

</style>

<div class="post-container">

<div class="post-single">

<?php if(!empty($post['imagem'])): ?>

<img src="uploads/<?php echo htmlspecialchars($post['imagem']); ?>" alt="<?php echo htmlspecialchars($post['titulo']); ?>">

<?php endif; ?>

<h1>
<?php echo htmlspecialchars($post['titulo']); ?>
</h1>

<div class="post-data">

<?php echo date('d/m/Y', strtotime($post['data_publicacao'])); ?>

</div>

<div class="post-texto">

<?php echo nl2br(htmlspecialchars($post['conteudo'])); ?>

</div>

<div class="post-botoes">

<a class="voltar-blog" href="poesias.php">
← Voltar para poesias
</a>

<a class="voltar-blog" href="blog.php">
📚 Ver todos os posts
</a>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>