<?php
// ESTUDO | Moderação de respostas
// Apresenta respostas e autores; a imagem usa o URL guardado em foto. Bloqueio e recuperação dependem de apagado.
// ESTUDO: A autorização administrativa precisa de ocorrer antes de enviar HTML ao navegador.
require 'includes/valida_admin.php';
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
    <h2>Gerir Respostas</h2>

    <?php

    // ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
    include 'includes/liga_bd.php';

    // Proteger os dados apresentados no HTML
    function proteger($valor)
    {
        // ESTUDO: Escapa caracteres especiais para apresentar texto/atributos HTML sem os interpretar como código.
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }

    $sql = "SELECT * FROM t_resp";

    $resultado = mysqli_query($ligacao, $sql);

    $numreg = 0;

    // Percorrer todas as respostas
    // ESTUDO: Cada repetição lê uma linha; o ciclo acaba quando já não há resultados.
    while ($linha = mysqli_fetch_assoc($resultado)) {

        echo "<h3>Id: " . $linha['id'] . "</h3>";
        echo "<b>Texto:</b> " . proteger($linha['texto']) . "<br>";

        // ESTUDO: foto contém um URL ou caminho, não o conteúdo da imagem. O navegador carrega esse endereço.
        if (!empty($linha['foto'])) {

            echo "<b>Foto:</b><br><img src='" .
                proteger($linha['foto']) .
                "' height='100'><br>";

        }

        // Procurar o autor da resposta
        $sql2 = "SELECT * FROM t_user WHERE id = " . (int) $linha['id_user'];

        $resultado2 = mysqli_query($ligacao, $sql2);

        // ESTUDO: Lê uma linha como array associativo: por exemplo, $linha['nick'].
        $linha2 = mysqli_fetch_assoc($resultado2);

        echo "<h3>Nick: " .
            proteger($linha2['nick'] ?? 'Desconhecido') .
            "</h3>";

        // Verificar se a resposta está ativa
        if ($linha['apagado'] == 0) {

            echo "<form action='bloquear_radmin.php' method='POST'>";
            echo "<input type='hidden' name='id' value='" . $linha['id'] . "'>";
            echo "Motivo: <select name='motivo'>";

            // Apresentar apenas os motivos administrativos
            $sql3 = "SELECT * FROM t_motivo WHERE id BETWEEN 2 AND 6";

            $resultado3 = mysqli_query($ligacao, $sql3);

            while ($linha3 = mysqli_fetch_assoc($resultado3)) {

                echo "<option value='" . $linha3['id'] . "'>" .
                    proteger($linha3['motivo']) .
                    "</option>";

            }

            echo "</select><br><br>";
            echo "<input type='submit' value='Bloquear'></form>";

            // Verificar se foi bloqueada pelo administrador
        } elseif ($linha['apagado'] >= 2 && $linha['apagado'] <= 6) {

            echo "<form action='recuperar_radmin.php' method='POST'>";
            echo "<input type='hidden' name='id' value='" . $linha['id'] . "'>";
            echo "<input type='submit' value='Recuperar'></form>";

            // Verificar se foi eliminada pelo utilizador
        } elseif ($linha['apagado'] == 1) {

            echo "<p>Resposta eliminada pelo utilizador.</p>";

        }

        echo "<hr>";

        $numreg++;
    }

    echo "Total de Registos > " . $numreg;

    // ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
    mysqli_close($ligacao);

    ?>

    <br><br>

    <input type="button" value="Voltar ao Menu" onclick="window.location.href='login2.php';">

</body>

</html>