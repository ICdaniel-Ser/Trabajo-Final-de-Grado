<?php
include "conexion.php";

// Borrar un ingreso
if (isset($_GET['borrar'])) {
    $consulta = $conexion->prepare("DELETE FROM ingresos WHERE id = ?");
    $consulta->execute([$_GET['borrar']]);
}

// Sacamos todos los ingresos, los más recientes primero
$ingresos = $conexion->query("SELECT * FROM ingresos ORDER BY fecha DESC")->fetchAll();

// Sumamos el total
$totalIngresado = 0;
foreach ($ingresos as $i) {
    $totalIngresado = $totalIngresado + $i['importe'];
}

include "cabecera.php";
?>

<h2>Ingresos diarios</h2>

<p><a class="boton" href="ingreso_form.php">+ Nuevo ingreso</a></p>

<table>
    <tr>
        <th>Fecha</th>
        <th>Importe</th>
        <th>Notas</th>
        <th></th>
    </tr>
    <?php foreach ($ingresos as $i) { ?>
        <tr>
            <td><?php echo date("d/m/Y", strtotime($i['fecha'])); ?></td>
            <td><?php echo number_format($i['importe'], 2, ",", "."); ?> €</td>
            <td><?php echo htmlspecialchars($i['notas']); ?></td>
            <td>
                <a href="ingreso_form.php?id=<?php echo $i['id']; ?>">Editar</a>
                <a class="borrar" href="ingresos.php?borrar=<?php echo $i['id']; ?>">Borrar</a>
            </td>
        </tr>
    <?php } ?>
</table>

<p class="total">Total ingresado: <?php echo number_format($totalIngresado, 2, ",", "."); ?> €</p>

<?php include "pie.php"; ?>
