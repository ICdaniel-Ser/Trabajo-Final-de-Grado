<?php
include "conexion.php";

$mensaje = "";

// Borrar un producto
if (isset($_GET['borrar'])) {
    try {
        $consulta = $conexion->prepare("DELETE FROM productos WHERE id = ?");
        $consulta->execute([$_GET['borrar']]);
        $mensaje = "Producto borrado";
    } catch (Exception $e) {
        $mensaje = "No se puede borrar: este producto aparece en alguna compra";
    }
}

// Sacamos los productos junto con el nombre de su proveedor (JOIN)
$productos = $conexion->query(
    "SELECT productos.*, proveedores.nombre AS proveedor
     FROM productos
     JOIN proveedores ON productos.proveedor_id = proveedores.id
     ORDER BY productos.nombre"
)->fetchAll();

include "cabecera.php";
?>

<h2>Productos</h2>

<?php if ($mensaje != "") { ?>
    <p class="aviso"><?php echo $mensaje; ?></p>
<?php } ?>

<p><a class="boton" href="producto_form.php">+ Nuevo producto</a></p>

<table>
    <tr>
        <th>Producto</th>
        <th>Proveedor</th>
        <th>Precio</th>
        <th></th>
    </tr>
    <?php foreach ($productos as $p) { ?>
        <tr>
            <td><?php echo htmlspecialchars($p['nombre']); ?></td>
            <td><?php echo htmlspecialchars($p['proveedor']); ?></td>
            <td><?php echo number_format($p['precio'], 2, ",", "."); ?> €</td>
            <td>
                <a href="producto_form.php?id=<?php echo $p['id']; ?>">Editar</a>
                <a class="borrar" href="productos.php?borrar=<?php echo $p['id']; ?>">Borrar</a>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include "pie.php"; ?>
