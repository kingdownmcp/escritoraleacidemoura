<?php
include 'includes/db.php';

/* =========================
VALIDAÇÃO BÁSICA
========================= */

if (!isset($_POST['enquete_id']) || !is_numeric($_POST['enquete_id'])) {
    die("Requisição inválida.");
}

$enquete_id = intval($_POST['enquete_id']);

/* =========================
CAPTURAR IP
========================= */

$ip = $_SERVER['REMOTE_ADDR'];

/* =========================
ANTI FRAUDE (SEGURO)
========================= */

$check = $conn->prepare("
SELECT id FROM respostas 
WHERE enquete_id = ? AND ip = ?
LIMIT 1
");

$check->bind_param("is", $enquete_id, $ip);
$check->execute();

$result = $check->get_result();

if($result->num_rows > 0){
    die("⚠️ Você já respondeu esta enquete.");
}

/* =========================
SALVAR RESPOSTAS
========================= */

foreach($_POST as $key => $value){

    if(strpos($key,'p') === 0){

        $pergunta_id = intval(str_replace('p','',$key));

        /* TRATAR CHECKBOX */
        if(is_array($value)){
            $value = implode(', ', $value);
        }

        /* IGNORAR VAZIO */
        if(empty($value)){
            continue;
        }

        $stmt = $conn->prepare("
        INSERT INTO respostas (enquete_id, pergunta_id, resposta, ip)
        VALUES (?, ?, ?, ?)
        ");

        $stmt->bind_param("iiss", $enquete_id, $pergunta_id, $value, $ip);
        $stmt->execute();

    }

}

/* =========================
REDIRECIONAMENTO
========================= */

header("Location: resultado_enquete.php?id=".$enquete_id);
exit;