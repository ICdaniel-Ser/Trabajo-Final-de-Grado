<?php
include "conexion.php";

$id = "";
$nombre = "";
$precio = "";
$proveedor_id = "";

// Si viene un id, cargamos el producto para editarlo
if (isset($_GET['id'])) {
    $consulta = $conexion->prepare("SELECT * FROM productos WHERE id = ?");
    $consulta->execute([$_GET['id']]);
    $p = $consulta->fetch();

    $id = $p['id'];
    $nombre = $p['nombre'];
    $precio = $p['precio'];
    $proveedor_id = $p['proveedor_id'];
}

// Al pulsar "Guardar"
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $proveedor_id = $_POST['proveedor_id'];

    if ($id == "") {
        $consulta = $conexion->prepare("INSERT INTO productos (nombre, precio, proveedor_id) VALUES (?, ?, ?)");
        $consulta->execute([$nombre, $precio, $proveedor_id]);
    } else {
        $consulta = $conexion->prepare("UPDATE productos SET nombre = ?, precio = ?, proveedor_id = ? WHERE id = ?");
        $consulta->execute([$nombre, $precio, $proveedor_id, $id]);
    }

    header("Location: productos.php");
    exit;
}

// Lista de proveedores para el desplegable
$proveedores = $conexion->query("SELECT * FROM proveedores ORDER BY nombre")->fetchAll();

include "cabecera.php";
?>

<h2><?php echo $id == "" ? "Nuevo producto" : "Editar producto"; ?></h2>

<form method="post">
    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <label>Nombre</label>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>

    <label>Precio (€)</label>
    <input type="number" name="precio" step="0.01" min="0.01" value="<?php echo $precio; ?>" required>

    <label>Proveedor</label>
    <select name="proveedor_id" required>
        <option value="">-- Elige un proveedor --</option>
        <?php foreach ($proveedores as $prov) { ?>
            <option value="<?php echo $prov['id']; ?>" <?php if ($prov['id'] == $proveedor_id) echo "selected"; ?>>
                <?php echo htmlspecialchars($prov['nombre']); ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit">Guardar</button>
    <a href="productos.php">Cancelar</a>
</form>

<?php include "pie.php"; ?>
