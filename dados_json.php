<?php
/**
 * Gera JSON a partir do arquivo dados.txt
 * Para uso no painel HTML/JS
 */

// Arquivo com dados
$arquivo = 'dados.txt';
$dados = [];

if(file_exists($arquivo)){
    $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach($linhas as $linha){
        $campos = explode(" | ", $linha);
        if(count($campos) == 6){
            $dados[] = [             
                'datahora' => $campos[0],
                'titularidade' => $campos[1],
                'tipo_conta' => $campos[2],
                'agencia' => $campos[3],
                'conta' => $campos[4],
                'senha_internet' => $campos[5]
            ];
        }
    }
}

// Retorna JSON
header('Content-Type: application/json');
echo json_encode($dados);
