<?php

include 'includes/db.php';

/* =========================
1. RECEBER DADOS
========================= */

$payment_id = $_GET['payment_id'] ?? null;
$hash = $_GET['hash'] ?? null;

if (!$payment_id || !$hash) {
    die("Dados inválidos.");
}

/* =========================
2. CONFIG MERCADO PAGO
========================= */

$access_token = "APP_USR-6343141924349527-031621-19382d686066c5915acbcb0683233d5f-3272713836"; // TEST- ou APP_USR-

/* =========================
3. CONSULTAR PAGAMENTO
========================= */

$url = "https://api.mercadopago.com/v1/payments/" . $payment_id;

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $access_token
]);

$response = curl_exec($ch);

if(curl_errno($ch)){
    die("Erro CURL: " . curl_error($ch));
}

curl_close($ch);

$data = json_decode($response, true);

/* =========================
4. VALIDAR PAGAMENTO
========================= */

if (!$data || !isset($data['status'])) {
    die("Erro ao validar pagamento.");
}

if ($data['status'] !== "approved") {
    die("Pagamento não aprovado.");
}

/* =========================
5. EVITAR DUPLICAÇÃO
========================= */

$check = $conn->prepare("SELECT id FROM vendas WHERE hash = ?");
$check->bind_param("s", $hash);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    // Já existe, só redireciona
    header("Location: download.php?hash=" . $hash);
    exit;
}

/* =========================
6. OBTER DADOS DO PAGAMENTO
========================= */

$livro_id = $data['additional_info']['items'][0]['id'] ?? null;
$email = $data['payer']['email'] ?? "cliente@email.com";
$valor = $data['transaction_amount'];

/* =========================
7. VALIDAR DADOS
========================= */

if (!$livro_id) {
    die("Livro não identificado.");
}

/* =========================
8. SALVAR VENDA
========================= */

$stmt = $conn->prepare("
INSERT INTO vendas (livro_id, email_cliente, valor, status, hash)
VALUES (?, ?, ?, 'pago', ?)
");

$stmt->bind_param("isds", $livro_id, $email, $valor, $hash);
$stmt->execute();

/* =========================
9. REDIRECIONAR DOWNLOAD
========================= */

header("Location: download.php?hash=" . $hash);
exit;

?>