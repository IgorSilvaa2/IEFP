<?php
// ESTUDO | Listagem e filtro de posts
// GET tema seleciona o filtro. LEFT JOIN junta o nickname ao post. Só mostra posts com apagado igual a 0 e envia id_post para inserir_r.php.
// ESTUDO: Verifica a sessão no servidor antes de mostrar ou modificar dados privados.
require 'includes/valida.php';
?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Forum dos Programadores - IS</title>
</head>

<body>
    <h1>Forum dos Programadores - IS</h1>
    <h2>Listar Posts</h2>

    <?php

    // ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
    include 'includes/liga_bd.php';

    // Proteger os dados apresentados no HTML
    function proteger($valor)
    {
        // ESTUDO: Escapa caracteres especiais para apresentar texto/atributos HTML sem os interpretar como código.
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }

    // Receber o tema selecionado
    $tema_selecionado = $_GET['tema'] ?? 'Todos';

    if (!is_string($tema_selecionado)) {
        $tema_selecionado = 'Todos';
    }

    // Consultar os temas disponíveis
    $tema = "SELECT DISTINCT tema FROM t_post
             WHERE apagado = 0 ORDER BY tema";

    $res_tema = mysqli_query($ligacao, $tema);

    echo "<form action='listar_p.php' method='GET'>";
    echo "<select name='tema'>";
    echo "<option value='Todos'>Todos</option>";

    // ESTUDO: Cada repetição lê uma linha; o ciclo acaba quando já não há resultados.
    while ($linha_res = mysqli_fetch_assoc($res_tema)) {

        $selecionado = $linha_res['tema'] === $tema_selecionado
            ? 'selected' : '';

        echo "<option value='" . proteger($linha_res['tema']) .
            "' " . $selecionado . ">" .
            proteger($linha_res['tema']) . "</option>";
    }

    echo "</select>";
    echo "<input type='submit' value='Filtrar'>";
    echo "</form>";

    // Consultar os posts e os respetivos autores
    $sql = "SELECT t_post.*, t_user.nick
            FROM t_post
            LEFT JOIN t_user ON t_post.id_user = t_user.id
            WHERE t_post.apagado = 0";

    // Verificar se foi selecionado um tema específico
    if ($tema_selecionado !== 'Todos') {

        $sql .= " AND t_post.tema = ?";

        // ESTUDO: O SQL contém marcadores ?. O prepare separa a instrução dos valores.
        $stmt = mysqli_prepare($ligacao, $sql);

        // ESTUDO: Liga os valores aos ? pela ordem do SQL: s = texto; i = inteiro.
        mysqli_stmt_bind_param($stmt, "s", $tema_selecionado);

    } else {

        $stmt = mysqli_prepare($ligacao, $sql);

    }

    mysqli_stmt_execute($stmt);

    // ESTUDO: Obtém o conjunto de linhas devolvido por um SELECT preparado.
    $resultado = mysqli_stmt_get_result($stmt);

    $numreg = 0;

    // Percorrer todos os posts encontrados
    while ($linha = mysqli_fetch_assoc($resultado)) {

        echo "<h3>Id: " . proteger($linha['id']) . "</h3>";

        echo "<b>Tema:</b> " . proteger($linha['tema']) . "<br>";
        echo "<b>Título:</b> " . proteger($linha['titulo']) . "<br>";
        echo "<b>Texto:</b> " . proteger($linha['texto']) . "<br>";

        // Apresentar a imagem apenas se existir um endereço
        // ESTUDO: foto contém um URL ou caminho, não o conteúdo da imagem. O navegador carrega esse endereço.
        if (!empty($linha['foto'])) {

            echo "<b>Foto:</b><br><img src='" .
                proteger($linha['foto']) .
                "' height='100'><br>";

        }

        // Apresentar o autor do post
        echo "<h3>Nick: " .
            proteger($linha['nick'] ?? 'Desconhecido') .
            "</h3>";

        ?>

        <form action="inserir_r.php" method="POST">

            <input type="hidden" name="id_post" value="<?php echo (int) $linha['id']; ?>">

            <br>

            <input type="submit" value="Ver Respostas / Responder">

        </form>

        <?php

        echo "<hr>";

        $numreg++;
    }

    // Verificar se existem posts
    if ($numreg == 0) {

        echo "<h4>Nenhum post encontrado!</h4>";

    }

    echo "N. de Postagens > " . $numreg;

    mysqli_stmt_close($stmt);
    // ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
    mysqli_close($ligacao);

    ?>

    <br><br>

    <input type="button" value="Voltar ao Menu" onclick="window.location.href='login2.php';">

</body>

</html>