<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
header("Location: login.php");
exit;
}

$id=$_GET['id'];

$parceiro=$conn->query("SELECT * FROM parceiros WHERE id=$id")->fetch_assoc();

if($_SERVER['REQUEST_METHOD']=='POST'){

$nome=$_POST['nome'];
$descricao=$_POST['descricao'];
$link=$_POST['link'];
$destaque=isset($_POST['destaque'])?1:0;

$imagem=$parceiro['imagem'];

if($_FILES['imagem']['name']){

$ext=pathinfo($_FILES['imagem']['name'],PATHINFO_EXTENSION);

$imagem=uniqid().".".$ext;

move_uploaded_file(
$_FILES['imagem']['tmp_name'],
"../uploads/".$imagem
);

}

$stmt=$conn->prepare("
UPDATE parceiros
SET nome=?,descricao=?,imagem=?,link=?,destaque=?
WHERE id=?
");

$stmt->bind_param("ssssii",$nome,$descricao,$imagem,$link,$destaque,$id);

$stmt->execute();

header("Location: parceiros.php");
exit;
}
?>

<!DOCTYPE html>
<html>

<head>
<title>Editar Parceiro</title>
</head>

<body>

<h1>Editar Parceiro</h1>

<form method="POST" enctype="multipart/form-data">

<input name="nome" value="<?php echo $parceiro['nome']; ?>">

<textarea name="descricao"><?php echo $parceiro['descricao']; ?></textarea>

<input name="link" value="<?php echo $parceiro['link']; ?>">

<input type="file" name="imagem">

<label>
<input type="checkbox" name="destaque" <?php if($parceiro['destaque']) echo "checked"; ?>>
 Destaque
</label>

<br><br>

<button>Salvar</button>

</form>

</body>
</html>