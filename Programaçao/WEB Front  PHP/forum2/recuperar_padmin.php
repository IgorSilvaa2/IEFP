<?php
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
    <h2>Recuperar Post - ADMIN</h2>

    <?php

    include 'includes/liga_bd.php';

    // Receber o identificador do post
    $id = (int) ($_POST['id'] ?? 0);

    // Validar o identificador
    if ($id <= 0) {

        echo "<h4>Post inválido!</h4>";

    } else {

        // Recuperar apenas posts bloqueados pelo administrador
        $sql = "UPDATE t_post SET apagado = 0
                WHERE id = ?
                AND apagado BETWEEN 2 AND 6";

        try {

            $stmt = mysqli_prepare($ligacao, $sql);

            mysqli_stmt_bind_param($stmt, "i", $id);

            if (mysqli_stmt_execute($stmt)) {

                if (mysqli_stmt_affected_rows($stmt) > 0) {

                    echo "<h4>Post recuperado com sucesso!</h4>";

                } else {

                    echo "<h4>Não foi possível recuperar este post!</h4>";

                }

            } else {

                echo "<h4>Ocorreu um erro!</h4>";

            }

            mysqli_stmt_close($stmt);

        } catch (mysqli_sql_exception $e) {

            echo "<h4>Erro ao recuperar o post!</h4>";

        }
    }

    mysqli_close($ligacao);

    ?>

    <br><br>

    <a href="gerir_p.php">Voltar</a>
    <br><br>
    <a href="login2.php">Voltar ao Menu</a>

</body>

</html>