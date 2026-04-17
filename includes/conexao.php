<?php

/* CONFIGURAÇÕES DO BANCO */

$host = "localhost";
$usuario = "leacide_user";
$senha = "Guevaraxispe";
$banco = "leacide_db";

/* CRIAR CONEXÃO */

$conn = new mysqli($host, $usuario, $senha, $banco);

/* VERIFICAR ERRO */

if ($conn->connect_error) {

    die("Erro ao conectar ao banco de dados.");

}

/* DEFINIR CHARSET */

$conn->set_charset("utf8mb4");

/* TIMEZONE DO SISTEMA */

date_default_timezone_set("America/Belem");

/* CONFIGURAÇÃO DE ERROS MYSQLI */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

?>