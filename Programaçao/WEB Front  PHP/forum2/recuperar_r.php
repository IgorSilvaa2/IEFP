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
    <h2>Recuperar Resposta</h2>

    <?php

    include 'includes/liga_bd.php';

    // Receber o identificador da resposta
    $id = (int) ($_POST['id'] ?? 0);

    // Identificar o utilizador através da sessão
    $id_user = (int) $_SESSION['id'];

    // Validar o identificador
    if ($id <= 0) {

        echo "<h4>Resposta inválida!</h4>";

    } else {

        // Recuperar apenas respostas eliminadas pelo próprio utilizador
        $sql = "UPDATE t_resp SET apagado = 0
                WHERE id = ?
                AND id_user = ?
                AND apagado = 1";

        try {

            $stmt = mysqli_prepare($ligacao, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ii",
                $id,
                $id_user
            );

            if (mysqli_stmt_execute($stmt)) {

                if (mysqli_stmt_affected_rows($stmt) > 0) {

                    echo "<h4>Resposta recuperada com sucesso!</h4>";

                } else {

                    echo "<h4>Não foi possível recuperar esta resposta!</h4>";

                }

            } else {

                echo "<h4>Ocorreu um erro!</h4>";

            }

            mysqli_stmt_close($stmt);

        } catch (mysqli_sql_exception $e) {

            echo "<h4>Erro ao recuperar a resposta!</h4>";

        }
    }

    mysqli_close($ligacao);

    ?>

    <br><br>

    <a href="minhas_r.php">Voltar</a>
    <br><br>
    <a href="login2.php">Voltar ao Menu</a>

</body>

</html>