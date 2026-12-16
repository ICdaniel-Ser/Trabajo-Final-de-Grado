<?php
include "conexion.php";

// Primer día del mes actual (por ejemplo: 2026-12-01)
$inicioMes = date("Y-m-01");

// Sumamos los ingresos de este mes
$consulta = $conexion->prepare("SELECT SUM(importe) FROM ingresos WHERE fecha >= ?");
$consulta->execute([$inicioMes]);
$ingresos = $consulta->fetchColumn();

// Sumamos las compras (gastos) de este mes
$consulta = $conexion->prepare("SELECT SUM(total) FROM compras WHERE fecha >= ?");
$consulta->execute([$inicioMes]);
$gastos = $consulta->fetchColumn();

// Si no hay datos, la suma sale vacía: la ponemos a 0
if ($ingresos == null) { $ingresos = 0; }
if ($gastos == null) { $gastos = 0; }

// Beneficio = lo que entra - lo que sale
$beneficio = $ingresos - $gastos;

include "cabecera.php";
?>

<h2>Resumen de este mes</h2>

<div class="resumen">
    <div class="tarjeta">
        <p>Ingresos</p>
        <p class="numero verde"><?php echo number_format($ingresos, 2, ",", "."); ?> €</p>
    </div>
    <div class="tarjeta">
        <p>Gastos en compras</p>
        <p class="numero rojo"><?php echo number_format($gastos, 2, ",", "."); ?> €</p>
    </div>
    <div class="tarjeta">
        <p>Beneficio</p>
        <p class="numero"><?php echo number_format($beneficio, 2, ",", "."); ?> €</p>
    </div>
</div>

<p>
    <a class="boton" href="ingreso_form.php">+ Apuntar ingreso de hoy</a>
    <a class="boton" href="compra_form.php">+ Apuntar compra</a>
</p>

<?php include "pie.php"; ?>
