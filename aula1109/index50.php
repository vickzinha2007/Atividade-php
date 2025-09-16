<?php
function somaDiagonal($matriz) {
    $soma = 0;
    for ($i = 0; $i < 3; $i++) {
        $soma += $matriz[$i][$i];
    }
    return $soma;
}
echo "Soma da diagonal = " . somaDiagonal($matriz) . "\n";
?>
