<?php
//mis datos
$nombre ="eliseo";
$apellido= "saico solano";
$fechaNacimiento = "2005";
$añoActual ="2026";
$edad = $añoActual - $fechaNacimiento;
$cuantasLetrasEnApellido = strlen($apellido);
$iniciales = substr($apellido, 0, 2);
$codigo = $iniciales . $añoActual;
$frutas = ["manzana", "mandarina", "pera", "grandailla", "tuna"];
//las operaciones
echo "NOMBRE: " . $nombre . "<br>";
echo "APELLIDOS: " . $apellido . "<br>";
echo "EDAD: " . $edad . " años <br>";
echo "LETRAS EN APELLIDO: " . $cuantasLetrasEnApellido . "<br>";
echo "TU CODIGO ES: " . $codigo . "<br>";
echo "LAS FRUTAS SON: " . $frutas[0] . ", " . $frutas[1] . ", " . $frutas[2] . ", " . $frutas[3] . ", " . $frutas[4];
?>