<?php
require_once 'includes/db.php';

/* BUSCAR CONFIGURAÇÕES DO TOPO */

$config = $conn->query("SELECT * FROM configuracoes_site LIMIT 1");

if($config && $config->num_rows > 0){
$config = $config->fetch_assoc();
}else{

/* VALORES PADRÃO */

$config = [
"foto_autora" => "autora.png",
"nome_autora" => "Leacide Moura",
"subtitulo_autora" => "Escritora e Poeta — Onde as palavras florescem"
];

}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Leacide Moura - Escritora</title>

<!-- CSS do site -->
<link rel="stylesheet" href="css/style.css?v=2">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Allura&display=swap" rel="stylesheet">

<!-- Ícones (Font Awesome) -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<header class="site-header">

<!-- decoração -->
<div class="decoracao-direita"></div>

<div class="header-wrapper">

<div class="topo-container">

<!-- FOTO DA AUTORA -->

<div class="foto-topo">

<img src="uploads/<?php echo htmlspecialchars($config['foto_autora']); ?>"
alt="<?php echo htmlspecialchars($config['nome_autora']); ?>">

</div>

<!-- TÍTULO -->

<div class="titulo-topo">

<h1>
<?php echo htmlspecialchars($config['nome_autora']); ?>
</h1>

<p class="subtitulo">
<?php echo htmlspecialchars($config['subtitulo_autora']); ?>
</p>

<!-- MENU -->

<nav class="menu-topo">

<a href="index.php">Início</a>

<a href="sobre.php">Sobre a Autora</a>

<a href="vendas.php">Livros</a>

<a href="blog.php">Blog</a>

<a href="#">Coletâneas</a>

<a href="#">Agenda</a>

<a href="contato.php">Contato</a>

</nav>

</div>

</div>

</div>

</header>