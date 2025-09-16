<?php
$num = 36;
echo "Divisores de $num: \n";

for ($i = 1; $i <= $num; $i++) {
    if ($num % $i == 0) {
        echo "$i\n";
    }
}
?>
