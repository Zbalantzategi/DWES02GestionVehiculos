<?php

namespace App\Controllers;

use App\Models\Vehiculo;
use App\Models\Moto;
use App\Models\Coche;

class VehicleController
{

    public function store($vehiculoData): array
    {
        $listaVehiculos = $this->leerVehiculos();
        $vehiculoDataArray = json_decode($vehiculoData, true);
        if ($vehiculoDataArray['tipo']==='coche') {
            $Nuevovehiculo = new Coche($vehiculoDataArray['id'], $vehiculoDataArray['marca'], $vehiculoDataArray['modelo'], $vehiculoDataArray['anio'], $vehiculoDataArray['tipo'], $vehiculoDataArray['puertas']);
            $listaVehiculos[] = $Nuevovehiculo;
        } else if ($vehiculoDataArray['tipo'] === 'moto') {
            $Nuevovehiculo = new Moto($vehiculoDataArray['id'], $vehiculoDataArray['marca'], $vehiculoDataArray['modelo'], $vehiculoDataArray['anio'], $vehiculoDataArray['tipo'], $vehiculoDataArray['sidecar']);
            $listaVehiculos[] = $Nuevovehiculo;
        }

        return $listaVehiculos;
    }

    public function getById($id): ?Vehiculo
    {
        $listaVehiculos = $this->leerVehiculos();
        foreach ($listaVehiculos as $vehiculo) {
            if ($vehiculo->id == $id) {
                return $vehiculo;
            }
        }

        return null;
    }

    private function leerVehiculos()
    {
        require_once __DIR__ . '/../Models/vehiculos_bbdd.php';

        $listaVehiculos = [];

        foreach (VEHICULOS as $vehiculo) {
            $Nuevovehiculo = null;

            if ($vehiculo['tipo'] === 'coche') {
                $Nuevovehiculo = new Coche($vehiculo['id'], $vehiculo['marca'], $vehiculo['modelo'], $vehiculo['anio'], $vehiculo['tipo'], $vehiculo['puertas']);
            } else if ($vehiculo['tipo'] === 'moto') {
                $Nuevovehiculo = new Moto($vehiculo['id'], $vehiculo['marca'], $vehiculo['modelo'], $vehiculo['anio'], $vehiculo['tipo'], $vehiculo['sidecar']);
            }

            $listaVehiculos[] = $Nuevovehiculo;
        }




        return $listaVehiculos;
    }
}
