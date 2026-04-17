<?php
require_once 'includes/conexao.php';

/* FILTROS */

$categoria = $_GET['categoria'] ?? '';
$tag = $_GET['tag'] ?? '';

/* POSTS DESTAQUE */

$destaques = $conn->query("
SELECT * FROM posts
WHERE destaque = 1
ORDER BY data_publicacao DESC
LIMIT 2
");

/* PAGINAÇÃO */

$limite = 6;
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$inicio = ($pagina - 1) * $limite;

/* BUSCA */

$buscar = $_GET['buscar'] ?? '';

if($buscar){

$sql = "SELECT * FROM posts
WHERE titulo LIKE '%$buscar%'
ORDER BY data_publicacao DESC
LIMIT $inicio,$limite";

}elseif($categoria){

$sql = "SELECT * FROM posts
WHERE categoria='$categoria'
ORDER BY data_publicacao DESC
LIMIT $inicio,$limite";

}elseif($tag){

$sql = "SELECT * FROM posts
WHERE tags LIKE '%$tag%'
ORDER BY data_publicacao DESC
LIMIT $inicio,$limite";

}else{

$sql = "SELECT * FROM posts
WHERE destaque = 0
ORDER BY data_publicacao DESC
LIMIT $inicio,$limite";

}

$result = $conn->query($sql);
?>

<?php include 'includes/header.php'; ?>

<style>

body{
background:#f4efe9;
}

/* CONTAINER */

.blog-wrapper{
width:100%;
max-width:calc(100% - 1cm);
margin:40px auto;

display:grid;
grid-template-columns:4fr 1.2fr;

gap:40px;
padding:10px;
}

/* TITULO */

.blog-title{
font-family:'Playfair Display', serif;
font-size:42px;
margin-bottom:25px;
color:#5a4634;
}

/* BUSCA */

.blog-busca{
margin-bottom:35px;
}

.blog-busca input{
padding:12px 16px;
width:70%;
border-radius:30px;
border:1px solid #ddd;
font-size:16px;
}

.blog-busca button{
padding:10px 20px;
border:none;
background:#8b4a3a;
color:white;
border-radius:25px;
cursor:pointer;
}

/* DESTAQUES */

.posts-destaque{
display:grid;
grid-template-columns:1fr 1fr;
gap:25px;
margin-bottom:40px;
}

.card-destaque{
background:white;
border-radius:14px;
overflow:hidden;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.card-destaque img{
width:100%;
height:220px;
object-fit:cover;
}

.card-destaque-content{
padding:20px;
}

/* POSTS */

.posts-lista{
display:flex;
flex-direction:column;
gap:30px;
}

.post-item{
display:flex;
gap:25px;
background:white;
padding:25px;
border-radius:14px;
box-shadow:0 8px 25px rgba(0,0,0,0.08);
transition:0.3s;
align-items:flex-start;
}

.post-item:hover{
transform:translateY(-5px);
box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

.post-thumb img{
width:300px;
height:210px;
object-fit:cover;
border-radius:10px;
}

.post-info h2{
font-family:'Playfair Display', serif;
font-size:24px;
margin-bottom:6px;
}

.post-meta{
font-size:13px;
color:#777;
margin-bottom:10px;
}

.post-text{
font-size:15px;
line-height:1.6;
}

/* TAGS */

.post-tags{
margin-top:8px;
}

.tag{
display:inline-block;
background:#f1e7da;
padding:4px 10px;
margin:3px;
border-radius:15px;
font-size:12px;
text-decoration:none;
color:#5a4634;
}

.tag:hover{
background:#e6d6c3;
}

.read-more{
display:inline-block;
margin-top:10px;
padding:8px 18px;
background:#8b4a3a;
color:white;
border-radius:25px;
text-decoration:none;
font-size:14px;
}

/* SIDEBAR */

.sidebar{
display:flex;
flex-direction:column;
gap:25px;
}

.sidebar-box{
background:white;
padding:20px;
border-radius:12px;
box-shadow:0 6px 20px rgba(0,0,0,0.08);
}

.sidebar-box h3{
font-family:'Playfair Display', serif;
margin-bottom:15px;
}

/* PUBLICIDADE */

.ad-box{
background:#f1e7da;
height:200px;
display:flex;
align-items:center;
justify-content:center;
border-radius:10px;
font-size:18px;
color:#8b7355;
}

/* PAGINAÇÃO */

.pagination{
text-align:center;
margin-top:40px;
}

.pagination a{
padding:10px 18px;
background:#8b4a3a;
color:white;
border-radius:20px;
text-decoration:none;
}

@media(max-width:900px){

.blog-wrapper{
grid-template-columns:1fr;
}

.posts-destaque{
grid-template-columns:1fr;
}

.post-item{
flex-direction:column;
}

.post-thumb img{
width:100%;
height:220px;
}

.post-title-item{
font-family:'Playfair Display', serif;
font-size:26px;
margin-bottom:8px;
line-height:1.3;
}

.sidebar-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-list li {
    margin-bottom: 12px;
}

.sidebar-list a {
    display: block;
    padding: 10px 12px;
    border-radius: 8px;
    text-decoration: none;
    color: #4b3b2b;
    font-size: 14px;
    background: #f8f4ef;
    transition: 0.3s;
}

.sidebar-list a:hover {
    background: #e8d9c5;
    transform: translateX(5px);
}

.post-count {
    float: right;
    font-size: 12px;
    color: #888;
}

}

</style>

<div class="blog-wrapper">

<!-- CONTEÚDO -->

<div>

<h1 class="blog-title">Blog da Autora</h1>

<div class="blog-busca">

<form method="GET">

<input type="text" name="buscar"
placeholder="Buscar no blog..."
value="<?php echo htmlspecialchars($buscar); ?>">

<button>Buscar</button>

</form>

</div>

<!-- POSTS DESTAQUE -->

<div class="posts-destaque">

<?php while($d = $destaques->fetch_assoc()): ?>

<div class="card-destaque">

<?php if(!empty($d['imagem'])): ?>

<img src="uploads/<?php echo htmlspecialchars($d['imagem']); ?>">

<?php endif; ?>

<div class="card-destaque-content">

<h2><?php echo htmlspecialchars($d['titulo']); ?></h2>

<p>

<?php

$palavras = str_word_count(strip_tags($d['conteudo']));
$tempo = ceil($palavras / 200);

echo "<small>Tempo de leitura: ".$tempo." min</small><br>";

echo substr(strip_tags($d['conteudo']),0,120)."…";

?>

</p>

<a class="read-more"
href="ver_post.php?id=<?php echo $d['id']; ?>">

Ler mais

</a>

</div>

</div>

<?php endwhile; ?>

</div>

<!-- POSTS -->

<div class="posts-lista">

<?php while($post = $result->fetch_assoc()): ?>

<?php

$comentarios_count = $conn->query("
SELECT COUNT(*) AS total
FROM comentarios
WHERE post_id=".$post['id']
)->fetch_assoc()['total'];

?>

<div class="post-item">

<?php if(!empty($post['imagem'])): ?>

<div class="post-thumb">

<img src="uploads/<?php echo htmlspecialchars($post['imagem']); ?>">

</div>

<?php endif; ?>

<div class="post-info">

<h2 class="post-title-item">

<a href="ver_post.php?id=<?php echo $post['id']; ?>">

<?php echo htmlspecialchars($post['titulo']); ?>

</a>

</h2>

<div class="post-meta">

Por <b>Leacide Moura</b> •

<?php echo date('d/m/Y H:i', strtotime($post['data_publicacao'])); ?>

• 💬 <?php echo $comentarios_count; ?> comentários

<?php if(!empty($post['categoria'])): ?>

• 📚 <?php echo htmlspecialchars($post['categoria']); ?>

<?php endif; ?>

</div>

<div class="post-text">

<?php

$palavras = str_word_count(strip_tags($post['conteudo']));
$tempo = ceil($palavras / 200);

echo "<small>Tempo de leitura: ".$tempo." min</small><br>";

echo substr(strip_tags($post['conteudo']),0,316)."…";

?>

</div>

<!-- TAGS -->

<?php if(!empty($post['tags'])): ?>

<div class="post-tags">

<?php

$tags = explode(',', $post['tags']);

foreach($tags as $t){

$t = trim($t);

echo "<a class='tag' href='blog.php?tag=".urlencode($t)."'>$t</a>";

}

?>

</div>

<?php endif; ?>

<a class="read-more"
href="ver_post.php?id=<?php echo $post['id']; ?>">

Continuar leitura

</a>

</div>

</div>

<?php endwhile; ?>

</div>

<div class="pagination">

<a href="?pagina=<?php echo $pagina + 1; ?>">
Carregar mais
</a>

</div>

</div>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="sidebar-box">

<h3>Publicidade</h3>

<div id="banner-rotativo">

<?php

$ads = $conn->query("
SELECT * FROM publicidade_blog
WHERE ativo = 1
ORDER BY RAND()
LIMIT 1
")->fetch_assoc();

if($ads){

echo "<a href='click_banner.php?id=".$ads['id']."' target='_blank'>";
echo "<img src='uploads/".$ads['imagem']."' style='width:100%; border-radius:10px;'>";

}else{

echo "<div class='ad-box'>Espaço publicitário</div>";

}

?>

</div>

</div>

<div class="sidebar-box">

<h3>📊 Enquete</h3>

<?php

$enquete = $conn->query("
SELECT * FROM enquetes 
WHERE status='ativa'
LIMIT 1
")->fetch_assoc();

if($enquete){
?>

<p style="margin-bottom:10px;">
<?php echo htmlspecialchars($enquete['titulo']); ?>
</p>

<a href="enquete.php?id=<?php echo $enquete['id']; ?>" class="read-more">
Participar da enquete
</a>

<?php } else { ?>

<p>Nenhuma enquete ativa.</p>

<?php } ?>

</div>

<div class="sidebar-box">

<h3>Mais lidas</h3>

<?php

$mais_lidos = $conn->query("
SELECT id,titulo FROM posts
ORDER BY visualizacoes DESC
LIMIT 5
");

echo "<ul class='sidebar-list'>";

while($ml = $mais_lidos->fetch_assoc()){

echo "<li>
<a href='ver_post.php?id=".$ml['id']."'>
".htmlspecialchars($ml['titulo'])."
</a>
</li>";

}

echo "</ul>";

?>

</div>

<div class="sidebar-box">

<h3>Posts mais comentados</h3>

<?php

$mais_comentados = $conn->query("
SELECT posts.id, posts.titulo, COUNT(comentarios.id) AS total
FROM posts
LEFT JOIN comentarios ON comentarios.post_id = posts.id
GROUP BY posts.id
ORDER BY total DESC
LIMIT 5
");

echo "<ul class='sidebar-list'>";

while($pc = $mais_comentados->fetch_assoc()){

echo "<li>
<a href='ver_post.php?id=".$pc['id']."'>
".htmlspecialchars($pc['titulo'])."
<span class='post-count'>(".$pc['total'].")</span>
</a>
</li>";

}

echo "</ul>";

?>

</div>

</div>

</div>

<script>

function trocarBanner(){

fetch("banner_rotativo.php")
.then(res => res.text())
.then(html => {

document.getElementById("banner-rotativo").innerHTML = html;

});

}

/* troca banner a cada 8 segundos */

setInterval(trocarBanner,8000);

</script>

<?php include 'includes/footer.php'; ?>