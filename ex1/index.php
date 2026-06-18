<?php
    define("NOME", "Geo Modas");
    $produto = "Casaco";
    $preco = 189.90;
    $qtdComprada = 2;
    $totalCompra = $preco * $qtdComprada;

    echo NOME . "<li>Item: $produto <li>Valor Un.: R$ $preco <li>Qtd.: $qtdComprada <li>Total da Compra: = R$ $totalCompra";    
?>