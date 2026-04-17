<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

/* TOTAL DE LIVROS */
$livros = $conn->query("SELECT COUNT(*) as total FROM livros")->fetch_assoc();

/* TOTAL DE POSTS */
$posts = $conn->query("SELECT COUNT(*) as total FROM posts")->fetch_assoc();

/* TOTAL DE VENDAS */
$vendas = $conn->query("SELECT COUNT(*) as total FROM vendas")->fetch_assoc();

/* TOTAL DE PARCEIROS */

$parceiros_total = 0;

$check = $conn->query("SHOW TABLES LIKE 'parceiros'");

if($check->num_rows > 0){
$parceiros = $conn->query("SELECT COUNT(*) as total FROM parceiros")->fetch_assoc();
$parceiros_total = $parceiros['total'];
}

/* VALOR TOTAL */

$valor = $conn->query("SELECT SUM(valor) as total FROM vendas WHERE status='pago'")->fetch_assoc();

/* LIVRO MAIS VENDIDO */

$mais_vendido = $conn->query("
SELECT livros.titulo, COUNT(vendas.id) as total
FROM vendas
JOIN livros ON livros.id = vendas.livro_id
GROUP BY vendas.livro_id
ORDER BY total DESC
LIMIT 1
");

$livro_top = $mais_vendido->fetch_assoc();

/* GRAFICO */

$grafico = $conn->query("
SELECT DATE(data_venda) as data, COUNT(*) as total
FROM vendas
GROUP BY DATE(data_venda)
ORDER BY DATE(data_venda) ASC
");

$datas=[];
$totais=[];

while($row=$grafico->fetch_assoc()){
$datas[]=$row['data'];
$totais[]=$row['total'];
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Painel Administrativo</title>

<link rel="stylesheet" href="includes/admin_style.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main" id="main">

<div class="header">

<div class="toggle-menu" onclick="toggleSidebar()">☰</div>

<h2>Painel da Autora</h2>

</div>

<div class="content">

<h1>Bem-vindo, <?php echo htmlspecialchars($_SESSION['admin']); ?> 👋</h1>

<p>Gerencie o site da escritora Leacide Moura.</p>

<div class="cards">

<div class="card">
<h3>📚 Total de Livros</h3>
<p><?php echo $livros['total']; ?></p>
</div>

<div class="card">
<h3>📝 Total de Posts</h3>
<p><?php echo $posts['total']; ?></p>
</div>

<div class="card">
<h3>💰 Total de Vendas</h3>
<p><?php echo $vendas['total']; ?></p>
</div>

<div class="card">
<h3>🤝 Parceiros</h3>
<p><?php echo $parceiros_total; ?></p>
</div>

<div class="card">
<h3>💵 Valor Total</h3>
<p>R$ <?php echo number_format($valor['total'] ?? 0,2,",","."); ?></p>
</div>

<div class="card">
<h3>🔥 Livro mais vendido</h3>
<p>
<?php
if($livro_top){
echo htmlspecialchars($livro_top['titulo']);
}else{
echo "Nenhuma venda ainda";
}
?>
</p>
</div>

</div>

<div class="grafico">

<h2>📈 Vendas por dia</h2>

<canvas id="graficoVendas"></canvas>

</div>

</div>

</div>

<script>

/* GRAFICO */

const ctx=document.getElementById('graficoVendas');

new Chart(ctx,{
type:'line',
data:{
labels:<?php echo json_encode($datas); ?>,
datasets:[{
label:'Vendas',
data:<?php echo json_encode($totais); ?>,
borderColor:'#0284c7',
backgroundColor:'rgba(2,132,199,0.15)',
borderWidth:3,
fill:true,
tension:0.4
}]
},
options:{
responsive:true,
plugins:{
legend:{display:true}
},
scales:{
y:{beginAtZero:true}
}
}
});


/* SIDEBAR RECOLHIVEL */

function toggleSidebar(){

const sidebar = document.getElementById("sidebar");
const main = document.getElementById("main");

sidebar.classList.toggle("collapsed");
main.classList.toggle("collapsed");

}

</script>

</body>
</html>