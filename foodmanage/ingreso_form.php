<?php
include "conexion.php";

$id = "";
$fecha = date("Y-m-d");   // Por defecto, la fecha de hoy
$importe = "";
$notas = "";

// Si viene un id, cargamos el ingreso para editarlo
if (isset($_GET['id'])) {
    $consulta = $conexion->prepare("SELECT * FROM ingresos WHERE id = ?");
    $consulta->execute([$_GET['id']]);
    $i = $consulta->fetch();

    $id = $i['id'];
    $fecha = $i['fecha'];
    $importe = $i['importe'];
    $notas = $i['notas'];
}

// Al pulsar "Guardar"
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = $_POST['id'];
    $fecha = $_POST['fecha'];
    $importe = $_POST['importe'];
    $notas = $_POST['notas'];

    if ($id == "") {
        $consulta = $conexion->prepare("INSERT INTO ingresos (fecha, importe, notas) VALUES (?, ?, ?)");
        $consulta->execute([$fecha, $importe, $notas]);
    } else {
        $consulta = $conexion->prepare("UPDATE ingresos SET fecha = ?, importe = ?, notas = ? WHERE id = ?");
        $consulta->execute([$fecha, $importe, $notas, $id]);
    }

    header("Location: ingresos.php");
    exit;
}

include "cabecera.php";
?>

<h2><?php echo $id == "" ? "Nuevo ingreso" : "Editar ingreso"; ?></h2>

<form method="post">
    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <label>Fecha</label>
    <input type="date" name="fecha" value="<?php echo $fecha; ?>" required>

    <label>Importe (€)</label>
    <input type="number" name="importe" step="0.01" min="0.01" value="<?php echo $importe; ?>" required>

    <label>Notas</label>
    <input type="text" name="notas" value="<?php echo htmlspecialchars($notas); ?>">

    <button type="submit">Guardar</button>
    <a href="ingresos.php">Cancelar</a>
</form>

<?php include "pie.php"; ?>
