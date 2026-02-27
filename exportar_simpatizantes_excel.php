<?php
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=simpatizantes.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "\xEF\xBB\xBF"; // UTF-8 BOM

include("conexion.php");

// Traer todos los registros incluyendo los nuevos campos
$sql = "SELECT * FROM simpatizantes";
$resultado = mysqli_query($conexion, $sql);

echo "<table border='1'>";

// Encabezados de la tabla
echo "
<tr style='background-color:#d9d9d9; font-weight:bold; text-align:center;'>
<th>Nombre</th>
<th>Apellidos</th>
<th>Colonia</th>
<th>Clave Elector</th>
<th>Telefono</th>
<th>Estado</th>
<th>Municipio</th>
<th>Seccion</th>
<th>Localidad</th>
<th>Comunidad</th>
<th>Distrito</th>
<th>Fuera Offline</th>
<th>Coordinador</th>
<th>Fecha Registro</th>
</tr>
";

// Mostrar cada fila
while($fila = mysqli_fetch_assoc($resultado)){
    echo "<tr>
    <td>{$fila['nombre']}</td>
    <td>{$fila['apellidos']}</td>
    <td>{$fila['colonia']}</td>
    <td style='mso-number-format:\"@\"'>{$fila['clave_elector']}</td>
    <td style='mso-number-format:\"@\"'>{$fila['telefono']}</td>
    <td>{$fila['estado']}</td>
    <td>{$fila['municipio']}</td>
    <td>{$fila['seccion']}</td>
    <td>{$fila['localidad']}</td>
    <td>{$fila['comunidad']}</td>
    <td>{$fila['distrito']}</td>
    <td>{$fila['fuera_offline']}</td>
    <td>{$fila['coordinador']}</td>
    <td>{$fila['fecha_registro']}</td>
    </tr>";
}

echo "</table>";
?>



