<?php
// Cerramos la sesión y volvemos al login
session_start();
session_destroy();
header("Location: login.php");
