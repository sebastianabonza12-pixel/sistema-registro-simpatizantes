<?php
// Datos de conexión
$servidor = "localhost";
$usuario = "jorgese6_campanauser";  // tu usuario real
$password = "ProyectoPolitico";   // tu contraseña real en HostGator
$base_datos = "jorgese6_campana";   // tu base de datos en HostGator

// Crear conexión
$conexion = new mysqli($servidor, $usuario, $password, $base_datos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
