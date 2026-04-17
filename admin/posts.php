<?php
session_start();
require_once '../includes/conexao.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

/* PARAMETROS */

$buscar = $_GET['buscar'] ?? '';
$filtro = $_GET['filtro'] ?? 'todos';

/* BASE QUERY */

$base_sql = "
SELECT posts.*,
(SELECT COUNT(*) FROM comentarios WHERE comentarios.post_id = posts.id) AS total_comentarios
FROM posts
";

/* WHERE */

$where = [];
$params = [];
$types = "";

if ($buscar) {
$where[] = "titulo LIKE ?";
$params[] = "%$buscar%";
$types .= "s";
}

if ($filtro == "destaque") {
$where[] = "destaque = 1";
}

/* ORDER */

$order = "ORDER BY data_publicacao DESC";

if ($filtro == "visualizados") {
$order = "ORDER BY visualizacoes DESC";
}

if ($filtro == "comentados") {
$order = "ORDER BY total_comentarios DESC";
}

/* FINAL SQL */

$sql = $base_sql;

if ($where) {
$sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " $order";

/* EXECUÇÃO */

$stmt = $conn->prepare($sql);

if ($params) {
$stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

/* ESTATÍSTICAS */

$total_posts = $conn->query("SELECT COUNT(*) as total FROM posts")->fetch_assoc()['total'];

$total_visualizacoes = $conn->query("SELECT SUM(visualizacoes) as total FROM posts")->fetch_assoc()['total'] ?? 0;

$total_comentarios = 0;
$check = $conn->query("SHOW TABLES LIKE 'comentarios'");
if($check->num_rows > 0){
$total_comentarios = $conn->query("SELECT COUNT(*) as total FROM comentarios")->fetch_assoc()['total'];
}

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<title>Gerenciar Blog</title>

<link rel="stylesheet" href="includes/admin_style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* TOP STATS */

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;
margin-bottom:30px;
}

.stat-card{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.stat-card h3{
font-size:13px;
color:#64748b;
margin-bottom:6px;
}

.stat-card p{
font-size:24px;
font-weight:bold;
}

/* FILTROS */

.filtros{
margin-bottom:20px;
display:flex;
gap:10px;
flex-wrap:wrap;
}

.filtro-btn{
padding:6px 10px;
border-radius:6px;
background:#e2e8f0;
text-decoration:none;
font-size:13px;
color:#111;
}

.filtro-btn.active{
background:#0284c7;
color:white;
}

/* BUSCA */

.search-box{
margin-bottom:20px;
}

.search-box input{
padding:10px;
width:260px;
border-radius:6px;
border:1px solid #ddd;
}

/* TABELA */

.table-posts{
width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
border-radius:10px;
overflow:hidden;
}

.table-posts th{
background:#0f172a;
color:white;
padding:12px;
font-size:14px;
}

.table-posts td{
padding:12px;
border-bottom:1px solid #eee;
}

.table-posts tr:hover{
background:#f8fafc;
}

.badge{
padding:4px 8px;
border-radius:6px;
font-size:12px;
background:#e2e8f0;
}

.badge-destaque{
color:#eab308;
font-size:18px;
}

.actions{
display:flex;
gap:6px;
}

.btn{
padding:6px 10px;
border-radius:6px;
font-size:13px;
text-decoration:none;
color:white;
}

.btn-blue{background:#0284c7;}
.btn-red{background:#ef4444;}
.btn-green{background:#16a34a;}

</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">

<?php include 'includes/header_admin.php'; ?>

<div class="content">

<h1>Posts do Blog</h1>

<!-- ESTATÍSTICAS -->

<div class="stats">

<div class="stat-card">
<h3>Total de Posts</h3>
<p><?php echo $total_posts; ?></p>
</div>

<div class="stat-card">
<h3>Total de Comentários</h3>
<p><?php echo $total_comentarios; ?></p>
</div>

<div class="stat-card">
<h3>Total de Visualizações</h3>
<p><?php echo $total_visualizacoes; ?></p>
</div>

</div>

<a href="novo_post.php" class="btn btn-green">
<i class="fa fa-plus"></i> Novo Post
</a>

<br><br>

<!-- FILTROS -->

<div class="filtros">

<a class="filtro-btn <?php if($filtro=='todos') echo 'active'; ?>" href="posts.php">Todos</a>

<a class="filtro-btn <?php if($filtro=='destaque') echo 'active'; ?>" href="posts.php?filtro=destaque">Destaque</a>

<a class="filtro-btn <?php if($filtro=='visualizados') echo 'active'; ?>" href="posts.php?filtro=visualizados">Mais visualizados</a>

<a class="filtro-btn <?php if($filtro=='comentados') echo 'active'; ?>" href="posts.php?filtro=comentados">Mais comentados</a>

</div>

<!-- BUSCA -->

<div class="search-box">

<form method="GET">

<input type="text"
name="buscar"
placeholder="Buscar posts..."
value="<?php echo htmlspecialchars($buscar); ?>">

<button class="btn btn-blue">
<i class="fa fa-search"></i>
Buscar
</button>

</form>

</div>

<table class="table-posts">

<tr>
<th>ID</th>
<th>Título</th>
<th>Autor</th>
<th>Categoria</th>
<th>Comentários</th>
<th>Visualizações</th>
<th>Destaque</th>
<th>Data</th>
<th>Ações</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><b><?php echo htmlspecialchars($row['titulo']); ?></b></td>

<td><?php echo htmlspecialchars($row['autor'] ?? 'Leacide Moura'); ?></td>

<td><span class="badge"><?php echo htmlspecialchars($row['categoria'] ?? '-'); ?></span></td>

<td><i class="fa fa-comment"></i> <?php echo $row['total_comentarios']; ?></td>

<td><i class="fa fa-eye"></i> <?php echo $row['visualizacoes']; ?></td>

<td style="text-align:center;">

<a href="toggle_destaque_post.php?id=<?php echo $row['id']; ?>">

<?php if($row['destaque']==1): ?>

<i class="fa fa-star" style="color:#f4b400;font-size:18px;"></i>

<?php else: ?>

<i class="fa fa-star" style="color:#cbd5e1;font-size:18px;"></i>

<?php endif; ?>

</a>

</td>

<td><?php echo date("d/m/Y", strtotime($row['data_publicacao'])); ?></td>

<td>

<div class="actions">

<a class="btn btn-blue" href="editar_post.php?id=<?php echo $row['id']; ?>">
<i class="fa fa-pen"></i>
</a>

<a class="btn btn-red"
href="excluir_post.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Excluir este post?')">
<i class="fa fa-trash"></i>
</a>

<a class="btn btn-green"
href="../post.php?id=<?php echo $row['id']; ?>"
target="_blank">
<i class="fa fa-eye"></i>
</a>

</div>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

</body>
</html>