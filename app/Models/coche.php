<?php

namespace App\Models;

class Coche extends Vehiculo {

    public $puertas;

    function __construct($id, $marca, $modelo, $anio, $tipo, $puertas) {
        parent::__construct($id, $marca, $modelo, $anio, $tipo);
        $this->puertas = $puertas;
    }

}

?>