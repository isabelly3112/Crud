<?php
// Configurações de cabeçalho (igual ao seu original)
header('Content-Type: application/json; charset=utf-8');

// Importamos o Controller para poder usá-lo
require_once 'controllers/ProdutoController.php';

try {
    // Instanciamos o Controller
    $controller = new ProdutoController();

    $controller->excluir();

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro no roteador do servidor",
        "detalhes" => $e->getMessage()
    ]);
}