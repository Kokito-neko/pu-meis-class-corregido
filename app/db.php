<?php

$conexion = new mysqli("db", "root", "root", "testdb");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

echo "Conectado a la base de datos";
