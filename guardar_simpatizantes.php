<?php
// Incluir la conexiиоn
include 'conexion.php';

// Recibir los datos del formulario
$nombre = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$colonia = $_POST['colonia'];
$clave = $_POST['clave_elector'];
$telefono = $_POST['telefono'];
$estado = $_POST['estado'];
$municipio = $_POST['municipio'];
$seccion = $_POST['seccion'];
$localidad = $_POST['localidad'];
$comunidad = $_POST['comunidad'];
$distrito = $_POST['distrito'];
$fuera_offline = $_POST['fuera_offline'];
$coordinador = $_POST['coordinador'];
$fecha = $_POST['fecha_registro'];

// Preparar la consulta con prepare
$stmt = $conexion->prepare("INSERT INTO simpatizantes 
(nombre, apellidos, colonia, clave_elector, telefono, estado, municipio, seccion, localidad, comunidad, distrito, fuera_offline, coordinador, fecha_registro)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    die("Error en prepare: " . $conexion->error);
}

// Vincular parивmetros
$stmt->bind_param("ssssssssssssss",
    $nombre,
    $apellidos,
    $colonia,
    $clave,
    $telefono,
    $estado,
    $municipio,
    $seccion,
    $localidad,
    $comunidad,
    $distrito,
    $fuera_offline,
    $coordinador,
    $fecha
);

// Ejecutar y verificar
if ($stmt->execute()) {
    echo "OK";
} else {
    echo "Error al guardar: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>