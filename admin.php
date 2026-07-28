<?php

include("conexion.php");

$sql = "SELECT * FROM sugerencias";
$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrador</title>
</head>
<body>

<h1>Sugerencias recibidas</h1>

<table border="1">

<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Juego</th>
    <th>Consola</th>
    <th>Mensaje</th>
</tr>

<?php

while($fila = $resultado->fetch_assoc()){

echo "<tr>

<td>".$fila['id']."</td>

<td>".$fila['nombre']."</td>

<td>".$fila['juego']."</td>

<td>".$fila['consola']."</td>

<td>".$fila['mensaje']."</td>

</tr>";

}

?>

</table>

</body>
</html>