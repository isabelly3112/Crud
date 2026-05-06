<?php
require_once 'models/ProdutoModel.php';

class ProdutoController {
    public function atualizar() {
        header('Content-type: application/json; charset=utf-8');
        
        $json = file_get_contents('php://input');
        $dadosInput = json_decode($json, true);

        if (!$dadosInput || !isset($dadosInput['id'])) {
            http_response_code(400);
            echo json_encode(["erro" => true, "mensagem" => "ID não fornecido."]);
            return;
        }

        $model = new ProdutoModel();
        $sucesso = $model->atualizar($dadosInput['id'], $dadosInput);

        if ($sucesso) {
            echo json_encode(["erro" => false, "mensagem" => "Unicórnio atualizado com sucesso!"]);
        } else {
            http_response_code(500);
            echo json_encode(["erro" => true, "mensagem" => "Falha na comunicação com a API."]);
        }
    }
}