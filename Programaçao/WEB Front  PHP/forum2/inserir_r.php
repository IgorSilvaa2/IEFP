<?php
include 'includes/valida.php';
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
    <h2>Responder Posts</h2>

    <?php

    include 'includes/liga_bd.php';

    // Proteger os dados apresentados no HTML
    function proteger($valor)
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }

    // Receber o identificador do post
    $id_post = (int) ($_POST['id_post'] ?? 0);

    // Procurar o post e o respetivo autor
    $sql = "SELECT t_post.*, t_user.nick
            FROM t_post
            LEFT JOIN t_user ON t_post.id_user = t_user.id
            WHERE t_post.id = ? AND t_post.apagado = 0";

    $stmt = mysqli_prepare($ligacao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_post);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);
    $linha = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($stmt);

    // Verificar se o post existe
    if (!$linha) {

        echo "<h4>Post inexistente ou indisponível!</h4>";

    } else {

        // Apresentar os dados do post
        echo "Id: " . proteger($linha['id']) . "<br><br>";
        echo "Tema: " . proteger($linha['tema']) . "<br>";
        echo "Título: " . proteger($linha['titulo']) . "<br>";
        echo "Texto: " . proteger($linha['texto']) . "<br>";

        if (!empty($linha['foto'])) {
            echo "Foto:<br><img src='" .
                proteger($linha['foto']) .
                "' height='100'><br>";
        }

        echo "Nick: " . proteger($linha['nick'] ?? 'Desconhecido');
        echo "<br><br>";

        // Procurar as respostas e os respetivos autores
        $sql2 = "SELECT t_resp.*, t_user.nick
                 FROM t_resp
                 LEFT JOIN t_user ON t_resp.id_user = t_user.id
                 WHERE t_resp.apagado = 0 AND t_resp.id_post = ?";

        $stmt2 = mysqli_prepare($ligacao, $sql2);
        mysqli_stmt_bind_param($stmt2, "i", $id_post);
        mysqli_stmt_execute($stmt2);

        $resultado2 = mysqli_stmt_get_result($stmt2);

        $numresp = 0;

        echo "<table width='80%' align='center' border='1'>";

        while ($linha2 = mysqli_fetch_assoc($resultado2)) {

            echo "<tr>";
            echo "<td>" . proteger($linha2['texto']) . "</td>";

            echo "<td>";

            if (!empty($linha2['foto'])) {
                echo "<img src='" .
                    proteger($linha2['foto']) .
                    "' height='100'>";
            }

            echo "</td>";

            echo "<td>" .
                proteger($linha2['nick'] ?? 'Desconhecido') .
                "</td>";

            echo "</tr>";

            $numresp++;
        }

        echo "<tr><td colspan='3' align='center'>
              Total de respostas: " . $numresp . "</td></tr>";

        echo "</table>";

        mysqli_stmt_close($stmt2);

        ?>

        <h2>Responder ao Post</h2>

        <form action="inserir_r2.php" method="POST" name="f1">

            <input type="hidden" name="id_post" value="<?php echo $id_post; ?>">

            Texto:
            <textarea cols="80" rows="4" name="texto" maxlength="300" required></textarea>

            Foto (URL):
            <textarea cols="80" rows="4" name="foto" maxlength="300"></textarea>

            <br><br>

            <input type="submit" value="Responder">
            <input type="reset" value="Limpar">

        </form>

        <?php
    }

    mysqli_close($ligacao);
    ?>

    <br><br>

    <input type="button" value="Voltar" onclick="window.location.href='listar_p.php';">

</body>

</html>