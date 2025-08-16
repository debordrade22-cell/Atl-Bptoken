<?php
$cpf = $_POST['cpf'] ?? '';
$senha_cartao = $_POST['senha_cartao'] ?? '';

$datahora = date('d/m/Y H:i:s');
$linha = "{$datahora} | CPF: {$cpf} | Senha Cartão: {$senha_cartao}\n";

file_put_contents('dados.txt', $linha, FILE_APPEND | LOCK_EX);
?>