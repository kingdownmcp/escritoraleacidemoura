<?php
require_once 'includes/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

/* ========================= */
/* CAPTURA DOS DADOS */
/* ========================= */

$post_id = intval($_POST['post_id'] ?? 0);
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$website = trim($_POST['website'] ?? '');
$comentario = trim($_POST['comentario'] ?? '');

$parent_id = intval($_POST['parent_id'] ?? 0);

/* campo honeypot invisível */

$honeypot = $_POST['empresa'] ?? '';

/* ========================= */
/* VALIDAÇÃO BÁSICA */
/* ========================= */

if($post_id <= 0 || empty($nome) || empty($email) || empty($comentario)){
echo "erro";
exit;
}

/* tamanho mínimo */

if(strlen($comentario) < 5){
echo "erro";
exit;
}

/* ========================= */
/* ANTI BOT (HONEYPOT) */
/* ========================= */

if(!empty($honeypot)){
echo "Spam detectado";
exit;
}

/* ========================= */
/* BLOQUEIO DE LINKS */
/* ========================= */

if(preg_match('/http|www|\.ru|\.xyz/i',$comentario)){
echo "Spam detectado";
exit;
}

/* ========================= */
/* PALAVRAS PROIBIDAS */
/* ========================= */

$palavras_proibidas = [
'viagra',
'casino',
'bitcoin',
'forex',
'loan',
'porn',
'sex',
'bet',
'crypto'
];

$texto = strtolower($comentario);

foreach($palavras_proibidas as $p){
if(strpos($texto,$p) !== false){
echo "Spam detectado";
exit;
}
}

/* ========================= */
/* SPAM REPETIDO */
/* ========================= */

$check = $conn->prepare("
SELECT COUNT(*) as total
FROM comentarios
WHERE comentario = ?
");

$check->bind_param("s",$comentario);
$check->execute();

$result = $check->get_result()->fetch_assoc();

if($result['total'] >= 3){
echo "Spam detectado";
exit;
}

/* ========================= */
/* FLOOD PROTECTION */
/* ========================= */

$ip = $_SERVER['REMOTE_ADDR'] ?? '';

$checkFlood = $conn->prepare("
SELECT COUNT(*) as total
FROM comentarios
WHERE email = ?
AND data_comentario >= NOW() - INTERVAL 1 MINUTE
");

$checkFlood->bind_param("s",$email);
$checkFlood->execute();

$flood = $checkFlood->get_result()->fetch_assoc();

if($flood['total'] >= 3){
echo "Spam detectado";
exit;
}

/* ========================= */
/* SANITIZAÇÃO */
/* ========================= */

$nome = strip_tags($nome);
$email = strip_tags($email);
$website = strip_tags($website);

/* ========================= */
/* AJUSTE DO parent_id */
/* ========================= */

if($parent_id <= 0){
$parent_id = NULL;
}

/* ========================= */
/* INSERIR COMENTÁRIO */
/* ========================= */

$stmt = $conn->prepare("
INSERT INTO comentarios 
(post_id, nome, email, website, comentario, status, data_comentario, parent_id)
VALUES (?, ?, ?, ?, ?, 0, NOW(), ?)
");

if(!$stmt){
echo "erro";
exit;
}

$stmt->bind_param(
"issssi",
$post_id,
$nome,
$email,
$website,
$comentario,
$parent_id
);

$executou = $stmt->execute();

if(!$executou){
echo "erro";
exit;
}

/* ========================= */
/* RESPOSTA AJAX */
/* ========================= */

echo "ok";
exit;

}
?>