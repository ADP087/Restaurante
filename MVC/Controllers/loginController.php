<?php
require_once './Models/UsuarioModel.php';

$erro = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $usuarioModel = new UsuarioModel();
    $dados = $usuarioModel->autenticar($usuario, $senha);

    if($dados !== null) {
        session_regenerate_id(true);

        $_SESSION['usuario'] = [
            'id' => (int) $dados['id'],
            'nome' => (int) $dados['nome'],
            'cargo' => (int) $dados['cargo'],
        ];

        $destino = $dados['admin'] ? 'admin' : 'inicio';
        header('Location: index.php?pagina=' . $destino);
        exit;
    }

    $erro = 'Usuário ou senha inválidos.';
}

require './view/login_view.php';
?>