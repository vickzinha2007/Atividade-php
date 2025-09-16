<?php
function fatorial($n) {
    $f = 1;
    for ($i = 1; $i <= $n; $i++) {
        $f *= $i;
    }
    return $f;
}
echo fatorial(5) . "\n";
?>
