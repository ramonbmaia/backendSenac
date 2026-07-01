<?php
    $totalCompra = 299.90;
    
    if ($totalCompra >= 500) {
        $multiplicador = 0.2; //20%
        $calculo = $totalCompra * $multiplicador;
        $desconto = $totalCompra - $calculo;

        echo "<p>----- Resumo da Compra ----- </p>";
        echo "<strong>Total:</strong> R$ $totalCompra <br>";
        echo "<strong>Desconto:</strong> R$ $calculo <br>";
        echo "<strong>Valor a pagar:</strong> R$ $desconto <br>";
        echo "<p>-----------------------------------</p>";
    } elseif ($totalCompra >= 200) {
        $multiplicador = 0.1; //10%
        $calculo = $totalCompra * $multiplicador;
        $desconto = $totalCompra - $calculo;

        echo "<p>----- Resumo da Compra ----- </p>";
        echo "<strong>Total:</strong> R$ $totalCompra <br>";
        echo "<strong>Desconto:</strong> R$ $calculo <br>";
        echo "<strong>Valor a pagar:</strong> R$ $desconto <br>";
        echo "<p>-----------------------------------</p>";
    } else {
        echo "<p>----- Resumo da Compra ----- </p>";
        echo "<strong>Valor a pagar:</strong> R$ $totalCompra <br>";
        echo "<strong><p>Compra sem desconto.</p></strong>";
        echo "<p>-----------------------------------</p>";
    }
?>