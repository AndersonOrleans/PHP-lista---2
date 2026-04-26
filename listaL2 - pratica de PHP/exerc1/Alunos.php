<?php

class Alunos {

    public $matricula;
    public $nome;
    public $mediaFinal;

    public function receberDadosForm($conexao) {
        $this->matricula  = trim($conexao->escape_string($_POST["matricula"]));
        $this->nome       = trim($conexao->escape_string($_POST["aluno"]));
        $this->mediaFinal = trim($conexao->escape_string($_POST["media"]));
    }

    public function cadastrar($conexao, $nomeDaTabela) {

        $sql = "INSERT INTO $nomeDaTabela (matricula, aluno, media)
                VALUES ('$this->matricula', '$this->nome', $this->mediaFinal)";

        $conexao->query($sql) or die($conexao->error);
    }

    public function tabularDados($conexao, $nomeDaTabela) {

        echo "<table border='1'>
                <tr>
                    <th>Matrícula</th>
                    <th>Aluno</th>
                    <th>Média</th>
                </tr>";

        $sql = "SELECT * FROM $nomeDaTabela";
        $resultado = $conexao->query($sql) or die($conexao->error);

        while ($linha = $resultado->fetch_assoc()) {

            $matricula = htmlentities($linha['matricula'], ENT_QUOTES, "UTF-8");
            $nome      = htmlentities($linha['aluno'], ENT_QUOTES, "UTF-8");
            $media     = htmlentities($linha['media'], ENT_QUOTES, "UTF-8");

            echo "<tr>
                    <td>$matricula</td>
                    <td>$nome</td>
                    <td>$media</td>
                  </tr>";
        }

        echo "</table>";
    }

    public function contarAprovados($conexao, $nomeDaTabela) {

        $sql = "SELECT COUNT(*) AS total FROM $nomeDaTabela WHERE media >= 6";
        $resultado = $conexao->query($sql) or die($conexao->error);

        $dados = $resultado->fetch_assoc();

        echo "<p>Total de alunos aprovados: {$dados['total']}</p>";
    }
}