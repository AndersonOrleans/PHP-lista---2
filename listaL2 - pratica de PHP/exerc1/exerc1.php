<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>PHP + MySQL - exercício 1</title>
</head>

<body>

  <h1>PHP + MySQL - exercício 1</h1>

  <!-- PASSO 1: O usuário visualiza a tela e preenche o formulário -->
  <form action="exerc1.php" method="post">
    <fieldset>
      <legend>Dados cadastrais do aluno</legend>

      <label for="matricula">Matrícula:</label><br>
      <input type="text" name="matricula" id="matricula" autofocus required><br><br>

      <label for="aluno">Aluno:</label><br>
      <input type="text" name="aluno" id="aluno" required><br><br>

      <label for="media">Média final de Programação Web:</label><br>
      <input type="number" name="media" id="media" min="0" max="10" step="0.1" required><br><br>

      <!-- PASSO 2: O usuário clica em um botão para escolher uma ação -->
      <button type="submit" name="acao" value="cadastrar">Cadastrar aluno</button>
      <button type="submit" name="acao" value="tabular" formnovalidate>Mostrar dados</button>
      <button type="submit" name="acao" value="contar" formnovalidate>Contar aprovados</button>
    </fieldset>
  </form>

  <?php

    // PASSO 3: Quando o botão é clicado, os dados são enviados para este mesmo arquivo PHP

    // PASSO 4: O PHP carrega os arquivos das classes
    require "BancoDeDados.php";
    require "Alunos.php";

    // PASSO 5: O sistema cria o objeto responsável pelo banco de dados
    $objBanco = new BancoDeDados("localhost", "root", "", "CTDS", "alunos");

    // PASSO 6: O sistema cria a conexão com o MySQL
    $conexao = $objBanco->criarConexao();

    // PASSO 7: O sistema cria o banco de dados, caso ele ainda não exista
    $objBanco->criarBanco($conexao);

    // PASSO 8: O sistema seleciona/abre o banco de dados criado
    $objBanco->abrirBanco($conexao);

    // PASSO 9: O sistema define o charset da conexão para aceitar acentos e caracteres especiais
    $objBanco->definirCharset($conexao);

    // PASSO 10: O sistema cria a tabela alunos, caso ela ainda não exista
    $objBanco->criarTabela($conexao);

    // PASSO 11: O sistema cria o objeto aluno
    $objAluno = new Alunos();

    // PASSO 12: O PHP verifica se algum botão foi clicado
    if (isset($_POST["acao"])) {

        // PASSO 13: O PHP identifica se o botão clicado foi "Cadastrar aluno"
        if ($_POST["acao"] == "cadastrar") {

            // PASSO 14: O sistema recebe os dados digitados no formulário
            $objAluno->receberDadosForm($conexao);

            // PASSO 15: O sistema monta e executa o comando INSERT no MySQL
            $objAluno->cadastrar($conexao, $objBanco->nomeDaTabela);

            // PASSO 16: O PHP gera uma mensagem de sucesso em HTML
            echo "<p>Dados do aluno cadastrados com sucesso.</p>";
        }

        // PASSO 17: O PHP identifica se o botão clicado foi "Mostrar dados"
        if ($_POST["acao"] == "tabular") {

            // PASSO 18: O sistema faz um SELECT e mostra os alunos em tabela
            $objAluno->tabularDados($conexao, $objBanco->nomeDaTabela);
        }

        // PASSO 19: O PHP identifica se o botão clicado foi "Contar aprovados"
        if ($_POST["acao"] == "contar") {

            // PASSO 20: O sistema faz um COUNT e mostra o total de aprovados
            $objAluno->contarAprovados($conexao, $objBanco->nomeDaTabela);
        }
    }

    // PASSO 21: Depois de executar a ação, o sistema fecha a conexão com o banco
    $objBanco->desconectar($conexao);

  ?>

</body>
</html>