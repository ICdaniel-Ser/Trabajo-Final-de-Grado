<?php
include "conexion.php";

$mensaje = "";

// Si en la dirección viene ?borrar=número, borramos ese proveedor
if (isset($_GET['borrar'])) {
    try {
        $consulta = $conexion->prepare("DELETE FROM proveedores WHERE id = ?");
        $consulta->execute([$_GET['borrar']]);
        $mensaje = "Proveedor borrado";
    } catch (Exception $e) {
        // Falla si el proveedor tiene productos
        $mensaje = "No se puede borrar: este proveedor tiene productos";
    }
}

// Sacamos todos los proveedores ordenados por nombre
$proveedores = $conexion->query("SELECT * FROM proveedores ORDER BY nombre")->fetchAll();

include "cabecera.php";
?>

<h2>Proveedores</h2>

<?php if ($mensaje != "") { ?>
    <p class="aviso"><?php echo $mensaje; ?></p>
<?php } ?>

<p><a class="boton" href="proveedor_form.php">+ Nuevo proveedor</a></p>

<table>
    <tr>
        <th>Nombre</th>
        <th>Teléfono</th>
        <th>Email</th>
        <th></th>
    </tr>
    <?php foreach ($proveedores as $p) { ?>
        <tr>
            <td><?php echo htmlspecialchars($p['nombre']); ?></td>
            <td><?php echo htmlspecialchars($p['telefono']); ?></td>
            <td><?php echo htmlspecialchars($p['email']); ?></td>
            <td>
                <a href="proveedor_form.php?id=<?php echo $p['id']; ?>">Editar</a>
                <a class="borrar" href="proveedores.php?borrar=<?php echo $p['id']; ?>">Borrar</a>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include "pie.php"; ?>
