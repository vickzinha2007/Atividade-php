<?php
$n = 10;
$a = 0;
$b = 1;

echo "$a\n$b\n";

for ($i = 3; $i <= $n; $i++) {
    $c = $a + $b;
    echo "$c\n";
    $a = $b;
    $b = $c;
}
?>
