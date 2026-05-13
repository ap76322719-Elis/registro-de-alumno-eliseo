<?php
$sueldoBase = 1200;
$bonificacion = $sueldoBase * 0.20;
$descuento = $sueldoBase * 0.10;
$sueldoTotal = $sueldoBase + $bonificacion - $descuento;
echo "Sueldo Base: S/ " . $sueldoBase . "<br>"; 
echo "Bonificación (20%): + S/ " . $bonificacion . "<br>";
echo "Descuento (10%): - S/ " . $descuento . "<br>";
echo "Sueldo Final: S/ " . $sueldoTotal . "</h2>";
?>
