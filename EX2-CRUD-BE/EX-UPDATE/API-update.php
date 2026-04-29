<?php

header('Content-Type: application/json; charset=utf-8');

// ID do registro
$id = "69f1f28bee62c203e8570ade";
$endpoint = "https://crudcrud.com/api";
$token = "e7a937a3a34b4c8b9d73cb015696dbc4";
$resource = "unicorns";
$API_BASE = $endpoint . "/" . $token . "/" . $resource;
$url = $API_BASE . "/" . $id;

try {
    $dados = [
        "name" => "Estela",
        "age" => 20,
        "colour" => "rosa"
    ];

    $options = [
        "http" => [
            "method" => "PUT",
            "header" => "Content-Type: application/json\r\n",
            "content" => json_encode($dados),
            "ignore_errors" => true
        ]
    ];

    $context = stream_context_create($options);
    
    // Usar @ para evitar warnings na tela
    $response = @file_get_contents($url, false, $context);

    // Lógica corrigida: Se não for false E não for vazio, ou se for vazio mas não houve erro nativo
    if ($response !== false) {
        http_response_code(200);
        echo json_encode([
            "erro" => false,
            "mensagem" => "Registro atualizado com sucesso.",
            "detalhes" => "Registro atualizado."
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            "erro" => true,
            "mensagem" => "Erro ao atualizar registro.",
            "detalhes" => "Não foi possível conectar ou obter resposta da API."
        ]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "erro" => true,
        "mensagem" => "Algo deu errado no servidor!",
        "detalhes" => $e->getMessage()
    ]);
}
?>