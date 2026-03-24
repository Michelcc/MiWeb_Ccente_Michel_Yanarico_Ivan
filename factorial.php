<?php
$numero = isset($_GET['n']) ? (int)$_GET['n'] : 0;
$factorial = 1;

for ($i = 1; $i <= $numero; $i++) {
    $factorial *= $i;
}

echo "Factorial: " . $factorial;
?>