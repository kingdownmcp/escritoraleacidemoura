<?php
include 'includes/db.php';

/* pega parceiros destaque primeiro */
$parceiros = $conn->query("
SELECT * FROM parceiros 
ORDER BY destaque DESC, id DESC
");

/* transforma em array */
$lista = [];

while($p = $parceiros->fetch_assoc()){
    $lista[] = $p;
}

/* embaralha levemente (menos repetição visual) */
shuffle($lista);

/* pega apenas 4 */
$lista = array_slice($lista, 0, 4);

foreach($lista as $p){
?>

<a href="<?php echo htmlspecialchars($p['link']); ?>" target="_blank" style="text-decoration:none;">

<div class="parceiro-card">

<img src="uploads/<?php echo htmlspecialchars($p['imagem']); ?>">

<h3><?php echo htmlspecialchars($p['nome']); ?></h3>

<p>
<?php
$descricao = htmlspecialchars($p['descricao']);

if(strlen($descricao) > 80){
echo substr($descricao,0,80) . "...";
}else{
echo $descricao;
}
?>
</p>

</div>

</a>

<?php } ?>