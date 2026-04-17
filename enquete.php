<?php
include 'includes/header.php';
include 'includes/db.php';

$id = $_GET['id'] ?? 0;

/* BUSCAR ENQUETE */

$enquete = $conn->query("
SELECT * FROM enquetes WHERE id=$id
")->fetch_assoc();

if(!$enquete){
die("Enquete não encontrada");
}

/* BUSCAR PERGUNTAS */

$perguntas = $conn->query("
SELECT * FROM perguntas WHERE enquete_id=$id
");

?>

<style>

.enquete-container{
max-width:800px;
margin:50px auto;
background:white;
padding:40px;
border-radius:16px;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.enquete-container h1{
font-family:'Playfair Display', serif;
color:#5a4634;
margin-bottom:10px;
}

.enquete-container p{
color:#666;
margin-bottom:25px;
}

.pergunta-box{
margin-bottom:25px;
padding:20px;
border-radius:12px;
background:#f9f6f2;
}

.pergunta-box p{
font-weight:bold;
margin-bottom:10px;
}

.pergunta-box label{
display:block;
margin-bottom:6px;
cursor:pointer;
}

textarea{
width:100%;
padding:10px;
border-radius:8px;
border:1px solid #ddd;
}

/* BOTÕES */

.btn-area{
margin-top:20px;
display:flex;
gap:10px;
flex-wrap:wrap;
}

.btn-enviar{
padding:12px 25px;
background:#8b4a3a;
color:white;
border:none;
border-radius:25px;
cursor:pointer;
font-size:15px;
transition:0.3s;
}

.btn-enviar:hover{
background:#6e372b;
transform:translateY(-2px);
}

.btn-secundario{
padding:12px 25px;
background:#e5e5e5;
color:#333;
border-radius:25px;
text-decoration:none;
font-size:15px;
transition:0.3s;
}

.btn-secundario:hover{
background:#d4d4d4;
}

</style>

<div class="enquete-container">

<h1><?php echo htmlspecialchars($enquete['titulo']); ?></h1>

<p><?php echo htmlspecialchars($enquete['descricao']); ?></p>

<form action="salvar_resposta.php" method="POST">

<input type="hidden" name="enquete_id" value="<?php echo $id; ?>">

<?php while($p = $perguntas->fetch_assoc()): ?>

<div class="pergunta-box">

<p><?php echo htmlspecialchars($p['pergunta']); ?></p>

<?php

$opcoes = $conn->query("
SELECT * FROM opcoes WHERE pergunta_id=".$p['id']
);

if($p['tipo'] == "radio"){

while($o = $opcoes->fetch_assoc()){
echo "<label><input type='radio' name='p".$p['id']."' value='".$o['texto']."'> ".$o['texto']."</label>";
}

}elseif($p['tipo'] == "checkbox"){

while($o = $opcoes->fetch_assoc()){
echo "<label><input type='checkbox' name='p".$p['id']."[]' value='".$o['texto']."'> ".$o['texto']."</label>";
}

}elseif($p['tipo'] == "texto"){

echo "<textarea name='p".$p['id']."' rows='3'></textarea>";

}elseif($p['tipo'] == "escala"){

for($i=1;$i<=5;$i++){
echo "<label><input type='radio' name='p".$p['id']."' value='$i'> $i ⭐</label>";
}

}

?>

</div>

<?php endwhile; ?>

<div class="btn-area">

<button type="submit" class="btn-enviar">
Enviar respostas
</button>

<a href="resultado_enquete.php?id=<?php echo $id; ?>" class="btn-secundario">
Ver resultados
</a>

</div>

</form>

</div>

<?php include 'includes/footer.php'; ?>