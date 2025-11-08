<?php

namespace App\Models;

class Vehiculo {
    public $id;
    public $marca;
    public $modelo;
    public $anio;
    public $tipo;

    function __construct($id, $marca, $modelo, $anio, $tipo) {
        $this->id = $id;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->anio = $anio;
        $this->tipo = $tipo;
    }

}

?>