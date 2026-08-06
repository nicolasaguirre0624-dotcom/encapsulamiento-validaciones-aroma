<?php

class Perfume
{
    protected $nombre;
    protected $marca;
    protected $precio;
    protected $mililitros;

    public function __construct($nombre = "", $marca = "", $precio = 0, $mililitros = 0)
    {
        $this->nombre = $nombre;
        $this->marca = $marca;
        $this->precio = $precio;
        $this->mililitros = $mililitros;
    }

    protected function getNombre()
    {
        return $this->nombre;
    }

    protected function getMarca()
    {
        return $this->marca;
    }

    protected function getPrecio()
    {
        return $this->precio;
    }

    protected function getMililitros()
    {
        return $this->mililitros;
    }

    public function obtenerDatos()
    {
        return "Perfume: " . $this->nombre . " | Marca: " . $this->marca . " | Precio: $" . $this->precio . " | Contenido: " . $this->mililitros . "ml<br>";
    }
}