<?php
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
    <h2>Meus Posts</h2>

    <?php

    include 'includes/liga_bd.php';

    // Proteger os dados apresentados no HTML
    function proteger($valor)
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }

    // Identificar o utilizador através da sessão
    $id_user = (int) $_SESSION['id'];

    // Consultar apenas os posts do próprio utilizador
    $sql = "SELECT * FROM t_post WHERE id_user = ?";

    $stmt = mysqli_prepare($ligacao, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id_user);

    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    $numreg = 0;

    // Percorrer todos os posts do utilizador
    while ($linha = mysqli_fetch_assoc($resultado)) {

        echo "<h3>Id: " . proteger($linha['id']) . "</h3>";
        echo "<b>Tema:</b> " . proteger($linha['tema']) . "<br>";
        echo "<b>Título:</b> " . proteger($linha['titulo']) . "<br>";
        echo "<b>Texto:</b> " . proteger($linha['texto']) . "<br>";

        // Apresentar a imagem apenas se existir
        if (!empty($linha['foto'])) {

            echo "<b>Foto:</b><br><img src='" .
                proteger($linha['foto']) .
                "' height='100'><br>";

        }

        // Verificar se o post está ativo
        if ($linha['apagado'] == 0) {

            echo "<p>Estado: Ativo</p>";

            ?>

            <form action="eliminar_p.php" method="POST">

                <input type="hidden" name="id" value="<?php echo (int) $linha['id']; ?>">

                <br>

                <input type="submit" value="Eliminar Post">

            </form><br>

            <?php

            // Verificar se foi eliminado pelo utilizador
        } elseif ($linha['apagado'] == 1) {

            echo "<p>Estado: Eliminado</p>";

            ?>

            <form action="recuperar_p.php" method="POST">

                <input type="hidden" name="id" value="<?php echo (int) $linha['id']; ?>">

                <br>

                <input type="submit" value="Recuperar Post">

            </form><br>

            <?php

            // Verificar se foi bloqueado pelo administrador
        } elseif ($linha['apagado'] > 1) {

            echo "<h4 style='color: #ff626f;'>
                  Post bloqueado pelo administrador!
                  </h4>";

        }

        echo "<hr>";

        $numreg++;
    }

    // Verificar se o utilizador tem posts
    if ($numreg == 0) {

        echo "<h4>Ainda não publicaste nenhum post!</h4>";

    }

    echo "N. de Postagens > " . $numreg;

    mysqli_stmt_close($stmt);
    mysqli_close($ligacao);

    ?>

    <br><br>

    <input type="button" value="Voltar" onclick="window.location.href='login2.php';">

</body>

</html>