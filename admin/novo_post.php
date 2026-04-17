<?php
session_start();
require_once '../includes/conexao.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = trim($_POST['titulo']);
    $conteudo = $_POST['conteudo'];
    $categoria = $_POST['categoria'];
    $tags = $_POST['tags'];
    $autor = "Leacide Moura";

    /* NOVO - SEO */

    $seo_titulo = $_POST['seo_titulo'] ?? "";
    $seo_descricao = $_POST['seo_descricao'] ?? "";

    $imagemNome = null;

    /* upload da imagem */

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {

        $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));

        $permitidas = ['jpg','jpeg','png','webp'];

        if(in_array($ext,$permitidas)){

            $imagemNome = uniqid() . "." . $ext;

            move_uploaded_file(
                $_FILES['imagem']['tmp_name'],
                "../uploads/" . $imagemNome
            );
        }
    }

    /* destaque */

    $destaque = isset($_POST['destaque']) ? 1 : 0;

    /* salvar */

    $stmt = $conn->prepare("
        INSERT INTO posts 
        (titulo, conteudo, imagem, destaque, categoria, tags, autor, seo_titulo, seo_descricao, data_publicacao) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt->bind_param(
        "sssisssss",
        $titulo,
        $conteudo,
        $imagemNome,
        $destaque,
        $categoria,
        $tags,
        $autor,
        $seo_titulo,
        $seo_descricao
    );

    $stmt->execute();

    header("Location: posts.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Novo Post</title>

<link rel="stylesheet" href="includes/admin_style.css">

<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

<style>

body{
margin:0;
font-family:Arial;
background:#f1f5f9;
}

/* SIDEBAR */

.sidebar{
position:fixed;
left:0;
top:0;
width:250px;
height:100vh;
background:#0f172a;
color:white;
padding:30px 20px;
}

.sidebar h2{
margin-bottom:40px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:10px;
border-radius:6px;
margin-bottom:5px;
}

.sidebar a:hover{
background:#1e293b;
}

/* MAIN */

.main{
margin-left:250px;
min-height:100vh;
}

/* HEADER */

.header{
background:white;
padding:20px 40px;
box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

.content{
padding:40px;
}

/* CARD */

.card{
background:white;
padding:35px;
border-radius:14px;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
max-width:900px;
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
background:#22c55e;
border:none;
padding:12px 20px;
color:white;
border-radius:6px;
font-size:15px;
cursor:pointer;
}

button:hover{
background:#16a34a;
}

.preview img{
max-width:220px;
border-radius:8px;
box-shadow:0 8px 20px rgba(0,0,0,0.2);
margin-top:10px;
}

/* BOTÕES */

.botoes{
margin-top:20px;
}

.btn-view{

display:inline-block;

padding:10px 18px;

background:#0284c7;

color:white;

border-radius:6px;

text-decoration:none;

margin-left:10px;

}

.btn-view:hover{
background:#0369a1;
}

/* SEO BOX */

.seo-box{
margin-top:25px;
padding:20px;
background:#f8fafc;
border-radius:10px;
border:1px solid #e2e8f0;
}

.seo-box h3{
margin-bottom:10px;
}

</style>

</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main">

<div class="header">
<h2>Novo Post</h2>
</div>

<div class="content">

<div class="card">

<h1>✍️ Novo Post do Blog</h1>

<p style="color:#666;">
Escreva uma nova poesia ou texto para o blog literário.
</p>

<form method="POST" enctype="multipart/form-data">

<label>Título</label>
<input name="titulo" required placeholder="Digite o título da poesia">

<label>Categoria</label>

<select name="categoria">

<option value="">Selecione uma categoria</option>

<option value="Poesia">Poesia</option>
<option value="Literatura">Literatura</option>
<option value="Crônicas">Crônicas</option>
<option value="Eventos">Eventos</option>
<option value="Entrevistas">Entrevistas</option>

</select>

<label>Tags (separadas por vírgula)</label>

<input name="tags" placeholder="ex: poesia,amor,vida,macapá">

<label>Conteúdo</label>

<textarea name="conteudo" id="editor"></textarea>

<label>Imagem (opcional)</label>

<input type="file" name="imagem" accept="image/*" onchange="previewImagem(event)">

<label style="display:block;margin-top:15px;">

<input type="checkbox" name="destaque" value="1">

 Destacar como "Poesia da Semana"

</label>

<div class="preview" id="preview"></div>

<!-- NOVO BLOCO SEO -->

<div class="seo-box">

<h3>SEO para Google</h3>

<label>Título SEO</label>
<input name="seo_titulo" placeholder="Título que aparecerá no Google">

<label>Descrição SEO</label>
<textarea name="seo_descricao" placeholder="Resumo que aparecerá no Google"></textarea>

</div>

<div class="botoes">

<button type="submit">
Publicar Post
</button>

<a class="btn-view" href="posts.php">
← Voltar para Posts
</a>

<a class="btn-view" href="../blog.php" target="_blank">
🌐 Ver Blog
</a>

</div>

</form>

</div>

</div>

</div>

<script>

CKEDITOR.replace('editor',{
height:350,
toolbar:[
{ name:'basicstyles', items:['Bold','Italic','Underline'] },
{ name:'paragraph', items:['NumberedList','BulletedList','Blockquote'] },
{ name:'links', items:['Link','Unlink'] },
{ name:'insert', items:['Image','Table'] },
{ name:'styles', items:['Format','FontSize'] },
{ name:'tools', items:['Maximize'] }
]
});

function previewImagem(event){

let preview=document.getElementById('preview');

preview.innerHTML="";

let img=document.createElement("img");

img.src=URL.createObjectURL(event.target.files[0]);

preview.appendChild(img);

}

</script>

</body>
</html>