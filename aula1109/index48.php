<?php
$matriz = [];
$valor = 1;

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $matriz[$i][$j] = $valor++;
    }
}
print_r($matriz);
?>
