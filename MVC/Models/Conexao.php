<?php
class Conexao {
    private string $host = "localhost";
    private string $banco = "retaurante";
    private string $usuario = "root";
    private string $senha = "";

    public function conectar():PDO {
        try {
            $conexao = new PDO(
                "mysql:host={$this->host};dbname={$this->banco};charset=utf8mb4",
                $this->usuario,
                $this->senha
            );

            $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conexao;
        } catch(PDOException $e) {
            die("Erro na conexão: ". $e->getMessage());
        }
    }
}
?>