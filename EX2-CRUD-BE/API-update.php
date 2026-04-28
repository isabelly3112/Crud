<?php 
//o ID de resgistro a ser atualizado

$id = "69e8c180ee62c203e8570206";
$endpoint = "https://crudcrud.com/api";
$token = "55267fe59a7d4ef4a7648933d96c142e";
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
        "header" => "Content-Type: application/json",
        "content" => json_encode($dados),
        "ignore_errors" => true 
        ]
    ];

    $context = stream_context_create($options);
    $response = file_get_contents($url, false, $context);
    http_response_code(200);
    echo $response;
    var_dump($response);
    if ($response === "") {
        echo json_encode ([
            "erro" => false,
            "mensagem" => "Registro atualizado com sucesso.",
            "detalhes" => "Registro atualizado."
        ]);
    } else {
        echo json_encode([
            "erro" => true,
            "mensagem" => "Erro ao atualizar o registro.",
            "detalhes" => "Erro ao atualizar o registro."
        ]);
    }

} catch(Exception $e) {
    http_response_code(500);
    echo json_encode ([
        "erro" => true,
        "mensagem" => "Algo deu errado no servidor!",
        "detalhes" => $e->getMessage()
    ]);
}

?>