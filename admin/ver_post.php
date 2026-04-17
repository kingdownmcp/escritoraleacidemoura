<?php
require_once 'includes/conexao.php';

if (!isset($_GET['id'])) {
header("Location: blog.php");
exit;
}

$id = intval($_GET['id']);

/* contador de visualizações */

$conn->query("UPDATE posts SET visualizacoes = visualizacoes + 1 WHERE id=$id");

/* buscar post */

$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$post = $result->fetch_assoc();

if (!$post) {
echo "Post não encontrado.";
exit;
}

/* tempo de leitura */

$palavras = str_word_count(strip_tags($post['conteudo']));
$tempo_leitura = ceil($palavras / 200);

/* comentários aprovados */

$comentarios = $conn->query("
SELECT * FROM comentarios
WHERE post_id=$id AND status=1
ORDER BY curtidas DESC, data_comentario DESC
");

$total_comentarios = $comentarios->num_rows;

/* posts relacionados */

$relacionados = $conn->query("
SELECT id,titulo,imagem
FROM posts
WHERE id != $id
ORDER BY RAND()
LIMIT 3
");

/* compartilhar */

$url = urlencode("http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
$titulo = urlencode($post['titulo']);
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

/* CARD */

.post-card{
background:#fffaf5;
padding:60px;
border-radius:16px;
box-shadow:0 15px 40px rgba(0,0,0,0.12);
border:1px solid rgba(212,175,55,0.35);
}

/* IMAGEM */

.post-card img{
width:100%;
border-radius:12px;
margin-bottom:40px;
box-shadow:0 10px 30px rgba(0,0,0,0.15);
}

/* TITULO */

.post-card h1{
font-family:'Playfair Display', serif;
font-size:40px;
margin-bottom:15px;
color:#5a4634;
text-align:center;
}

/* DATA */

.post-date{
text-align:center;
color:#8b7355;
margin-bottom:5px;
font-size:14px;
}

/* TEMPO LEITURA */

.post-reading{
text-align:center;
font-size:13px;
color:#777;
margin-bottom:5px;
}

/* VISUALIZAÇÕES */

.post-views{
text-align:center;
font-size:13px;
color:#999;
margin-bottom:40px;
}

/* TEXTO */

.post-text{
font-family:'Playfair Display', serif;
font-size:20px;
line-height:2;
color:#4a3a2a;
max-width:720px;
margin:auto;
text-align:left;
}

/* COMPARTILHAR */

.share{
text-align:center;
margin-top:40px;
}

.share a{
margin:0 10px;
font-size:22px;
color:#8b4a3a;
text-decoration:none;
}

.share a:hover{
color:#5a4634;
}

/* POSTS RELACIONADOS */

.posts-relacionados{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
margin-top:40px;
}

.rel-post img{
width:100%;
height:140px;
object-fit:cover;
border-radius:8px;
}

.rel-post p{
font-size:14px;
margin-top:6px;
}

/* COMENTÁRIOS */

.comments{
margin-top:60px;
}

.comment{
display:flex;
gap:15px;
border-bottom:1px solid #eee;
padding:18px 0;
align-items:flex-start;
}

.comment-avatar{
width:50px;
min-width:50px;
}

.comment-avatar img{
width:50px;
height:50px;
border-radius:50%;
object-fit:cover;
box-shadow:0 4px 10px rgba(0,0,0,0.15);
}

.comment-body{
flex:1;
}

/* CABEÇALHO DO COMENTÁRIO */

.comment-header{
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
gap:10px;
}

.comment-author{
font-weight:bold;
font-size:15px;
color:#4a3a2a;
}

.comment-date{
font-size:12px;
color:#777;
white-space:nowrap;
}

.comment-text{
margin-top:6px;
line-height:1.6;
}

.comment-like{
font-size:13px;
margin-top:8px;
}

.comment-like a{
text-decoration:none;
color:#8b4a3a;
}

.comment-like a:hover{
color:#5a4634;
}

/* FORM */

.comment-form{
margin-top:40px;
}

.comment-form input,
.comment-form textarea{
width:100%;
padding:10px;
margin-bottom:10px;
border-radius:6px;
border:1px solid #ddd;
}

.comment-form button{
background:#8b4a3a;
color:white;
padding:10px 20px;
border:none;
border-radius:6px;
cursor:pointer;
}

/* BOTÃO VOLTAR */

.voltar{
display:block;
margin:50px auto 0;
text-align:center;
width:220px;
padding:12px 20px;
background:#8b4a3a;
color:white;
border-radius:30px;
text-decoration:none;
transition:0.3s;
}

.voltar:hover{
background:#a75b49;
}

@media(max-width:768px){

.post-card{
padding:30px;
}

.post-card h1{
font-size:30px;
}

.post-text{
font-size:18px;
}

.posts-relacionados{
grid-template-columns:1fr;
}

}

</style>

<div class="post-container">

<div class="post-card">

<?php if(!empty($post['imagem'])): ?>

<img src="uploads/<?php echo htmlspecialchars($post['imagem']); ?>">

<?php endif; ?>

<h1>
<?php echo htmlspecialchars($post['titulo']); ?>
</h1>

<div class="post-date">
Publicado em <?php echo date('d/m/Y', strtotime($post['data_publicacao'])); ?>
</div>

<div class="post-reading">
⏱ <?php echo $tempo_leitura; ?> min de leitura
</div>

<div class="post-views">
👁 <?php echo $post['visualizacoes']; ?> visualizações
</div>

<div class="post-text">
<?php echo nl2br(htmlspecialchars($post['conteudo'])); ?>
</div>

<!-- POSTS RELACIONADOS -->

<h3 style="margin-top:50px;">Você também pode gostar</h3>

<div class="posts-relacionados">

<?php while($r = $relacionados->fetch_assoc()): ?>

<a class="rel-post" href="ver_post.php?id=<?php echo $r['id']; ?>">

<img src="uploads/<?php echo $r['imagem']; ?>">

<p><?php echo htmlspecialchars($r['titulo']); ?></p>

</a>

<?php endwhile; ?>

</div>

<!-- COMENTÁRIOS -->

<div class="comments">

<h2>Comentários (<?php echo $total_comentarios; ?>)</h2>

<?php while($c = $comentarios->fetch_assoc()): ?>

<?php
$emailHash = md5(strtolower(trim($c['email'])));
?>

<div class="comment">

<div class="comment-avatar">
<img src="https://www.gravatar.com/avatar/<?php echo $emailHash; ?>?s=60&d=identicon&r=g">
</div>

<div class="comment-body">

<div class="comment-header">

<div class="comment-author">
<?php echo htmlspecialchars($c['nome']); ?>
</div>

<div class="comment-date">
<?php
if(!empty($c['data_comentario'])){
echo date('d/m/Y \\à\\s H:i', strtotime($c['data_comentario']));
}else{
echo date('d/m/Y \\à\\s H:i');
}
?>
</div>

</div>

<div class="comment-text">
<?php echo nl2br(htmlspecialchars($c['comentario'])); ?>
</div>

<div class="comment-like">
<a href="curtir_comentario.php?id=<?php echo $c['id']; ?>">
👍 <?php echo $c['curtidas']; ?>
</a>
</div>

</div>

</div>

<?php endwhile; ?>

</div>

<!-- FORM COMENTÁRIO -->

<div class="comment-form">

<h3>Deixe um comentário</h3>

<p>O seu endereço de e-mail não será publicado.</p>

<form action="salvar_comentario.php" method="POST">

<input type="hidden" name="post_id" value="<?php echo $id; ?>">

<textarea name="comentario" placeholder="Comentário *" required></textarea>

<input type="text" name="nome" placeholder="Nome *" required>

<input type="email" name="email" placeholder="E-mail *" required>

<input type="text" name="website" placeholder="Website">

<input type="text" name="empresa" style="display:none">

<button type="submit">Publicar comentário</button>

</form>

</div>

<a class="voltar" href="blog.php">
← Voltar para o Blog
</a>

</div>

</div>

<?php include 'includes/footer.php'; ?>