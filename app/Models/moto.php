<?php

namespace App\Models;

class Moto extends Vehiculo {
    public $sidecar;

    function __construct($id, $marca, $modelo, $anio, $tipo, $sidecar) {
        parent::__construct($id, $marca, $modelo, $anio, $tipo);
        $this->sidecar = $sidecar;
    }
}


?>