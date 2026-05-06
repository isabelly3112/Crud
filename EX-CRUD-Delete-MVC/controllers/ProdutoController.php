<?php
require_once 'models/ProdutoModel.php';

class ProdutoController {
    public function excluir() {
        // Pega o ID enviado via JSON pelo JavaScript
        $dados = json_decode(file_get_contents("php://input"), true);
        $id = $dados['id'] ?? null;

        if (!$id) {
            echo json_encode(["sucesso" => false, "mensagem" => "ID não fornecido"]);
            return;
        }

        $model = new ProdutoModel();
        $resposta = $model->deletar($id);

        echo json_encode([
            "sucesso" => true, 
            "mensagem" => "Deletado com sucesso!",
            "id_removido" => $id
        ]);
    }
}