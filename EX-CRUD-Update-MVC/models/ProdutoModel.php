<?php
class ProdutoModel {
    private $endpoint = "https://crudcrud.com/api/e7a937a3a34b4c8b9d73cb015696dbc4/unicorns";

    public function atualizar($id, $dados) {
        $url = "{$this->endpoint}/$id";
        
        $payload = [
            "name"   => $dados['name'],
            "age"    => (int)$dados['age'],
            "colour" => $dados['colour']
        ];

        $options = [
            "http" => [
                "method"  => "PUT",
                "header"  => "Content-Type: application/json\r\n",
                "content" => json_encode($payload),
                "ignore_errors" => true 
            ]
        ];

        $context  = stream_context_create($options);
        $response = file_get_contents($url, false, $context);

        return ($response !== false);
    }
}