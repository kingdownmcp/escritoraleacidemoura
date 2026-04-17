<?php
session_start();
require_once '../includes/conexao.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

$comentarios = $conn->query("
SELECT comentarios.*, posts.titulo
FROM comentarios
LEFT JOIN posts ON posts.id = comentarios.post_id
ORDER BY data_comentario DESC
");
?>

<h1>Comentários</h1>

<table border="1" cellpadding="10">

<tr>
<th>Autor</th>
<th>Comentário</th>
<th>Post</th>
<th>Status</th>
<th>Ações</th>
</tr>

<?php while($c = $comentarios->fetch_assoc()): ?>

<tr>

<td><?php echo htmlspecialchars($c['nome']); ?></td>

<td><?php echo htmlspecialchars($c['comentario']); ?></td>

<td><?php echo htmlspecialchars($c['titulo']); ?></td>

<td>

<?php

if($c['status']==0){
echo "Pendente";
}else{
echo "Aprovado";
}

?>

</td>

<td>

<?php if($c['status']==0): ?>

<a href="aprovar_comentario.php?id=<?php echo $c['id']; ?>">
Aprovar
</a>

<?php endif; ?>

<a href="excluir_comentario.php?id=<?php echo $c['id']; ?>">
Excluir
</a>

</td>

</tr>

<?php endwhile; ?>

</table>