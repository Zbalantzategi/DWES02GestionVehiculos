<?php
    //Esto puede dar error?
    namespace App\Views;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>
        <?php
            session_start();
            $listaVehiculos = $_SESSION["VEHICULOS"];
            print_r($listaVehiculos);
        ?>
    </p>

    <a href="../../public/index.html">Volver</a>
</body>
</html>