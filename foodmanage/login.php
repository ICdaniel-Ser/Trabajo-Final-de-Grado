<?php
include "conexion.php";

$error = "";

// Si se ha enviado el formulario...
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Buscamos el usuario por su email
    $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE email = ?");
    $consulta->execute([$email]);
    $fila = $consulta->fetch();

    // Comprobamos que existe y que la contraseña es correcta
    if ($fila && password_verify($password, $fila['password'])) {
        $_SESSION['usuario'] = $fila['nombre'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Email o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar - FoodManage</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="login">

<div class="caja-login">
    <h1>FoodManage</h1>
    <p>Gestión de tu restaurante</p>

    <?php if ($error != "") { ?>
        <p class="error"><?php echo $error; ?></p>
    <?php } ?>

    <form method="post">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Contraseña</label>
        <input type="password" name="password" required>

        <button type="submit">Entrar</button>
    </form>
</div>

</body>
</html>
