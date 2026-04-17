<?php

require_once 'includes/conexao.php';

$ads = $conn->query("
SELECT * FROM publicidade_blog
WHERE ativo=1
ORDER BY RAND()
LIMIT 1
")->fetch_assoc();

if($ads){

echo "<a href='click_banner.php?id=".$ads['id']."' target='_blank'>";
echo "<img src='uploads/".$ads['imagem']."' style='width:100%; border-radius:10px;'>";

}