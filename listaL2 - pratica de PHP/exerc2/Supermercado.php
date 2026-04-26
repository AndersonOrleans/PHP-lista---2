<?php

class Supermercado {

    public $id;
    public $precoUnitario;
    public $quantidade;
    public $classificacao;
    public $descricao;

    public function receberDadosForm($conexao) {
        $this->id = trim($conexao->escape_string($_POST["id"]));
        $this->precoUnitario = trim($conexao->escape_string($_POST["preco_unitario"]));
        $this->quantidade = trim($conexao->escape_string($_POST["quantidade"]));
        $this->classificacao = trim($conexao->escape_string($_POST["classificacao"]));
        $this->descricao = trim($conexao->escape_string($_POST["descricao"]));
    }

    public function cadastrar($conexao, $nomeDaTabela) {

        $sql = "INSERT INTO $nomeDaTabela 
                (id, preco_unitario, quantidade, classificacao, descricao)
                VALUES 
                ('$this->id', $this->precoUnitario, $this->quantidade, '$this->classificacao', '$this->descricao')";

        try {
            $conexao->query($sql);
            echo "<p>Produto cadastrado com sucesso.</p>";
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                echo "<p>Já existe um produto cadastrado com esse ID.</p>";
            } else {
                echo "<p>Erro ao cadastrar produto: " . $e->getMessage() . "</p>";
            }
        }
    }

    public function tabularDadosPereciveis($conexao, $nomeDaTabela) {

        echo "<h2>Produtos perecíveis</h2>";

        $sql = "SELECT * FROM $nomeDaTabela
                WHERE classificacao = 'perecivel'
                ORDER BY quantidade DESC";

        $resultado = $conexao->query($sql) or die($conexao->error);

        if ($resultado->num_rows == 0) {
            echo "<p>Nenhum produto perecível cadastrado.</p>";
            return;
        }

        echo "<table border='1'>
                <tr>
                    <th>ID</th>
                    <th>Preço unitário</th>
                    <th>Quantidade</th>
                    <th>Classificação</th>
                    <th>Descrição</th>
                </tr>";

        while ($linha = $resultado->fetch_assoc()) {

            $id = htmlentities($linha["id"], ENT_QUOTES, "UTF-8");
            $preco = htmlentities($linha["preco_unitario"], ENT_QUOTES, "UTF-8");
            $quantidade = htmlentities($linha["quantidade"], ENT_QUOTES, "UTF-8");
            $classificacao = htmlentities($linha["classificacao"], ENT_QUOTES, "UTF-8");
            $descricao = htmlentities($linha["descricao"], ENT_QUOTES, "UTF-8");

            echo "<tr>
                    <td>$id</td>
                    <td>R$ $preco</td>
                    <td>$quantidade</td>
                    <td>$classificacao</td>
                    <td>$descricao</td>
                  </tr>";
        }

        echo "</table>";
    }

    public function mostrarProdutoMenorEstoque($conexao, $nomeDaTabela) {

        $sql = "SELECT descricao, quantidade 
                FROM $nomeDaTabela
                ORDER BY quantidade ASC
                LIMIT 1";

        $resultado = $conexao->query($sql) or die($conexao->error);

        if ($resultado->num_rows > 0) {
            $dados = $resultado->fetch_assoc();

            $descricao = htmlentities($dados["descricao"], ENT_QUOTES, "UTF-8");
            $quantidade = htmlentities($dados["quantidade"], ENT_QUOTES, "UTF-8");

            echo "<p>Produto com menor quantidade em estoque: $descricao ($quantidade unidades)</p>";
        } else {
            echo "<p>Nenhum produto cadastrado.</p>";
        }
    }

    public function calcularFaturamentoNaoPereciveis($conexao, $nomeDaTabela) {

        $sql = "SELECT preco_unitario, quantidade, classificacao
                FROM $nomeDaTabela";

        $resultado = $conexao->query($sql) or die($conexao->error);

        $total = 0;

        while ($linha = $resultado->fetch_assoc()) {

            if ($linha["classificacao"] == "nao_perecivel") {
                $total = $total + ($linha["preco_unitario"] * $linha["quantidade"]);
            }
        }

        $totalFormatado = number_format($total, 2, ",", ".");

        echo "<p>Faturamento total dos produtos não-perecíveis: R$ $totalFormatado</p>";
    }
}