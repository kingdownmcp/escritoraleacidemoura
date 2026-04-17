<?php

include 'includes/header.php';
include 'includes/db.php';

/* =========================
CONFIG MERCADO PAGO
========================= */

$access_token = "APP_USR-6343141924349527-031621-19382d686066c5915acbcb0683233d5f-3272713836"; // TEST- ou APP_USR-

/* =========================
VALIDAR ID
========================= */

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID inválido.");
}

$id = intval($_GET['id']);

/* =========================
BUSCAR LIVRO
========================= */

$stmt = $conn->prepare("SELECT * FROM livros WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$livro = $result->fetch_assoc();

if(!$livro){
    die("Livro não encontrado.");
}

/* =========================
GERAR HASH DA VENDA (IMPORTANTE)
========================= */

$hash = md5(uniqid(rand(), true));

/* =========================
CRIAR PAGAMENTO MERCADO PAGO
========================= */

$preference_data = [
    "items" => [
        [
            "id" => (string)$livro['id'],
            "title" => $livro['titulo'],
            "quantity" => 1,
            "currency_id" => "BRL",
            "unit_price" => (float)$livro['preco']
        ]
    ],

    "payment_methods" => [
        "excluded_payment_types" => [],
        "excluded_payment_methods" => [],
        "installments" => 12
    ],

    /* 🔥 URLs COM HASH (ESSENCIAL PARA AUTOMAÇÃO) */
    "back_urls" => [
        "success" => "https://subcriminally-unperipheral-jenae.ngrok-free.dev/LEACIDE/sucesso.php?hash=".$hash,
        "failure" => "https://subcriminally-unperipheral-jenae.ngrok-free.dev/LEACIDE/erro.php",
        "pending" => "https://subcriminally-unperipheral-jenae.ngrok-free.dev/LEACIDE/pendente.php"
    ],

    "auto_return" => "approved",

    /* 🔥 IDENTIFICAÇÃO */
    "external_reference" => $hash
];

/* =========================
REQUISIÇÃO CURL
========================= */

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, "https://api.mercadopago.com/checkout/preferences");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $access_token,
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($preference_data));

$response = curl_exec($ch);

if(curl_errno($ch)){
    die("Erro CURL: " . curl_error($ch));
}

curl_close($ch);

$data = json_decode($response, true);

/* DEBUG */
if(isset($data['error'])){
    echo "<h3 style='color:red;'>Erro Mercado Pago:</h3>";
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}

$checkout_url = $data['init_point'] ?? null;

?>

<div style="max-width:700px;margin:60px auto;text-align:center;">

<h1><?php echo htmlspecialchars($livro['titulo']); ?></h1>

<p><?php echo htmlspecialchars($livro['descricao']); ?></p>

<h2>R$ <?php echo number_format($livro['preco'],2,",","."); ?></h2>

<hr>

<h3>Pagamento seguro</h3>

<p>Você será redirecionado para o Mercado Pago.</p>

<?php if($checkout_url): ?>

<a href="<?php echo $checkout_url; ?>" 
class="btn-card" 
style="display:inline-block;padding:15px 25px;background:#009ee3;color:white;border-radius:6px;text-decoration:none;">

Pagar com Mercado Pago

</a>

<?php else: ?>

<p style="color:red;">Erro ao gerar pagamento.</p>

<pre style="text-align:left;"><?php print_r($data); ?></pre>

<?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>