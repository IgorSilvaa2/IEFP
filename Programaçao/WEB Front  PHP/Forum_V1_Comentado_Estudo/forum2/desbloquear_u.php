<?php
// ESTUDO | Desbloquear conta
// Altera apagado de 1 para 0, permitindo que a conta volte a iniciar sessão.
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
    <h2>Desbloquear Utilizadores</h2>

    <?php

    // ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
    include 'includes/liga_bd.php';

    // Receber o identificador do utilizador
    // ESTUDO: Recebe o identificador enviado pelo formulário e converte-o em inteiro.
    $id = (int) ($_POST['id'] ?? 0);

    // Validar o identificador
    if ($id <= 0) {

        echo "<h4>Utilizador inválido!</h4>";

    } else {

        // Desbloquear apenas utilizadores bloqueados
        $sql = "UPDATE t_user SET apagado = 0
                WHERE id = ?
                AND apagado = 1";

        try {

            // ESTUDO: O SQL contém marcadores ?. O prepare separa a instrução dos valores.
            $stmt = mysqli_prepare($ligacao, $sql);

            // ESTUDO: Liga os valores aos ? pela ordem do SQL: s = texto; i = inteiro.
            mysqli_stmt_bind_param($stmt, "i", $id);

            if (mysqli_stmt_execute($stmt)) {

                // ESTUDO: Confirma que a operação alterou/inseriu uma linha; executar sem erro não basta.
                if (mysqli_stmt_affected_rows($stmt) > 0) {

                    echo "<h4>Utilizador desbloqueado com sucesso!</h4>";

                } else {

                    echo "<h4>Não foi possível desbloquear este utilizador!</h4>";

                }

            } else {

                echo "<h4>Ocorreu um erro!</h4>";

            }

            mysqli_stmt_close($stmt);

        } catch (mysqli_sql_exception $e) {

            echo "<h4>Erro ao desbloquear o utilizador!</h4>";

        }
    }

    // ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
    mysqli_close($ligacao);

    ?>

    <br><br>

    <a href="gerir_u.php">Voltar</a>
    <br><br>
    <a href="login2.php">Voltar ao Menu</a>

</body>

</html>