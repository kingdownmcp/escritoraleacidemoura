<?php

if(!isset($_GET['arquivo'])){
echo "Livro não encontrado";
exit;
}

$arquivo = $_GET['arquivo'];

$caminho = "ebooks/".$arquivo;

if(!file_exists($caminho)){
echo "Arquivo não encontrado.";
exit;
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Leitor de Livro</title>

<style>

body{
margin:0;
font-family:Georgia;
background:#1e1e1e;
color:white;
display:flex;
flex-direction:column;
height:100vh;
}

.topo{

background:#111;
padding:15px 30px;
display:flex;
justify-content:space-between;
align-items:center;

}

.topo a{

color:white;
text-decoration:none;

}

.leitor{

flex:1;
display:flex;
justify-content:center;
align-items:center;

}

iframe{

width:80%;
height:90%;
border:none;
background:white;

}

</style>

</head>

<body>

<div class="topo">

<a href="vendas.php">← Voltar</a>

<h2>Leitor de Livro</h2>

</div>

<div class="leitor">

<iframe src="<?php echo $caminho; ?>"></iframe>

</div>

</body>

</html>