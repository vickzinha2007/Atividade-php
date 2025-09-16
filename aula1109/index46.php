<?php
function contarVogais($str) {
    $contador = 0;
    $vogais = ['a','e','i','o','u'];
    foreach (str_split(strtolower($str)) as $letra) {
        if (in_array($letra, $vogais)) $contador++;
    }
    return $contador;
}
echo contarVogais("Programacao") . "\n";
?>
