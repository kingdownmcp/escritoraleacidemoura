<?php
$pageTitle = "Sobre - Leacide Moura";
include("includes/header.php");
?>

<section class="pagina sobre-autora">

<div class="container sobre-container">

<div class="sobre-foto">

<img src="assets/autora.png" alt="Leacide Moura">

</div>


<div class="sobre-texto">

<h2>Sobre a Autora</h2>

<p>
Leacide Moura é escritora dedicada à arte de contar histórias que despertam emoções profundas.
Sua trajetória literária é marcada pela sensibilidade, criatividade e compromisso com a palavra.
</p>

<p>
Ao longo dos anos, desenvolveu obras que dialogam com temas humanos universais,
inspirando leitores de diferentes gerações.
</p>

<p>
Seus textos exploram sentimentos, memórias e reflexões sobre a vida,
conectando leitores por meio da poesia e da narrativa sensível.
</p>

<div class="assinatura">
Leacide Moura
</div>

</div>

</div>

</section>


<!-- FRASE DA AUTORA -->

<section class="frase-autora">

<div class="container">

<p>
“Escrever é dar voz às emoções que vivem em silêncio.”
</p>

</div>

</section>


<!-- LIVROS DA AUTORA -->

<section class="livros-autora">

<div class="container">

<h2>Obras da Autora</h2>

<div class="livros-grid">

<?php

include("includes/db.php");

$sql = "SELECT * FROM livros ORDER BY id DESC LIMIT 3";
$result = $conn->query($sql);

while($livro = $result->fetch_assoc()){

?>

<a href="livro.php?id=<?php echo $livro['id']; ?>" class="livro-card">

<img src="assets/<?php echo $livro['imagem']; ?>">

<h3><?php echo $livro['titulo']; ?></h3>

</a>

<?php } ?>

</div>

</div>

</section>


<?php include("includes/footer.php"); ?>