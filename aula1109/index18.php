<?php
$a = 10;
$b = 5;
$operacao = "+"; // pode ser + - * /

switch ($operacao) {
    case "+": echo "Resultado: " . ($a + $b) . "\n"; break;
    case "-": echo "Resultado: " . ($a - $b) . "\n"; break;
    case "*": echo "Resultado: " . ($a * $b) . "\n"; break;
    case "/": echo "Resultado: " . ($a / $b) . "\n"; break;
    default: echo "Operação inválida\n";
}
?>
