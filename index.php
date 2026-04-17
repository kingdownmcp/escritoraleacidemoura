<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>

<style>

/* ========================= */
/* BIBLIOTECA LITERÁRIA */
/* ========================= */

.biblioteca-area{
max-width:1200px;
margin:35px auto 0px auto;
padding:10px 20px 0px 20px;
}

.biblioteca-bloco{
margin-bottom:10px;
}

.biblioteca-bloco:last-child{
margin-bottom:5px;
}

.biblioteca-bloco h2{

display:flex;
align-items:center;
justify-content:center;
gap:20px;

font-size:32px;
font-family:'Playfair Display', serif;
color:#5a4634;

margin-bottom:5px;

}

.biblioteca-bloco h2:before,
.biblioteca-bloco h2:after{

content:"𓂃𓂃𓂃𓂃🪶 𓂅";
flex:1;
display:flex;
align-items:center;
color:#c4a484;
font-size:18px;

}

.biblioteca-bloco h2:before{
justify-content:flex-end;
margin-right:15px;
}

.biblioteca-bloco h2:after{
justify-content:flex-start;
margin-left:15px;
}

.biblioteca-sub{

font-size:14px;
color:#8a7a6a;
font-style:italic;
text-align:center;

margin-bottom:10px;

}

/* ========================= */
/* ESTANTE DE LIVROS */
/* ========================= */

.estante-livros{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
gap:10px;
justify-items:center;
margin-bottom:-10px;
}

.livro-estante{
text-align:center;
text-decoration:none;
color:#333;
max-width:160px;
margin-bottom:-25px;
}

.livro-estante img{
width:130px;
height:190px;
object-fit:cover;
border-radius:6px;

box-shadow:
-12px 10px 18px rgba(0,0,0,0.25),
-6px 6px 10px rgba(0,0,0,0.18);

transition:0.4s;
}

.livro-estante img:hover{
transform:translateY(-6px) rotateY(-10deg) scale(1.05);

box-shadow:
-18px 14px 22px rgba(0,0,0,0.35),
-10px 8px 14px rgba(0,0,0,0.25);
}

.livro-estante p{
margin-top:4px;
font-size:14px;
font-weight:500;
}

/* VER MAIS */

.ver-mais{
text-align:center;
margin-top:15px;
}

.ver-mais a{
font-family:'Playfair Display', serif;
font-size:18px;
color:#8b4a3a;
text-decoration:none;
}

.ver-mais a:hover{
text-decoration:underline;
}


/* ========================= */
/* PARCEIROS */
/* ========================= */

.parceiros{
max-width:1100px;
margin:-10px auto 40px auto;
padding:10px 20px;
}

.parceiros h2{
text-align:center;
font-size:30px;
margin-bottom:20px;
font-family:'Playfair Display', serif;
}

.parceiros-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:25px;
justify-items:center;
}

.parceiro-card{
background:#fffaf5;
padding:18px;
border-radius:12px;
text-align:center;
border:1px solid rgba(212,175,55,0.4);
box-shadow:0 6px 16px rgba(0,0,0,0.12);
transition:0.3s;
width:200px;
height:200px;
display:flex;
flex-direction:column;
justify-content:flex-start;
}

.parceiro-card:hover{
transform:translateY(-5px);
box-shadow:0 12px 25px rgba(0,0,0,0.18);
}

.parceiro-card img{
width:80px;
height:60px;
object-fit:contain;
margin:auto;
margin-bottom:10px;
}

.parceiro-card h3{
font-size:16px;
margin-bottom:5px;
color:#5a4634;
}

.parceiro-card p{
font-size:12px;
color:#6b5a48;
}

.biblioteca-sub{

font-size:14px;
color:#8a7a6a;
font-style:italic;
text-align:center;
margin-bottom:25px;

}

</style>


<div class="hero hero-home fade-in">
<div class="hero-content">
<h1>Escrever é eternizar memórias e emoções.</h1>
<a href="vendas.php" class="btn-hero">Conheça minhas obras</a>
</div>
</div>


<!-- CARDS PRINCIPAIS -->

<section class="home-sections fade-in">

<?php
$cards = $conn->query("SELECT * FROM home_cards ORDER BY id ASC");

while($card = $cards->fetch_assoc()){
?>

<div class="home-card">

<img src="uploads/<?php echo htmlspecialchars($card['imagem']); ?>">

<h2><?php echo htmlspecialchars($card['titulo']); ?></h2>

<a href="<?php echo htmlspecialchars($card['link']); ?>" class="btn-card">
Abrir
</a>

</div>

<?php } ?>

</section>


<!-- LIVRO EM DESTAQUE -->

<?php

// primeiro tenta pegar o livro marcado como destaque
$sql = "SELECT * FROM livros WHERE destaque=1 LIMIT 1";
$result = $conn->query($sql);

if($result->num_rows == 0){

// se não houver destaque, pega o último livro cadastrado
$sql = "SELECT * FROM livros ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

}

if($result->num_rows > 0){

$livro = $result->fetch_assoc();

?>

<section class="destaque-livro fade-in">

<div class="destaque-container">

<div class="destaque-capa">
<img src="assets/<?php echo htmlspecialchars($livro['imagem']); ?>">
</div>

<div class="destaque-info">

<h2>Livro em Destaque</h2>

<h3><?php echo htmlspecialchars($livro['titulo']); ?></h3>

<p>
<?php echo substr(htmlspecialchars($livro['descricao']),0,200); ?>...
</p>

<a href="livro.php?id=<?php echo $livro['id']; ?>" class="btn-card">
Ver detalhes
</a>

</div>

</div>

</section>

<?php } ?>


<!-- BIBLIOTECA -->

<section class="biblioteca-area fade-in">


<!-- AUTORAL -->

<div class="biblioteca-bloco">

<h2>Autoral (Solo)</h2>
<p class="biblioteca-sub">
Obras publicadas individualmente pela autora.
</p>

<div class="estante-livros">

<?php

$sql = "SELECT * FROM livros WHERE categoria='autoral' ORDER BY id DESC LIMIT 5";
$result = $conn->query($sql);

while($livro = $result->fetch_assoc()){
?>

<a href="livro.php?id=<?php echo $livro['id']; ?>" class="livro-estante">

<img src="assets/<?php echo htmlspecialchars($livro['imagem']); ?>">

<p><?php echo htmlspecialchars($livro['titulo']); ?></p>

</a>

<?php } ?>

</div>

<div class="ver-mais">
<a href="vendas.php">Ver mais...</a>
</div>

</div>


<!-- ORGANIZAÇÕES -->

<div class="biblioteca-bloco">

<h2>Organizações (Produção da Obra)</h2>
<p class="biblioteca-sub">
Projetos literários organizados pela autora
</p>

<div class="estante-livros">

<?php

$sql = "SELECT * FROM livros WHERE categoria='organizacao' ORDER BY id DESC LIMIT 5";
$result = $conn->query($sql);

while($livro = $result->fetch_assoc()){
?>

<a href="livro.php?id=<?php echo $livro['id']; ?>" class="livro-estante">

<img src="assets/<?php echo htmlspecialchars($livro['imagem']); ?>">

<p><?php echo htmlspecialchars($livro['titulo']); ?></p>

</a>

<?php } ?>

</div>

<div class="ver-mais">
<a href="vendas.php">Ver mais...</a>
</div>

</div>


<!-- ANTOLOGIAS -->

<div class="biblioteca-bloco">

<h2>Participações em Antologias</h2>
<p class="biblioteca-sub">
Obras coletivas com participação da autora
</p>

<div class="estante-livros">

<?php

$sql = "SELECT * FROM livros WHERE categoria='antologia' ORDER BY id DESC LIMIT 5";
$result = $conn->query($sql);

while($livro = $result->fetch_assoc()){
?>

<a href="livro.php?id=<?php echo $livro['id']; ?>" class="livro-estante">

<img src="assets/<?php echo htmlspecialchars($livro['imagem']); ?>">

<p><?php echo htmlspecialchars($livro['titulo']); ?></p>

</a>

<?php } ?>

</div>

<div class="ver-mais">
<a href="vendas.php">Ver mais...</a>
</div>

</div>

</section>


<!-- PARCEIROS -->

<section class="parceiros fade-in">

<h2>Parceiros e Colaboradores</h2>
<p class="biblioteca-sub">
Instituições e projetos culturais parceiros
</p>

<div class="parceiros-grid" id="parceiros-rotativo">

<?php include 'parceiros_rotativo.php'; ?>

</div>

<div class="ver-mais">
<a href="parceiros.php">Ver mais parceiros...</a>
</div>

</section>


<section class="frase-final fade-in">
<h2>“As palavras são o eco da alma...”</h2>
</section>


<?php include 'includes/footer.php'; ?>