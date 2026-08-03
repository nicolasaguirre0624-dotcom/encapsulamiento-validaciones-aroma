<?php

class Perfume 
{
    // 1 y 2. Atributos privados (Encapsulamiento)
    private string $nombre;
    private float $precio;
    private int $stock;
    private int $mililitros;

    // 3. Constructor
    public function __construct(string $nombre, float $precio, int $stock, int $mililitros)
    {
        $this->setNombre($nombre);
        $this->setPrecio($precio);
        $this->setStock($stock);
        $this->setMililitros($mililitros);
    }

    // 4 y 5. Getters, Setters y REGLAS DE VALIDACIÓN

    // --- NOMBRE ---
    public function getNombre(): string {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void {
        // Regla 1: No puede estar vacío
        if (trim($nombre) !== "") {
            $this->nombre = $nombre;
        } else {
            echo "<p style='color:red;'>Error: El nombre del perfume no puede estar vacío.</p>";
            $this->nombre = "Sin nombre";
        }
    }

    // --- PRECIO ---
    public function getPrecio(): float {
        return $this->precio;
    }

    public function setPrecio(float $precio): void {
        // Regla 2: El precio debe ser mayor a 0
        if ($precio > 0) {
            $this->precio = $precio;
        } else {
            echo "<p style='color:red;'>Error: El precio ($precio) debe ser mayor a 0.</p>";
            $this->precio = 0;
        }
    }

    // --- STOCK ---
    public function getStock(): int {
        return $this->stock;
    }

    public function setStock(int $stock): void {
        // Regla 3: El stock no puede ser negativo
        if ($stock >= 0) {
            $this->stock = $stock;
        } else {
            echo "<p style='color:red;'>Error: El stock ($stock) no puede ser negativo.</p>";
            $this->stock = 0;
        }
    }

    // --- MILILITROS ---
    public function getMililitros(): int {
        return $this->mililitros;
    }

    public function setMililitros(int $mililitros): void {
        if ($mililitros > 0) {
            $this->mililitros = $mililitros;
        } else {
            echo "<p style='color:red;'>Error: Los mililitros deben ser mayores a 0.</p>";
            $this->mililitros = 0;
        }
    }
}