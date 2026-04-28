<?php 

header('Content-Type: application/json; charset=utf-8');

try {
    $endpoint = "https://crudcrud.com/api";
    $token = "55267fe59a7d4ef4a7648933d96c142e";
    $resource = "unicorns";
    $API_BASE = $endpoint . "/" . $token . "/" . $resource;

    $dados = [
        "name" => "Ribs",
        "age" => 17,
        "colour" => "purple"
    ];

    $opcoes = [
        "http" => [
            "header" => "Content-Type: application/json\r\n",
            "method" => "POST",
            "content" => json_encode($dados),
            "ignore_errors" => true 
        ]
    ];

    //transformar o array de opções em um recurso de contexto do PHp
    $context = stream_context_create($opcoes);
    $response = file_get_contents($API_BASE, false, $context);

    //exibir o JSON 
    echo $response;
    http_response_code(200);
    
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode ([
        "erro" => true,
        "mensagem" => "Algo deu errado no servidor!",
        "detalhes" => $e->getMessage()
    ]);
}


?> 