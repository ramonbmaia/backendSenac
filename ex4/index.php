<?php
    $esta_logado = true;
    $mensagem = ($esta_logado) ? "Bem-vindo ao sistema!" : "Por favor, faça login!";

    echo "<marquee><h1>$mensagem</h1></marquee>";
?>