<?php
session_start();
// validaçao das variaveis de sessao
if (
    (iseet($_SESSION['nick']) == true) or
    !(strcmp($_SESSION['nick'], "admin") == 0)
) {
    echo "Eroo no acesso!";
    // echo"meta http-equiv='refresh' content=';url=erro_access
    header('Location: erro_acesso.html');
}
?>