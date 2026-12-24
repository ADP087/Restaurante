<?php
session_start();

$pagina = $_GET['pagina'] ?? 'vitrine';

$rotas = [
    'login' => './Controllers/loginController.php',
    'inicio' => './Controllers/inicioController.php',
    'pedidos' => './Controllers/pedidosRegistradosController.php',
    'registrar' => './Controllers/registroPedidoController.php',
];

if(!isset($rotas[$pagina])) {
    $pagina = 'login';
}

require $rotas[$pagina];
?>