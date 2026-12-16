<?php
include "conexion.php";

// Borrar una compra
if (isset($_GET['borrar'])) {
    $consulta = $conexion->prepare("DELETE FROM compras WHERE id = ?");
    $consulta->execute([$_GET['borrar']]);
}

// Sacamos las compras con el nombre del producto y del proveedor
$compras = $conexion->query(
    "SELECT compras.*, productos.nombre AS producto, proveedores.nombre AS proveedor
     FROM compras
     JOIN productos ON compras.producto_id = productos.id
     JOIN proveedores ON productos.proveedor_id = proveedores.id
     ORDER BY compras.fecha DESC"
)->fetchAll();

// Sumamos el total de todas las compras
$totalGastado = 0;
foreach ($compras as $c) {
    $totalGastado = $totalGastado + $c['total'];
}

include "cabecera.php";
?>

<h2>Compras</h2>

<p><a class="boton" href="compra_form.php">+ Nueva compra</a></p>

<table>
    <tr>
        <th>Fecha</th>
        <th>Producto</th>
        <th>Proveedor</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Total</th>
        <th></th>
    </tr>
    <?php foreach ($compras as $c) { ?>
        <tr>
            <td><?php echo date("d/m/Y", strtotime($c['fecha'])); ?></td>
            <td><?php echo htmlspecialchars($c['producto']); ?></td>
            <td><?php echo htmlspecialchars($c['proveedor']); ?></td>
            <td><?php echo $c['cantidad']; ?></td>
            <td><?php echo number_format($c['precio'], 2, ",", "."); ?> €</td>
            <td><?php echo number_format($c['total'], 2, ",", "."); ?> €</td>
            <td><a class="borrar" href="compras.php?borrar=<?php echo $c['id']; ?>">Borrar</a></td>
        </tr>
    <?php } ?>
</table>

<p class="total">Total gastado: <?php echo number_format($totalGastado, 2, ",", "."); ?> €</p>

<?php include "pie.php"; ?>
