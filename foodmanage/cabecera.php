<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FoodManage</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<header>
    <h1>FoodManage</h1>
    <nav>
        <a href="index.php">Inicio</a>
        <a href="proveedores.php">Proveedores</a>
        <a href="productos.php">Productos</a>
        <a href="compras.php">Compras</a>
        <a href="ingresos.php">Ingresos</a>
        <a href="logout.php">Salir (<?php echo $_SESSION['usuario']; ?>)</a>
    </nav>
</header>

<main>
