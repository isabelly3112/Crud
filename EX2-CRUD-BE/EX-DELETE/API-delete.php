<?php

header('Content-Type: application/json; charset=utf-8');

try{
    $id = "69fb2b8bee62c203e85710a7";
    $api_base = "https://crudcrud.com/api/049b471b232e425bbaff1152fb3f0559/unicorns";
    $url = $api_base . $id;

    $option = [
        "http" => [
            "method" => "DELETE",
            "header" => "Content-Type: application/json",
            "ignore_errors" => true
        ],
        "ssl" => [
            "verify_peer" => false,
            "verify_peer_name" => false
        ]
    ];
    $context = stream_context_create($option);
    $response = file_get_contents($url, false, $context);
    if ($response === "") {
        http_response_code(200);
        echo json_encode ([
            "sucesso" => true,
            "mensagem" => "Deletado com sucesso!",
            "id_removido" => $id
        ]);
    }

    echo $response;

}catch(Exception $e){
    http_response_code(500);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro no servidor",
        "detalhes" => $e->getMessage()
    ]);
}
?>