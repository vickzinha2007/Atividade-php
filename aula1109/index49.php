<?php
$soma = 0;
foreach ($matriz as $linha) {
    foreach ($linha as $valor) {
        $soma += $valor;
    }
}
echo "Soma da matriz = $soma\n";
?>
