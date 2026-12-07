<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- Define a codificação de caracteres como UTF-8 para suporte a acentos e caracteres especiais -->
    <meta charset="UTF-8">
    <!-- Ajusta a viewport para garantir a responsividade em dispositivos móveis -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefa :: Deletar</title>

    <?php
    // Inclui o arquivo de referências (conexão com o banco de dados e arquivos CSS/Bootstrap)
    include "referencias.php"
    ?>
</head>

<body>
    <br>
    <?php

    // INICIAR A CODIFICAÇÃO A PARTIR DAQUI
    //1º PASSO: Capturar o ID do registro que será excluido
    $id = $_GET["id"];

    //2º PASSO: Construir o comando SQL
    $sql = $conexao->prepare("DELETE FROM tarefa WHERE id = ?");
    $sql->bind_param("i",$id);

    //3º PASSO: Executar o comando SQL
    if ($sql->execute())
        {
            echo "<h1>Tarefa removida!</h1>";
        }
    else
        {
            echo "<h1>Erro!</h1>";
        }

    ?>

    <!-- --- 5. NAVEGAÇÃO --- -->
    <!-- Botão para retornar à página principal (index.php) -->
    <a href="index.php">
        <button type="button" class="btn btn-danger" name="btVoltar">
            Voltar
        </button>
    </a>
</body>

</html>