<?php
require_once 'includes/conexao.php';

$id = (int)$_GET['id'];

/* contador de visualizações */

$conn->query("UPDATE posts SET visualizacoes = visualizacoes + 1 WHERE id=$id");

/* post */

$post = $conn->query("SELECT * FROM posts WHERE id=$id")->fetch_assoc();

/* comentários */

$comentarios = $conn->query("SELECT * FROM comentarios 
WHERE post_id=$id AND status=1
ORDER BY parent_id ASC, data_comentario ASC");

/* mais lidas */

$mais_lidas = $conn->query("
SELECT id,titulo FROM posts
ORDER BY visualizacoes DESC
LIMIT 5
");

/* mais comentados */

$mais_comentados = $conn->query("
SELECT posts.id, posts.titulo, COUNT(comentarios.id) AS total
FROM posts
LEFT JOIN comentarios ON comentarios.post_id = posts.id
GROUP BY posts.id
ORDER BY total DESC
LIMIT 5
");

/* posts relacionados */

$relacionados = $conn->query("
SELECT id,titulo,imagem
FROM posts
WHERE id != $id
ORDER BY RAND()
LIMIT 3
");

?>

<?php include 'includes/header.php'; ?>

<style>

/* SEU CSS ORIGINAL NÃO FOI ALTERADO */

.post-wrapper{
max-width:1400px;
margin:40px auto;
display:grid;
grid-template-columns:3fr 1fr;
gap:40px;
padding:20px;
}

.post-container{
background:white;
padding:40px;
border-radius:12px;
box-shadow:0 10px 35px rgba(0,0,0,0.1);
}

.post-title{
font-family:'Playfair Display', serif;
font-size:42px;
margin-bottom:15px;
color:#5a4634;
}

.post-meta{
color:#777;
font-size:14px;
margin-bottom:25px;
}

.post-image{
width:100%;
height:420px;
object-fit:cover;
border-radius:12px;
margin-bottom:30px;
}

.post-content{
font-size:20px;
line-height:1.9;
color:#4a3a2a;
}

.post-content p{
margin:0 0 8px 0;
}

.post-content br{
line-height:1.6;
}

.post-tags{
margin-top:20px;
}

.tag{
display:inline-block;
background:#f1e7da;
padding:6px 12px;
margin:4px;
border-radius:20px;
font-size:13px;
text-decoration:none;
color:#5a4634;
}

.tag:hover{
background:#e6d6c3;
}

.share-box{
margin-top:40px;
padding-top:20px;
border-top:1px solid #ddd;
}

.share-buttons a{
font-size:22px;
margin-right:12px;
color:#8b4a3a;
text-decoration:none;
}

.share-buttons a:hover{
color:#5a4634;
}

.posts-relacionados{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
margin-top:40px;
}

.relacionado img{
width:100%;
height:140px;
object-fit:cover;
border-radius:8px;
}

.relacionado p{
font-size:14px;
margin-top:6px;
}

.comments{
margin-top:40px;
}

.comment{
border-bottom:1px solid #eee;
padding:15px 0;
display:flex;
gap:12px;
align-items:flex-start;
}

.comment.reply{
margin-left:60px;
border-left:3px solid #eee;
padding-left:15px;
background:#fafafa;
}

.comment-avatar img{
width:42px;
height:42px;
border-radius:50%;
box-shadow:0 3px 8px rgba(0,0,0,0.2);
}

.comment-body{
flex:1;
}

.comment-header{
display:flex;
justify-content:space-between;
align-items:center;
font-size:14px;
}

.comment-author{
font-weight:bold;
color:#5a4634;
}

.comment-date{
font-size:12px;
color:#777;
}

.reply-btn{
font-size:12px;
color:#8b4a3a;
cursor:pointer;
margin-top:6px;
display:inline-block;
}

.reply-btn:hover{
text-decoration:underline;
}

.comment-form input,
.comment-form textarea{
width:100%;
padding:10px;
margin-bottom:10px;
border:1px solid #ddd;
border-radius:6px;
}

.comment-form button{
background:#8b4a3a;
color:white;
padding:10px 20px;
border:none;
border-radius:6px;
cursor:pointer;
}

.sidebar{
display:flex;
flex-direction:column;
gap:25px;
}

.sidebar-box{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 6px 20px rgba(0,0,0,0.08);
}

.sidebar-box h3{
font-family:'Playfair Display', serif;
margin-bottom:15px;
}

.newsletter input{
width:100%;
padding:10px;
margin-bottom:10px;
border:1px solid #ddd;
border-radius:6px;
}

.newsletter button{
background:#8b4a3a;
color:white;
border:none;
padding:10px;
border-radius:6px;
cursor:pointer;
}

@media(max-width:900px){

.post-wrapper{
grid-template-columns:1fr;
}

.posts-relacionados{
grid-template-columns:1fr;
}

}

</style>

<div class="post-wrapper">

<div class="post-container">

<h1 class="post-title">
<?php echo htmlspecialchars($post['titulo']); ?>
</h1>

<div class="post-meta">

Por <b>Leacide Moura</b> •

<?php echo date('d/m/Y H:i', strtotime($post['data_publicacao'])); ?>

• <?php echo $post['visualizacoes']; ?> visualizações

<?php

$palavras = str_word_count(strip_tags($post['conteudo']));
$tempo = ceil($palavras / 200);

?>

• ⏱ <?php echo $tempo; ?> min leitura

</div>

<?php if($post['imagem']): ?>

<img src="uploads/<?php echo $post['imagem']; ?>" class="post-image">

<?php endif; ?>

<div class="post-content">

<?php echo htmlspecialchars_decode($post['conteudo']); ?>

</div>

<?php if(!empty($post['tags'])): ?>

<div class="post-tags">

<b>Tags:</b>

<?php

$tags = explode(',', $post['tags']);

foreach($tags as $tag){

$tag = trim($tag);

echo "<a class='tag' href='blog.php?tag=".urlencode($tag)."'>$tag</a>";

}

?>

</div>

<?php endif; ?>

<?php

$url = urlencode("http://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
$titulo = urlencode($post['titulo']);

?>

<div class="share-box">

<b>Compartilhe:</b>

<div class="share-buttons">

<a target="_blank"
href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $url; ?>">
<i class="fab fa-facebook"></i>
</a>

<a target="_blank"
href="https://twitter.com/intent/tweet?url=<?php echo $url; ?>&text=<?php echo $titulo; ?>">
<i class="fab fa-x-twitter"></i>
</a>

<a target="_blank"
href="https://api.whatsapp.com/send?text=<?php echo $titulo.' '.$url; ?>">
<i class="fab fa-whatsapp"></i>
</a>

</div>

</div>

<h3 style="margin-top:40px;">Você também pode gostar</h3>

<div class="posts-relacionados">

<?php while($r = $relacionados->fetch_assoc()): ?>

<div class="relacionado">

<a href="ver_post.php?id=<?php echo $r['id']; ?>">

<img src="uploads/<?php echo $r['imagem']; ?>">

<p><?php echo htmlspecialchars($r['titulo']); ?></p>

</a>

</div>

<?php endwhile; ?>

</div>

<div class="comments">

<h3>Comentários (<?php echo $comentarios->num_rows; ?>)</h3>

<?php while($c = $comentarios->fetch_assoc()): ?>

<?php
$emailHash = md5(strtolower(trim($c['email'] ?? '')));
?>

<?php
$class = $c['parent_id'] ? 'comment reply' : 'comment';
?>

<div class="<?php echo $class; ?>" data-id="<?php echo $c['id']; ?>">

<div class="comment-avatar">
<img src="https://www.gravatar.com/avatar/<?php echo $emailHash; ?>?s=60&d=mp">
</div>

<div class="comment-body">

<div class="comment-header">

<div class="comment-author">
<?php echo htmlspecialchars($c['nome']); ?>
</div>

<div class="comment-date">
<?php
if(!empty($c['data_comentario'])){
echo date('d/m/Y H:i', strtotime($c['data_comentario']));
}
?>
</div>

</div>

<div class="comment-text">
<p><?php echo nl2br(htmlspecialchars($c['comentario'])); ?></p>
</div>

<span class="reply-btn">Responder</span>

</div>

</div>

<?php endwhile; ?>

</div>

<div class="comment-form">

<h3>Deixe um comentário</h3>

<p>O seu endereço de e-mail não será publicado.</p>

<form id="formComentario">

<input type="hidden" name="post_id" value="<?php echo $id; ?>">
<input type="hidden" name="parent_id" id="parent_id" value="">

<textarea name="comentario" placeholder="Comentário *" required></textarea>

<input type="text" name="nome" placeholder="Nome *" required>

<input type="email" name="email" placeholder="E-mail *" required>

<input type="text" name="website" placeholder="Website">

<button type="submit">Publicar comentário</button>

<button type="button" id="cancelReply" style="display:none;">
Cancelar resposta
</button>

</form>

<div id="msgComentario"></div>

</div>

</div>

<div class="sidebar">

<div class="sidebar-box">

<h3>Mais lidas</h3>

<?php while($ml = $mais_lidas->fetch_assoc()): ?>

<p>

<a href="ver_post.php?id=<?php echo $ml['id']; ?>">

<?php echo htmlspecialchars($ml['titulo']); ?>

</a>

</p>

<?php endwhile; ?>

</div>

<div class="sidebar-box">

<h3>Posts mais comentados</h3>

<?php while($pc = $mais_comentados->fetch_assoc()): ?>

<p>

<a href="ver_post.php?id=<?php echo $pc['id']; ?>">

<?php echo htmlspecialchars($pc['titulo']); ?>

(<?php echo $pc['total']; ?>)

</a>

</p>

<?php endwhile; ?>

</div>

<div class="sidebar-box newsletter">

<h3>Newsletter</h3>

<form action="newsletter.php" method="POST">

<input type="email" name="email" placeholder="Seu e-mail">

<button>Inscrever</button>

</form>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>

<script>

document.getElementById("formComentario").addEventListener("submit", function(e){

e.preventDefault();

let form = new FormData(this);

fetch("salvar_comentario.php",{
method:"POST",
body:form
})
.then(res => res.text())
.then(resp =>{

let msg = document.getElementById("msgComentario");

if(resp.includes("ok")){
msg.innerHTML="Comentário enviado! Aguardando aprovação.";
document.getElementById("formComentario").reset();
}else{
msg.innerHTML="Erro ao enviar comentário.";
}

});

});


/* BOTÃO RESPONDER */

let cancelBtn = document.getElementById("cancelReply");

document.querySelectorAll(".reply-btn").forEach(btn =>{

btn.addEventListener("click", function(){

let comment = this.closest(".comment");

let idComentario = comment.getAttribute("data-id");

document.getElementById("parent_id").value = idComentario;

let nome = comment.querySelector(".comment-author").innerText;

let textarea = document.querySelector("textarea[name='comentario']");

textarea.value = "@"+nome+" ";
textarea.focus();

/* mostrar botão cancelar */

cancelBtn.style.display = "inline-block";

});

});

/* cancelar resposta */

cancelBtn.addEventListener("click", function(){

document.getElementById("parent_id").value = "";

let textarea = document.querySelector("textarea[name='comentario']");

textarea.value = "";
textarea.placeholder = "Comentário *";

this.style.display = "none";

});

</script>