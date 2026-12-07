<?php
// ESTUDO | Eliminação lógica de post
// Altera apagado de 0 para 1 apenas no post pertencente à sessão. Não executa DELETE.
// ESTUDO: Verifica a sessão no servidor antes de mostrar ou modificar dados privados.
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
    <h2>Eliminar Post</h2>

    <?php

    // ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
    include 'includes/liga_bd.php';

    // Receber o identificador do post
    // ESTUDO: Recebe o identificador enviado pelo formulário e converte-o em inteiro.
    $id = (int) ($_POST['id'] ?? 0);

    // Identificar o utilizador através da sessão
    // ESTUDO: O autor é obtido da sessão, não de um campo que o utilizador possa modificar.
    $id_user = (int) $_SESSION['id'];

    // Validar o identificador
    if ($id <= 0) {

        echo "<h4>Post inválido!</h4>";

    } else {

        // Eliminar apenas posts ativos do próprio utilizador
        $sql = "UPDATE t_post SET apagado = 1
                WHERE id = ?
                AND id_user = ?
                AND apagado = 0";

        try {

            // ESTUDO: O SQL contém marcadores ?. O prepare separa a instrução dos valores.
            $stmt = mysqli_prepare($ligacao, $sql);

            // ESTUDO: Liga os valores aos ? pela ordem do SQL: s = texto; i = inteiro.
            mysqli_stmt_bind_param(
                $stmt,
                "ii",
                $id,
                $id_user
            );

            if (mysqli_stmt_execute($stmt)) {

                // ESTUDO: Confirma que a operação alterou/inseriu uma linha; executar sem erro não basta.
                if (mysqli_stmt_affected_rows($stmt) > 0) {

                    echo "<h4>Post eliminado com sucesso!</h4>";

                } else {

                    echo "<h4>Não foi possível eliminar este post!</h4>";

                }

            } else {

                echo "<h4>Ocorreu um erro!</h4>";

            }

            mysqli_stmt_close($stmt);

        } catch (mysqli_sql_exception $e) {

            echo "<h4>Erro ao eliminar o post!</h4>";

        }
    }

    // ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
    mysqli_close($ligacao);

    ?>

    <br><br>

    <a href="meus_p.php">Voltar</a>
    <br><br>
    <a href="login2.php">Voltar ao Menu</a>

</body>

</html>