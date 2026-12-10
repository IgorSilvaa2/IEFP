<?php
// ESTUDO | Gestão de utilizadores
// Lista contas, conta bloqueados e apresenta ações administrativas. Não apresenta botão de bloqueio para o admin.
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
    <h2>Gerir Utilizadores</h2>

    <?php

    // ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
    include 'includes/liga_bd.php';

    // Proteger os dados apresentados no HTML
    function proteger($valor)
    {
        // ESTUDO: Escapa caracteres especiais para apresentar texto/atributos HTML sem os interpretar como código.
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }

    // Consultar os utilizadores
    $sql = "SELECT * FROM t_user";

    $resultado = mysqli_query($ligacao, $sql);

    // Contadores de utilizadores
    $numreg = 0;
    $numbloq = 0;

    // Percorrer todos os utilizadores
    // ESTUDO: Cada repetição lê uma linha; o ciclo acaba quando já não há resultados.
    while ($linha = mysqli_fetch_assoc($resultado)) {

        if ($linha['apagado'] == 1) {
            echo "<div style='background-color:lightblue'>";
        }

        echo "Id: " . proteger($linha['id']) . "<br>";
        echo "Nick: " . proteger($linha['nick']) . "<br>";
        echo "Nome: " . proteger($linha['nome']) . "<br>";
        echo "Email: " . proteger($linha['email']) . "<br>";
        echo "Data de Nascimento: " . proteger($linha['data_nasc']) . "<br>";

        // ESTUDO: foto contém um URL ou caminho, não o conteúdo da imagem. O navegador carrega esse endereço.
        /* ANTIGO SO VERIFICA URL 
        
        if (!empty($linha['foto'])) {
            echo "Foto:<br><img src='pics/" .
                proteger($linha['foto']) .
                "' height='100'><br>";
        }*/

        if (!empty($linha['foto'])) {
            $caminhoFoto = str_starts_with($linha['foto'], 'http')
                ? $linha['foto']
                : 'pics/' . $linha['foto'];

            echo "Foto:<br><img src='" . proteger($caminhoFoto) . "' height='100'><br>";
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

    echo "N. total de utilizadores > " . $numreg;
    echo "<br>N. de utilizadores bloqueados > " . $numbloq;

    // ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
    mysqli_close($ligacao);

    ?>

    <br><br>

    <input type="button" value="Voltar ao Menu" onclick="window.location.href='login2.php';">

</body>

</html>