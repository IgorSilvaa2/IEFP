<?php
// ESTUDO | Bloqueio administrativo de resposta
// Guarda o ID do motivo (2 a 6) em apagado apenas para uma resposta ativa.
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
    <h2>Bloquear Respostas - ADMIN</h2>

    <?php

    // ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
    include 'includes/liga_bd.php';

    // Receber os dados do formulário
    // ESTUDO: Recebe o identificador enviado pelo formulário e converte-o em inteiro.
    $id = (int) ($_POST['id'] ?? 0);
    $motivo = (int) ($_POST['motivo'] ?? 0);

    // Validar o identificador e o motivo
    if ($id <= 0 || $motivo < 2 || $motivo > 6) {

        echo "<h4>Dados inválidos ou motivo incorreto!</h4>";

    } else {

        // Bloquear apenas respostas ativas
        $sql = "UPDATE t_resp SET apagado = ?
                WHERE id = ?
                AND apagado = 0";

        try {

            // ESTUDO: O SQL contém marcadores ?. O prepare separa a instrução dos valores.
            $stmt = mysqli_prepare($ligacao, $sql);

            // ESTUDO: Liga os valores aos ? pela ordem do SQL: s = texto; i = inteiro.
            mysqli_stmt_bind_param(
                $stmt,
                "ii",
                $motivo,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {

                // ESTUDO: Confirma que a operação alterou/inseriu uma linha; executar sem erro não basta.
                if (mysqli_stmt_affected_rows($stmt) > 0) {

                    echo "<h4>Resposta bloqueada com sucesso!</h4>";

                } else {

                    echo "<h4>Não foi possível bloquear esta resposta!</h4>";

                }

            } else {

                echo "<h4>Ocorreu um erro!</h4>";

            }

            mysqli_stmt_close($stmt);

        } catch (mysqli_sql_exception $e) {

            echo "<h4>Erro ao bloquear a resposta!</h4>";

        }
    }

    // ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
    mysqli_close($ligacao);

    ?>

    <br><br>

    <a href="gerir_r.php">Voltar</a>
    <br><br>
    <a href="login2.php">Voltar ao Menu</a>

</body>

</html>