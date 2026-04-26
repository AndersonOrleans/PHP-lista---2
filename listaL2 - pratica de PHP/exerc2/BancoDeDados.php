<?php

class BancoDeDados {

    public $servidor;
    public $usuario;
    public $senha;
    public $nomeDoBanco;
    public $nomeDaTabela;

    public function __construct($servidor, $usuario, $senha, $nomeDoBanco, $nomeDaTabela) {
        $this->servidor = $servidor;
        $this->usuario = $usuario;
        $this->senha = $senha;
        $this->nomeDoBanco = $nomeDoBanco;
        $this->nomeDaTabela = $nomeDaTabela;
    }

    public function criarConexao() {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $conexao = new mysqli($this->servidor, $this->usuario, $this->senha);

        if ($conexao->connect_error) {
            die("Erro ao conectar com o banco: " . $conexao->connect_error);
        }

        return $conexao;
    }

    public function criarBanco($conexao) {
        $sql = "CREATE DATABASE IF NOT EXISTS $this->nomeDoBanco";
        $conexao->query($sql) or die($conexao->error);
    }

    public function abrirBanco($conexao) {
        $conexao->select_db($this->nomeDoBanco);
    }

    public function definirCharset($conexao) {
        $conexao->set_charset("utf8mb4");
    }

    public function criarTabela($conexao) {
        $sql = "CREATE TABLE IF NOT EXISTS $this->nomeDaTabela (
            id VARCHAR(20) PRIMARY KEY,
            preco_unitario DECIMAL(10,2) NOT NULL,
            quantidade INT NOT NULL,
            classificacao VARCHAR(20) NOT NULL,
            descricao VARCHAR(300) NOT NULL
        ) ENGINE=InnoDB";

        $conexao->query($sql) or die($conexao->error);
    }

    public function desconectar($conexao) {
        $conexao->close();
    }
}