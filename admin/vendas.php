<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$sql = "
SELECT vendas.id,
       vendas.email_cliente,
       vendas.valor,
       vendas.status,
       vendas.data_venda,
       livros.titulo
FROM vendas
JOIN livros ON vendas.livro_id = livros.id
ORDER BY vendas.data_venda DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Vendas</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
margin:0;
}

.container{
padding:40px;
}

table{
width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

th, td{
padding:12px;
border-bottom:1px solid #ddd;
text-align:left;
}

th{
background:#1e293b;
color:white;
}

.status-pago{
color:green;
font-weight:bold;
}

.status-pendente{
color:orange;
font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<h1>Vendas de Ebooks</h1>

<table>

<tr>
<th>ID</th>
<th>Livro</th>
<th>Email do Cliente</th>
<th>Valor</th>
<th>Status</th>
<th>Data</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['titulo'] ?></td>

<td><?= $row['email_cliente'] ?></td>

<td>R$ <?= number_format($row['valor'],2,",",".") ?></td>

<td class="status-<?= $row['status'] ?>">
<?= $row['status'] ?>
</td>

<td><?= $row['data_venda'] ?></td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>