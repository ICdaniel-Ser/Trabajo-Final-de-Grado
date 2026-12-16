<?php
include "conexion.php";

// Al pulsar "Guardar"
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $fecha = $_POST['fecha'];
    $producto_id = $_POST['producto_id'];
    $cantidad = $_POST['cantidad'];

    // Buscamos el precio del producto
    $consulta = $conexion->prepare("SELECT precio FROM productos WHERE id = ?");
    $consulta->execute([$producto_id]);
    $precio = $consulta->fetchColumn();

    // Total = cantidad x precio
    $total = $cantidad * $precio;

    $consulta = $conexion->prepare("INSERT INTO compras (fecha, producto_id, cantidad, precio, total) VALUES (?, ?, ?, ?, ?)");
    $consulta->execute([$fecha, $producto_id, $cantidad, $precio, $total]);

    header("Location: compras.php");
    exit;
}

// Lista de productos para el desplegable
$productos = $conexion->query("SELECT * FROM productos ORDER BY nombre")->fetchAll();

include "cabecera.php";
?>

<h2>Nueva compra</h2>

<form method="post">
    <label>Fecha</label>
    <input type="date" name="fecha" value="<?php echo date("Y-m-d"); ?>" required>

    <label>Producto</label>
    <select name="producto_id" id="producto" required>
        <option value="">-- Elige un producto --</option>
        <?php foreach ($productos as $p) { ?>
            <option value="<?php echo $p['id']; ?>" data-precio="<?php echo $p['precio']; ?>">
                <?php echo htmlspecialchars($p['nombre']); ?> (<?php echo $p['precio']; ?> €)
            </option>
        <?php } ?>
    </select>

    <label>Cantidad</label>
    <input type="number" name="cantidad" id="cantidad" step="0.01" min="0.01" required>

    <p class="total">Total: <span id="total">0,00</span> €</p>

    <button type="submit">Guardar</button>
    <a href="compras.php">Cancelar</a>
</form>

<?php include "pie.php"; ?>
