<?php
// ESTUDO | Respostas do utilizador
// Consulta respostas do próprio utilizador. Os formulários enviam o ID da resposta, mas a autorização é verificada no PHP de destino.
// ESTUDO: Verifica a sessão no servidor antes de mostrar ou modificar dados privados.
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
    <h2>Minhas Respostas</h2>
    <?php
    // ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
    require 'includes/liga_bd.php';

    // Proteger os dados apresentados no HTML
    function proteger($valor) {
        // ESTUDO: Escapa caracteres especiais para apresentar texto/atributos HTML sem os interpretar como código.
        return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    // Consultar apenas as respostas do utilizador autenticado
    // ESTUDO: O autor é obtido da sessão, não de um campo que o utilizador possa modificar.
    $id_user = (int) $_SESSION['id'];
    $sql = "SELECT id, texto, foto, apagado FROM t_resp WHERE id_user = ?";
    // ESTUDO: O SQL contém marcadores ?. O prepare separa a instrução dos valores.
    $stmt = mysqli_prepare($ligacao, $sql);
    // ESTUDO: Liga os valores aos ? pela ordem do SQL: s = texto; i = inteiro.
    mysqli_stmt_bind_param($stmt, "i", $id_user);
    mysqli_stmt_execute($stmt);
    // ESTUDO: Obtém o conjunto de linhas devolvido por um SELECT preparado.
    $resultado = mysqli_stmt_get_result($stmt);
    $numreg = 0;

    // ESTUDO: Cada repetição lê uma linha; o ciclo acaba quando já não há resultados.
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $id = (int) $linha['id'];
        $estado = (int) $linha['apagado'];
        echo "<h3>Id: " . $id . "</h3>";
        echo "<b>Texto:</b> " . proteger($linha['texto']) . "<br>";
        // ESTUDO: foto contém um URL ou caminho, não o conteúdo da imagem. O navegador carrega esse endereço.
        if (!empty($linha['foto'])) {
            echo "<b>Foto:</b><br><img src='" . proteger($linha['foto']) . "' height='100' alt='Foto da resposta'><br>";
        }

        if ($estado === 0) {
            echo "<p>Estado: Ativa</p>";
            ?>
            <form action="eliminar_r.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <input type="submit" value="Eliminar Resposta">
            </form>
            <?php
        } elseif ($estado === 1) {
            echo "<p>Estado: Eliminada</p>";
            ?>
            <form action="recuperar_r.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <input type="submit" value="Recuperar Resposta">
            </form>
            <?php
        } elseif ($estado > 1) {
            echo "<h4 style='color: #ff626f;'>Resposta bloqueada pelo administrador!</h4>";
        }
        echo "<hr>";
        $numreg++;
    }

    if ($numreg === 0) {
        echo "<h4>Ainda não publicaste nenhuma resposta!</h4>";
    }
    echo "N. de Respostas > " . $numreg;
    mysqli_stmt_close($stmt);
    // ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
    mysqli_close($ligacao);
    ?>
    <br><br>
    <input type="button" value="Voltar ao Menu" onclick="window.location.href='login2.php';">
</body>
</html>

