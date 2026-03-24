<?php
$n = isset($_GET['n']) ? (int)$_GET['n'] : 10;

$a = 0;
$b = 1;

echo "<h2>Serie Fibonacci</h2>";

for ($i = 0; $i < $n; $i++) {
    echo $a . " ";
    $temp = $a + $b;
    $a = $b;
    $b = $temp;
}
?>