<?php
include 'includes/header.php';
include 'includes/db.php';

$id = $_GET['id'] ?? 0;

/* BUSCAR LIVRO */

$stmt = $conn->prepare("SELECT * FROM livros WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();
$livro = $result->fetch_assoc();

if(!$livro){
echo "<p style='text-align:center;margin:50px;'>Livro não encontrado.</p>";
include 'includes/footer.php';
exit;
}
?>

<div class="pagina-livro">

<div class="livro-container">

<!-- CAPA -->

<div class="livro-capa">

<img src="assets/<?php echo htmlspecialchars($livro['imagem']); ?>" 
alt="<?php echo htmlspecialchars($livro['titulo']); ?>">

</div>


<!-- INFORMAÇÕES -->

<div class="livro-info">

<h1><?php echo htmlspecialchars($livro['titulo']); ?></h1>

<p class="livro-preco">

R$ <?php echo number_format($livro['preco'],2,",","."); ?>

</p>

<div class="avaliacao">

<span class="estrelas">★★★★★</span>

<span class="nota">4.8 (124 avaliações)</span>

</div>

<!-- DADOS BIBLIOGRÁFICOS -->

<div class="livro-detalhes">

<?php if(!empty($livro['autor'])){ ?>
<p><strong>Autor:</strong> <?php echo htmlspecialchars($livro['autor']); ?></p>
<?php } ?>

<?php if(!empty($livro['ano'])){ ?>
<p><strong>Ano:</strong> <?php echo htmlspecialchars($livro['ano']); ?></p>
<?php } ?>

<?php if(!empty($livro['edicao'])){ ?>
<p><strong>Edição:</strong> <?php echo htmlspecialchars($livro['edicao']); ?></p>
<?php } ?>

<?php if(!empty($livro['isbn'])){ ?>
<p><strong>ISBN:</strong> <?php echo htmlspecialchars($livro['isbn']); ?></p>
<?php } ?>

<?php if(!empty($livro['paginas'])){ ?>
<p><strong>Páginas:</strong> <?php echo htmlspecialchars($livro['paginas']); ?></p>
<?php } ?>

</div>


<!-- DESCRIÇÃO -->

<div class="sobre-livro">

<h2>Sobre o livro</h2>

<p>
<?php echo nl2br(htmlspecialchars($livro['descricao'])); ?>
</p>

</div>


<!-- BOTÕES -->

<div class="livro-botoes">

<?php if($livro['tipo'] == "fisico"){ ?>

<a href="https://wa.me/5596999999999?text=Olá, tenho interesse no livro <?php echo urlencode($livro['titulo']); ?>" 
target="_blank"
class="btn-card">

Comprar via WhatsApp

</a>

<?php } ?>


<?php if($livro['tipo'] == "ebook"){ ?>

<a href="comprar.php?id=<?php echo $livro['id']; ?>" class="btn-card">

Comprar eBook

</a>

<a href="leitor.php?arquivo=<?php echo $livro['arquivo_ebook']; ?>" class="btn-card">

Ler eBook

</a>

<?php } ?>


<?php if($livro['tipo'] == "ambos"){ ?>

<a href="https://wa.me/5596999999999?text=Olá, tenho interesse no livro físico <?php echo urlencode($livro['titulo']); ?>" 
target="_blank"
class="btn-card">

Comprar livro físico

</a>

<a href="comprar.php?id=<?php echo $livro['id']; ?>" class="btn-card">

Comprar eBook

</a>

<?php } ?>
</div>

</div>

</div>

<!-- OUTROS LIVROS DA AUTORA -->

<?php

$autor = $livro['autor'];

$outros = $conn->prepare("SELECT * FROM livros WHERE autor=? AND id!=? LIMIT 10");

$outros->bind_param("si",$autor,$id);

$outros->execute();

$resultado = $outros->get_result();

?>

<div class="outros-livros">

<h2>Outros livros da autora</h2>

<div class="outros-scroll">

<?php while($l=$resultado->fetch_assoc()){ ?>

<a href="livro.php?id=<?php echo $l['id']; ?>" class="livro-mini">

<img src="assets/<?php echo $l['imagem']; ?>">

<p><?php echo $l['titulo']; ?></p>

</a>

<?php } ?>

</div>

</div>

<?php include 'includes/footer.php'; ?>