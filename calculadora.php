
<?php

echo "Elige una operación (+, -, *, /): ";
$operacion = trim(fgets(STDIN));

echo "Ingresa el primer número: ";
$a = floatval(trim(fgets(STDIN)));

echo "Ingresa el segundo número: ";
$b = floatval(trim(fgets(STDIN)));

if ($operacion == "+") {
    $resultado = $a + $b;
} elseif ($operacion == "-") {
    $resultado = $a - $b;
} elseif ($operacion == "*") {
    $resultado = $a * $b;
} elseif ($operacion == "/") {
    if ($b == 0) {
        $resultado = "Error: División por cero";
    } else {
        $resultado = $a / $b;
    }
} else {
    $resultado = "Operación no válida";
}

echo "Resultado: " . $resultado . PHP_EOL;
?>