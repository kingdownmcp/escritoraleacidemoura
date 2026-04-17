<?php
session_start();
require_once '../includes/conexao.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: posts.php");
    exit;
}

$id = intval($_GET['id']);

$result = $conn->query("SELECT * FROM posts WHERE id=$id");

if ($result->num_rows == 0) {
    echo "Post não encontrado.";
    exit;
}

$post = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = $_POST['titulo'];
    $conteudo = $_POST['conteudo'];
    $categoria = $_POST['categoria'];
    $tags = $_POST['tags'];
    $autor = $_POST['autor'];

    $imagemNome = $post['imagem'];

    /* upload nova imagem */

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {

        $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));

        $permitidas = ['jpg','jpeg','png','webp'];

        if(in_array($ext,$permitidas)){

            $imagemNome = uniqid().".".$ext;

            move_uploaded_file(
                $_FILES['imagem']['tmp_name'],
                "../uploads/".$imagemNome
            );

        }

    }

    /* destaque */

    $destaque = isset($_POST['destaque']) ? 1 : 0;

    /* atualizar */

    $stmt = $conn->prepare("
        UPDATE posts 
        SET titulo=?, conteudo=?, imagem=?, categoria=?, tags=?, autor=?, destaque=? 
        WHERE id=?
    ");

    $stmt->bind_param(
        "ssssssii",
        $titulo,
        $conteudo,
        $imagemNome,
        $categoria,
        $tags,
        $autor,
        $destaque,
        $id
    );

    $stmt->execute();

    header("Location: posts.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Editar Post</title>

<link rel="stylesheet" href="includes/admin_style.css">

<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

<style>

body{
font-family:Arial;
background:#f4f6f9;
margin:0;
}

.container{
max-width:900px;
margin:auto;
padding:40px;
}

.card{
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

input, textarea, select{
width:100%;
padding:12px;
margin-bottom:15px;
border-radius:6px;
border:1px solid #ddd;
font-size:15px;
}

button{
background:#0284c7;
border:none;
padding:12px 20px;
color:white;
border-radius:6px;
font-size:15px;
cursor:pointer;
}

button:hover{
background:#0369a1;
}

img{
max-width:200px;
margin-bottom:15px;
border-radius:6px;
}

.checkbox{
margin-top:10px;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h1>Editar Post</h1>

<form method="POST" enctype="multipart/form-data">

<label>Título</label>

<input name="titulo"
value="<?php echo htmlspecialchars($post['titulo']); ?>"
required>


<label>Autor</label>

<input name="autor"
value="<?php echo htmlspecialchars($post['autor'] ?? 'Leacide Moura'); ?>">


<label>Categoria</label>

<select name="categoria">

<option value="">Selecione</option>

<option value="Poesia" <?php if($post['categoria']=="Poesia") echo "selected"; ?>>Poesia</option>

<option value="Literatura" <?php if($post['categoria']=="Literatura") echo "selected"; ?>>Literatura</option>

<option value="Crônicas" <?php if($post['categoria']=="Crônicas") echo "selected"; ?>>Crônicas</option>

<option value="Eventos" <?php if($post['categoria']=="Eventos") echo "selected"; ?>>Eventos</option>

<option value="Entrevistas" <?php if($post['categoria']=="Entrevistas") echo "selected"; ?>>Entrevistas</option>

</select>


<label>Tags (separadas por vírgula)</label>

<input name="tags"
value="<?php echo htmlspecialchars($post['tags']); ?>">


<label>Conteúdo</label>

<textarea name="conteudo" id="editor">

<?php echo htmlspecialchars($post['conteudo']); ?>

</textarea>


<label>Imagem atual</label><br>

<?php if($post['imagem']){ ?>

<img src="../uploads/<?php echo $post['imagem']; ?>">

<?php } ?>


<br><br>

<label>Trocar imagem</label>

<input type="file" name="imagem">


<label class="checkbox">

<input type="checkbox" name="destaque" value="1"

<?php if($post['destaque']==1) echo "checked"; ?>>

 Destacar post

</label>


<br>

<button type="submit">

Salvar Alterações

</button>

</form>

</div>

</div>

<script>

CKEDITOR.replace('editor',{
height:320
});

</script>

</body>
</html>