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
    <h2>Bloquear Utilizadores</h2>

    <?php

    include 'includes/liga_bd.php';

    // Receber o identificador do utilizador
    $id = (int) ($_POST['id'] ?? 0);

    // Validar o identificador
    if ($id <= 0) {

        echo "<h4>Utilizador inválido!</h4>";

        // Impedir que o administrador bloqueie a própria conta
    } elseif ($id === (int) $_SESSION['id']) {

        echo "<h4>Não pode bloquear a própria conta!</h4>";

    } else {

        // Bloquear apenas utilizadores ativos
        $sql = "UPDATE t_user SET apagado = 1
                WHERE id = ?
                AND apagado = 0
                AND nick <> 'admin'";

        try {

            $stmt = mysqli_prepare($ligacao, $sql);

            mysqli_stmt_bind_param($stmt, "i", $id);

            if (mysqli_stmt_execute($stmt)) {

                if (mysqli_stmt_affected_rows($stmt) > 0) {

                    echo "<h4>Utilizador bloqueado com sucesso!</h4>";

                } else {

                    echo "<h4>Não foi possível bloquear este utilizador!</h4>";

                }

            } else {

                echo "<h4>Ocorreu um erro!</h4>";

            }

            mysqli_stmt_close($stmt);

        } catch (mysqli_sql_exception $e) {

            echo "<h4>Erro ao bloquear o utilizador!</h4>";

        }
    }

    mysqli_close($ligacao);

    ?>

    <br><br>

    <a href="gerir_u.php">Voltar</a>
    <br><br>
    <a href="login2.php">Voltar ao Menu</a>

</body>

</html>