<?php
declare(strict_types=1);

use App\Controllers\VehicleController;

require __DIR__ ."/../vendor/autoload.php";

session_start();


function request(): void
{
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    $controller = new VehicleController();

    if ($method ==='GET') {
        $id = $_GET['id'] ?? null;
        $vehiculo = $controller->getById($id);
        if($vehiculo) {
            $_SESSION['VEHICULO'] = $vehiculo;
            header('Location: ../app/Views/vehiculo_get.php');
        }
    } else if ($method === 'POST') {
        $vehiculoData = $_POST['jsonPost'] ?? null;
        $vehiculos = $controller->store($vehiculoData);
        if($vehiculos) {
            $_SESSION['VEHICULOS'] = $vehiculos;
            header('Location: ../app/Views/vehiculo_post.php');
        }
    }
}

request();
