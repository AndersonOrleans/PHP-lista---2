<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>PHP + MySQL - Exercício 2</title>
</head>

<body>

  <h1>PHP + MySQL - Exercício 2</h1>

  <form action="exerc2.php" method="post">
    <fieldset>
      <legend>Cadastro de produtos do supermercado</legend>

      <label for="id">ID do produto:</label><br>
      <input type="text" name="id" id="id" autofocus required><br><br>

      <label for="preco_unitario">Preço unitário:</label><br>
      <input type="number" name="preco_unitario" id="preco_unitario" min="0" step="0.01" required><br><br>

      <label for="quantidade">Quantidade em estoque:</label><br>
      <input type="number" name="quantidade" id="quantidade" min="0" required><br><br>

      <label for="classificacao">Classificação do produto:</label><br>
      <select name="classificacao" id="classificacao" required>
        <option value="">Selecione</option>
        <option value="perecivel">Perecível</option>
        <option value="nao_perecivel">Não-perecível</option>
      </select><br><br>

      <label for="descricao">Descrição do produto:</label><br>
      <textarea name="descricao" id="descricao" rows="4" cols="30" required></textarea><br><br>

      <button type="submit" name="acao" value="cadastrar">Cadastrar produto</button>
      <button type="submit" name="acao" value="tabular" formnovalidate>Mostrar perecíveis</button>
      <button type="submit" name="acao" value="menor" formnovalidate>Mostrar menor estoque</button>
      <button type="submit" name="acao" value="faturamento" formnovalidate>Calcular faturamento</button>
    </fieldset>
  </form>

  <?php

    require "BancoDeDados.php";
    require "Supermercado.php";

    $objBanco = new BancoDeDados("localhost", "root", "", "CTDS", "supermercado");

    $conexao = $objBanco->criarConexao();

    $objBanco->criarBanco($conexao);
    $objBanco->abrirBanco($conexao);
    $objBanco->definirCharset($conexao);
    $objBanco->criarTabela($conexao);

    $objProduto = new Supermercado();

    if (isset($_POST["acao"])) {

        if ($_POST["acao"] == "cadastrar") {
            $objProduto->receberDadosForm($conexao);
            $objProduto->cadastrar($conexao, $objBanco->nomeDaTabela);
        }

        if ($_POST["acao"] == "tabular") {
            $objProduto->tabularDadosPereciveis($conexao, $objBanco->nomeDaTabela);
        }

        if ($_POST["acao"] == "menor") {
            $objProduto->mostrarProdutoMenorEstoque($conexao, $objBanco->nomeDaTabela);
        }

        if ($_POST["acao"] == "faturamento") {
            $objProduto->calcularFaturamentoNaoPereciveis($conexao, $objBanco->nomeDaTabela);
        }
    }

    $objBanco->desconectar($conexao);

  ?>

</body>
</html>