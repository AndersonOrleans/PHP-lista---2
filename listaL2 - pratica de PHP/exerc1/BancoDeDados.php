<!-- Aqui vamos criar um arquivo PHP responsável por criar o banco de dados e estabelecer a conexão com o MySQL (via phpMyAdmin). -->

<?php

// Criamos uma classe responsável por essa criação:
class BancoDeDados {

    // Aqui temos os atributos da nossa classe para a criação do banco de dados:
    public $servidor; 
    public $usuario;
    public $senha;
    public $nomeDoBanco;
    public $nomeDaTabela;

    // Função construtora para definir os atributos dos objetos desta classe:
    public function __construct($servidor, $usuario, $senha, $nomeDoBanco, $nomeDaTabela) {
        $this->servidor = $servidor;
        $this->usuario = $usuario;
        $this->senha = $senha;
        $this->nomeDoBanco = $nomeDoBanco;
        $this->nomeDaTabela = $nomeDaTabela;
    }

    // Função para criar a conexão com o banco:
    public function criarConexao() {

        // O objeto conexão cria um novo mysqli com os parâmetros informados:
        $conexao = new mysqli($this->servidor, $this->usuario, $this->senha);

        // Condição: se a conexão falhar, uma mensagem de erro será exibida:
        if ($conexao->connect_error) {
            die("Erro ao conectar com o banco: " . $conexao->connect_error);
        }

        // Se a conexão for bem-sucedida, retorna a conexão:
        return $conexao;
    }

    // Após as verificações anteriores, esta função é responsável por criar o banco de dados:
    public function criarBanco($conexao) {

    // A variável $sql recebe o comando SQL para criar o banco (caso ainda não exista):
    $sql = "CREATE DATABASE IF NOT EXISTS $this->nomeDoBanco";

    // Executa o comando no MySQL ou exibe erro caso ocorra algum problema:
    $conexao->query($sql) or die($conexao->error);
    }

   // Caso os passos anteriores tenham sido executados com sucesso, o sistema chega a esta parte para selecionar o banco de dados:
    public function abrirBanco($conexao) {
    $conexao->select_db($this->nomeDoBanco);
    }


    // Após selecionar o banco de dados, esta função define o padrão de caracteres da conexão:
    public function definirCharset($conexao) {

    // Aqui estamos configurando o charset como utf8mb4 (suporta acentos e caracteres especiais):
    $conexao->set_charset("utf8mb4");
    }

    // Após definir o charset, esta função é responsável por criar a tabela no banco de dados:
    public function criarTabela($conexao) {

    // A variável $sql recebe o comando SQL para criar a tabela (caso ainda não exista):
    $sql = "CREATE TABLE IF NOT EXISTS $this->nomeDaTabela (
        matricula VARCHAR(20) PRIMARY KEY,
        aluno VARCHAR(300),
        media DECIMAL(3,1)
    ) ENGINE=InnoDB";

    // Executa o comando no MySQL ou exibe erro caso ocorra algum problema:
    $conexao->query($sql) or die($conexao->error);
    }

    // Após todas as operações com o banco, esta função encerra a conexão:
    public function desconectar($conexao) {

    // Fecha a conexão com o banco de dados:
    $conexao->close();
    }

}



