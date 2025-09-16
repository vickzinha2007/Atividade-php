<?php
$letra = 'a';
$letra = strtolower($letra);

if (in_array($letra, ['a','e','i','o','u'])) {
    echo "$letra é vogal\n";
} else {
    echo "$letra é consoante\n";
}
?>
