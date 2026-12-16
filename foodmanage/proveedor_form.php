<?php
include "conexion.php";

// Valores vacíos para un proveedor nuevo
$id = "";
$nombre = "";
$telefono = "";
$email = "";

// Si viene un id en la dirección, es para EDITAR: cargamos sus datos
if (isset($_GET['id'])) {
    $consulta = $conexion->prepare("SELECT * FROM proveedores WHERE id = ?");
    $consulta->execute([$_GET['id']]);
    $p = $consulta->fetch();

    $id = $p['id'];
    $nombre = $p['nombre'];
    $telefono = $p['telefono'];
    $email = $p['email'];
}

// Cuando se pulsa "Guardar"
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    if ($id == "") {
        // No tiene id: es nuevo, lo INSERTAMOS
        $consulta = $conexion->prepare("INSERT INTO proveedores (nombre, telefono, email) VALUES (?, ?, ?)");
        $consulta->execute([$nombre, $telefono, $email]);
    } else {
        // Tiene id: ya existe, lo ACTUALIZAMOS
        $consulta = $conexion->prepare("UPDATE proveedores SET nombre = ?, telefono = ?, email = ? WHERE id = ?");
        $consulta->execute([$nombre, $telefono, $email, $id]);
    }

    // Volvemos a la lista de proveedores
    header("Location: proveedores.php");
    exit;
}

include "cabecera.php";
?>

<h2><?php echo $id == "" ? "Nuevo proveedor" : "Editar proveedor"; ?></h2>

<form method="post">
    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <label>Nombre</label>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>

    <label>Teléfono</label>
    <input type="text" name="telefono" value="<?php echo htmlspecialchars($telefono); ?>">

    <label>Email</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">

    <button type="submit">Guardar</button>
    <a href="proveedores.php">Cancelar</a>
</form>

<?php include "pie.php"; ?>
