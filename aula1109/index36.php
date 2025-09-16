<?php
$nums = [4, 10, 7, 25, 13];
$contador = 0;

foreach ($nums as $n) {
    if ($n % 2 == 0) $contador++;
}
echo "Quantidade de pares: $contador\n";
?>
