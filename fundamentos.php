<?php
// fundamentos.php
// Ejercicio 1: Fundamentos de PHP – Variables, Operaciones y Condicionales

$num1 = 8;
$num2 = 4;

$suma = $num1 + $num2;
$resta = $num1 - $num2;
$multiplicacion = $num1 * $num2;
$division = $num1 / $num2;

echo "<h2>Operaciones básicas en PHP</h2>";
echo "Número 1: $num1 <br>";
echo "Número 2: $num2 <br><br>";

echo "Suma: $suma <br>";
echo "Resta: $resta <br>";
echo "Multiplicación: $multiplicacion <br>";
echo "División: $division <br><br>";

if ($suma > 10) {
    echo "La suma es mayor que 10.";
} elseif ($suma < 10) {
    echo "La suma es menor que 10.";
} else {
    echo "La suma es igual a 10.";
}
?>