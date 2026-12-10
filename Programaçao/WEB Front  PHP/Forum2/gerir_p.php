<?php
// ESTUDO | Moderação de posts
// Consulta posts, autores e motivos. Apresenta bloqueio para ativos e recuperação administrativa para estados 2 a 6.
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
    <h2>Gerir Posts</h2>
    <?php
    // ESTUDO: Carrega o ficheiro que cria a variável $ligacao para esta página.
    require 'includes/liga_bd.php';

    // Proteger os dados apresentados no HTML
    function proteger($valor)
    {
        // ESTUDO: Escapa caracteres especiais para apresentar texto/atributos HTML sem os interpretar como código.
        return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    // Consultar os motivos administrativos uma única vez
    $sqlMotivos = "SELECT id, motivo FROM t_motivo WHERE id BETWEEN 2 AND 6 ORDER BY id";
    $resultadoMotivos = mysqli_query($ligacao, $sqlMotivos);
    $motivos = [];
    while ($motivo = mysqli_fetch_assoc($resultadoMotivos)) {
        $motivos[] = $motivo;
    }

    // Consultar os posts e respetivos autores
    $sql = "SELECT t_post.*, t_user.nick FROM t_post
            LEFT JOIN t_user ON t_post.id_user = t_user.id";
    $resultado = mysqli_query($ligacao, $sql);
    $numreg = 0;

    // ESTUDO: Cada repetição lê uma linha; o ciclo acaba quando já não há resultados.
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $id = (int) $linha['id'];
        $estado = (int) $linha['apagado'];
        echo "<h3>Id: " . $id . "</h3>";
        echo "<b>Tema:</b> " . proteger($linha['tema']) . "<br>";
        echo "<b>Título:</b> " . proteger($linha['titulo']) . "<br>";
        echo "<b>Texto:</b> " . proteger($linha['texto']) . "<br>";
        // ESTUDO: foto contém um URL ou caminho, não o conteúdo da imagem. O navegador carrega esse endereço.
        if (!empty($linha['foto'])) {
            echo "<b>Foto:</b><br><img src='" . proteger($linha['foto']) . "' height='100' alt='Foto do post'><br>";
        }
        echo "<h3>Nick: " . proteger($linha['nick'] ?? 'Desconhecido') . "</h3>";

        if ($estado === 0) {
            ?>
            <form action="bloquear_padmin.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                Motivo: <select name="motivo" required>
                    <?php foreach ($motivos as $motivo) { ?>
                        <option value="<?php echo (int) $motivo['id']; ?>"><?php echo proteger($motivo['motivo']); ?></option>
                    <?php } ?>
                </select><br><br>
                <input type="submit" value="Bloquear">
            </form>
            <?php
        } elseif ($estado >= 2 && $estado <= 6) {
            ?>
            <form action="recuperar_padmin.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <input type="submit" value="Recuperar">
            </form>
            <?php
        } elseif ($estado === 1) {
            echo "<p>Post eliminado pelo utilizador.</p>";
        }
        echo "<hr>";
        $numreg++;
    }
    if ($numreg === 0) {
        echo "<h4>Nenhum post encontrado!</h4>";
    }
    echo "Total de Registos > " . $numreg;
    // ESTUDO: Fecha a ligação quando já não há consultas a executar neste ficheiro.
    mysqli_close($ligacao);
    ?>
    <br><br>
    <input type="button" value="Voltar ao Menu" onclick="window.location.href='login2.php';">
</body>

</html>