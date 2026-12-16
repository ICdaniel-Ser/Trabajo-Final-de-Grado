<?php

// 1. Iniciamos la sesión (para saber si el usuario ha entrado)
session_start();

// 2. Nos conectamos a la base de datos
$servidor = "localhost";
$baseDatos = "foodmanage";
$usuario = "root";
$clave = "";   // En XAMPP la contraseña de root está vacía

$conexion = new PDO("mysql:host=$servidor;dbname=$baseDatos;charset=utf8mb4", $usuario, $clave);

// 3. Si el usuario no ha iniciado sesión, lo mandamos al login
if (!isset($_SESSION['usuario']) && basename($_SERVER['PHP_SELF']) != "login.php") {
    header("Location: login.php");
    exit;
}
