<?php
require_once __DIR__ . '/Conexao.php';

class UsuarioModel {
    private PDO $conexao;

    public function __construct() {
        $this->conexao = (new Conexao())->conectar();
    }

    // Retorna true se cadastrou, false se o usuário já existe.
    public function cadastrar(string $nome, string $telefone, string $email, string $senha, string $cargo): bool {
        if ($this->buscarPorFuncionario($email) !== null) {
            return false;
        }

        $hash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO funcionarios (nome, telefone, email, senha, cargo)
                VALUES (:nome, :telefone, :email, :senha, 0)";

        try {
            $stmt = $this->conexao->prepare($sql);
            $stmt->bindValue(':nome', $nome);
            $stmt->bindValue(':nome', $telefone);
            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':senha', $hash);
            $stmt->bindValue(':senha', $cargo);
            $stmt->execute();
        } catch (PDOException $e) {
            // 23000 = violação de UNIQUE (dois cadastros ao mesmo tempo)
            if ($e->getCode() === '23000') {
                return false;
            }
            throw $e;
        }

        return true;
    }

    public function buscarPorFuncionario(string $email): ?array {
        $stmt = $this->conexao->prepare("SELECT * FROM funcionarios WHERE email = :email LIMIT 1");
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        return $dados ?: null;
    }

    // Confere usuário e senha. Retorna os dados do usuário ou null.
    public function autenticar(string $email, string $senha): ?array {
        $dados = $this->buscarPorFuncionario($email);

        if ($dados === null || !password_verify($senha, $dados['senha'])) {
            return null;
        }

        return $dados;
    }

    // Todos os clientes (admin = 0), em ordem alfabética.
    public function listarClientes(): array {
        $stmt = $this->conexao->prepare("SELECT id, nome, email FROM funcionarios WHERE admin = 0 ORDER BY nome");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>