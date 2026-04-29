<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'UnicornModel.php';

// Captura o corpo da requisição JSON enviada pelo JS
$jsonInput = file_get_contents('php://input');
$requestData = json_decode($jsonInput, true);

// Validação básica de entrada
if (!$requestData || empty($requestData['id'])) {
    http_response_code(400);
    echo json_encode(["erro" => true, "mensagem" => "Dados insuficientes para atualização."]);
    exit;
}

$id = $requestData['id'];
// Removemos o ID do array de dados, pois o CrudCrud não aceita o ID no corpo do PUT
unset($requestData['id']);

try {
    $model = new UnicornModel();
    $result = $model->updateUnicorn($id, $requestData);

    if ($result !== false) {
        echo json_encode([
            "erro" => false,
            "mensagem" => "Unicórnio atualizado com sucesso!"
        ]);
    } else {
        throw new Exception("Falha na comunicação com a API.");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "erro" => true,
        "mensagem" => "Erro no servidor: " . $e->getMessage()
    ]);
}