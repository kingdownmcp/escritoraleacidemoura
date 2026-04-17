<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>

<div class="hero hero-vendas">
    <div class="hero-content">
        <h1>Biblioteca de Leacide Moura</h1>
        <p class="sub-hero">Explore as obras e encontre sua próxima leitura.</p>
    </div>
</div>

<!-- BUSCA -->

<section class="busca-livros">

<input type="text" id="buscarLivro" placeholder="Buscar livro...">

</section>


<!-- CATEGORIAS -->

<section class="categorias">

<button onclick="filtrarCategoria('todos')">Todos</button>
<button onclick="filtrarCategoria('Poesias')">Poesias</button>
<button onclick="filtrarCategoria('Romance')">Romance</button>
<button onclick="filtrarCategoria('Crônicas')">Crônicas</button>

</section>


<!-- CATÁLOGO -->

<section class="vendas-section">

<?php

$sql = "SELECT * FROM livros ORDER BY id DESC";
$result = $conn->query($sql);

if($result->num_rows > 0){

while($livro = $result->fetch_assoc()){

?>

<div class="produto-card" data-categoria="<?php echo $livro['categoria']; ?>">

<!-- ETIQUETA TIPO DO LIVRO -->

<?php if(isset($livro['tipo']) && $livro['tipo'] == 'ebook'): ?>

<div class="etiqueta-ebook">EBOOK</div>

<?php elseif(isset($livro['tipo']) && $livro['tipo'] == 'fisico'): ?>

<div class="etiqueta-fisico">FÍSICO</div>

<?php endif; ?>


<img src="assets/<?php echo $livro['imagem']; ?>" alt="<?php echo $livro['titulo']; ?>">

<h2><?php echo $livro['titulo']; ?></h2>

<p class="descricao">

<?php echo substr($livro['descricao'],0,120); ?>...

</p>

<p class="preco">

R$ <?php echo number_format($livro['preco'],2,",","."); ?>

</p>

<a href="livro.php?id=<?php echo $livro['id']; ?>" class="btn-card">

Ver detalhes

</a>

</div>

<?php

}

}else{

echo "<p style='text-align:center;'>Nenhum livro disponível no momento.</p>";

}

?>

</section>


<section class="frase-final">

<h2>“Cada livro é um convite para sentir.”</h2>

</section>


<script>

/* BUSCA DE LIVRO */

const busca = document.getElementById("buscarLivro")

busca.addEventListener("keyup", function(){

let filtro = busca.value.toLowerCase()

let livros = document.querySelectorAll(".produto-card")

livros.forEach(livro => {

let titulo = livro.querySelector("h2").innerText.toLowerCase()

if(titulo.includes(filtro)){

livro.style.display = "block"

}else{

livro.style.display = "none"

}

})

})


/* FILTRO POR CATEGORIA */

function filtrarCategoria(cat){

let livros = document.querySelectorAll(".produto-card")

livros.forEach(livro => {

if(cat === "todos"){

livro.style.display = "block"

}else{

if(livro.dataset.categoria === cat){

livro.style.display = "block"

}else{

livro.style.display = "none"

}

}

})

}

</script>


<?php include 'includes/footer.php'; ?>