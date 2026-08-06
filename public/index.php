<?php
require_once "../clases/Perfume.php";

echo "<h1>Proyecto Aroma - Pruebas de Encapsulamiento</h1>";

echo "<h2>1. Creando un perfume con datos válidos:</h2>";
$perfume1 = new Perfume("Aroma Gold", 150000, 15, 100);


echo "<strong>Perfume registrado:</strong> " . $perfume1->getNombre() . "<br>";
echo "<strong>Precio:</strong> $" . number_format($perfume1->getPrecio()) . " COP<br>";
echo "<strong>Stock:</strong> " . $perfume1->getStock() . " unidades<br>";
echo "<strong>Presentación:</strong> " . $perfume1->getMililitros() . " ml<br>";

echo "<hr>";


echo "<h2>2. Probando validaciones (Intentando ingresar datos incorrectos:</h2>";

$perfume1->setPrecio(-50000);


$perfume1->setNombre("   ");


$perfume1->setStock(-5);

echo "<hr>";

echo "<h2>3. Estado final del producto tras los intentos:</h2>";
echo "<strong>Nombre:</strong> " . $perfume1->getNombre() . "<br>";
echo "<strong>Precio:</strong> $" . number_format($perfume1->getPrecio()) . " COP<br>";
echo "<strong>Stock:</strong> " . $perfume1->getStock() . " unidades<br>";