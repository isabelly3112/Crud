<?php
// Roteador Simples
require_once 'controllers/ProdutoController.php';

$action = $_GET['action'] ?? '';

if ($action === 'update') {
    $controller = new ProdutoController();
    $controller->atualizar();
} else {
    // Se não houver ação, carrega a interface (View)
    include 'views/index.html';
}