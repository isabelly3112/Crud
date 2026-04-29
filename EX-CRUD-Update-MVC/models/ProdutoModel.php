<?php
class UnicornModel {
    private $urlBase = "https://crudcrud.com/api/e7a937a3a34b4c8b9d73cb015696dbc4/unicorns";

    public function updateUnicorn($id, $data) {
        $url = $this->urlBase . "/" . $id;
        
        $options = [
            "http" => [
                "method" => "PUT",
                "header" => "Content-Type: application/json\r\n",
                "content" => json_encode($data),
                "ignore_errors" => true
            ]
        ];

        $context = stream_context_create($options);
        // Retorna a resposta da API (ou false em caso de falha)
        return @file_get_contents($url, false, $context);
    }
}