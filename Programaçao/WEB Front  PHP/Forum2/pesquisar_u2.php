<?php
// ESTUDO | Pesquisa administrativa
// Valida o nome da coluna por lista permitida e usa um parâmetro para o valor LIKE. A coluna não é um parâmetro SQL.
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

    <?php

    // ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
    include 'includes/liga_bd.php';

    // Proteger os dados apresentados no HTML
    function proteger($valor)
    {
        // ESTUDO: Escapa caracteres especiais para apresentar texto/atributos HTML sem os interpretar como código.
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }

    // Receber os dados da pesquisa
    // ESTUDO: O campo vem do formulário; só nomes presentes na lista permitida podem entrar no SQL.
    $campo = $_POST['campo'] ?? '';
    $valor = trim($_POST['valor'] ?? '');

    // Campos permitidos na pesquisa
    $camposPermitidos = [
        'nick',
        'nome',
        'email',
        'data_nasc'
    ];

    echo "<h2>Pesquisa de Utilizadores - " .
        proteger($campo) . " - " .
        proteger($valor) . "</h2>";

    // Validar os dados da pesquisa
    if (
        !in_array($campo, $camposPermitidos, true) ||
        $valor === ''
    ) {

        echo "<h4>Dados de pesquisa inválidos!</h4>";

    } else {

        // Preparar o valor para a pesquisa
        // ESTUDO: Os % fazem o LIKE procurar o texto em qualquer posição.
        $valorPesquisa = "%" . $valor . "%";

        // Preparar a instrução SQL
        $sql = "SELECT * FROM t_user
                WHERE $campo LIKE ?";

        // ESTUDO: O SQL contém marcadores ?. O prepare separa a instrução dos valores.
        $stmt = mysqli_prepare($ligacao, $sql);

        // ESTUDO: Liga os valores aos ? pela ordem do SQL: s = texto; i = inteiro.
        mysqli_stmt_bind_param($stmt, "s", $valorPesquisa);

        mysqli_stmt_execute($stmt);

        // ESTUDO: Obtém o conjunto de linhas devolvido por um SELECT preparado.
        $resultado = mysqli_stmt_get_result($stmt);

        // Contadores de utilizadores
        $numreg = 0;
        $numbloq = 0;

        // Percorrer os resultados da pesquisa
        // ESTUDO: Cada repetição lê uma linha; o ciclo acaba quando já não há resultados.
        while ($linha = mysqli_fetch_assoc($resultado)) {

            if ($linha['apagado'] == 1) {
                echo "<div style='background-color:lightblue'>";
            }

            echo "Id: " . proteger($linha['id']) . "<br>";
            echo "Nick: " . proteger($linha['nick']) . "<br>";
            echo "Nome: " . proteger($linha['nome']) . "<br>";
            echo "Email: " . proteger($linha['email']) . "<br>";
            echo "Data de Nascimento: " .
                proteger($linha['data_nasc']) . "<br>";

            // ESTUDO: foto contém um URL ou caminho, não o conteúdo da imagem. O navegador carrega esse endereço.
            if (!empty($linha['foto'])) {

                echo "Foto:<br><img src='" .
                    proteger($linha['foto']) .
                    "' height='100'><br>";

            }

            // Verificar se o utilizador está ativo
            if ($linha['apagado'] == 0) {

                // Impedir o bloqueio da conta do administrador
                if (
                    $linha['nick'] !== 'admin' &&
                    (int) $linha['id'] !== (int) $_SESSION['id']
                ) {
                    ?>

                    <form action="bloquear_u.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo (int) $linha['id']; ?>">
                        <br>
                        <input type="submit" value="Bloquear">
                    </form><br>

                    <?php
                }

            } else {

                $numbloq++;

                ?>

                <form action="desbloquear_u.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo (int) $linha['id']; ?>">
                    <br>
                    <input type="submit" value="Desbloquear">
                </form><br>

                <?php

                echo "</div>";
            }

            ?>

            <form action="alterar_u.php" method="POST">
                <input type="hidden" name="id" value="<?php echo (int) $linha['id']; ?>">
                <br>
                <input type="submit" value="Alterar">
            </form><br>

            <?php

            echo "<hr>";

            $numreg++;
        }

        if ($numreg == 0) {
            echo "<h4>Nenhum utilizador encontrado!</h4>";
        }

        echo "N. total de utilizadores > " . $numreg;
        echo "<br>N. de utilizadores bloqueados > " . $numbloq;

        mysqli_stmt_close($stmt);
    }

    // ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
    mysqli_close($ligacao);

    ?>

    <br><br>

    <input type="button" value="Nova Pesquisa" onclick="window.location.href='pesquisar_u.php';">

    <input type="button" value="Voltar ao Menu" onclick="window.location.href='login2.php';">

</body>

</html>