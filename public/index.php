<?php
require_once "../clases/Perfume.php";

echo "<h1>Proyecto Aroma - Pruebas de Encapsulamiento</h1>";

// 6a. Instanciar un objeto válido
echo "<h3>1. Creando un perfume con datos válidos:</h3>";
$perfume1 = new Perfume("Aroma Gold", 150000, 15, 100);

// 6d. Mostrar información mediante los métodos Getter
echo "<strong>Perfume registrado:</strong> " . $perfume1->getNombre() . "<br>";
echo "<strong>Precio:</strong> $" . number_format($perfume1->getPrecio()) . " COP<br>";
echo "<strong>Stock:</strong> " . $perfume1->getStock() . " unidades<br>";
echo "<strong>Presentación:</strong> " . $perfume1->getMililitros() . " ml<br>";

echo "<hr>";

// 6b y 6c. Probar Setters con datos inválidos para evidenciar validaciones
echo "<h3>2. Probando validaciones (Intentando ingresar datos incorrectos):</h3>";

// Intento 1: Precio negativo
$perfume1->setPrecio(-50000);

// Intento 2: Nombre vacío
$perfume1->setNombre("   ");

// Intento 3: Stock negativo
$perfume1->setStock(-5);

echo "<hr>";

// Estado final del objeto tras las pruebas
echo "<h3>3. Estado final del producto tras los intentos:</h3>";
echo "<strong>Nombre:</strong> " . $perfume1->getNombre() . "<br>";
echo "<strong>Precio:</strong> $" . number_format($perfume1->getPrecio()) . " COP<br>";
echo "<strong>Stock:</strong> " . $perfume1->getStock() . " unidades<br>";