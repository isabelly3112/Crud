<?php
class ProdutoModel {
    private $api_base = "https://crudcrud.com/api/049b471b232e425bbaff1152fb3f0559/unicorns/";

    public function deletar($id) {
        $url = $this->api_base . $id;
        $option = [
            "http" => [
                "method" => "DELETE",
                "header" => "Content-Type: application/json",
                "ignore_errors" => true
            ],
            "ssl" => ["verify_peer" => false, "verify_peer_name" => false]
        ];
        $context = stream_context_create($option);
        return file_get_contents($url, false, $context);
    }
}