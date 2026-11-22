[1mdiff --cc sugerencias.php[m
[1mindex 6edcfe9,7ba4a3e..0000000[m
[1m--- a/sugerencias.php[m
[1m+++ b/sugerencias.php[m
[36m@@@ -1,23 -1,49 +1,0 @@@[m
[31m- <form action="guardar.php" method="POST">[m
[31m -<?php[m
[31m--[m
[31m-     <label>Nombre</label>[m
[31m-     <input type="text" name="nombre">[m
[31m -$conexion = new mysqli("localhost", "root", "", "zybyng");[m
[31m--[m
[31m-     <label>¿Qué juego quieres?</label>[m
[31m-     <input type="text" name="juego">[m
[31m -if ($conexion->connect_error) {[m
[31m -    die("Error de conexión: " . $conexion->connect_error);[m
[31m -}[m
[31m--[m
[31m-     <label>¿Qué consola quieres?</label>[m
[31m-     <input type="text" name="consola">[m
[31m -$nombre = $_POST['nombre'];[m
[31m -$correo = $_POST['correo'];[m
[31m -$sugerencia = $_POST['sugerencia'];[m
[31m--[m
[31m-     <label>Sugerencia</label>[m
[31m--[m
[31m-     <textarea[m
[31m-         name="mensaje"[m
[31m-         rows="5">[m
[31m-     </textarea>[m
[31m -$sql_id = "SELECT MAX(id_sugerencia) AS ultimo_id FROM sugerencias";[m
[31m -$resultado_id = $conexion->query($sql_id);[m
[31m--[m
[31m-     <button type="submit">[m
[31m-         Enviar sugerencia[m
[31m-     </button>[m
[31m -$fila = $resultado_id->fetch_assoc();[m
[31m--[m
[31m- </form>[m
[31m -if ($fila['ultimo_id'] === null) {[m
[31m -    $id_sugerencia = 1;[m
[31m -} else {[m
[31m -    $id_sugerencia = $fila['ultimo_id'] + 1;[m
[31m -}[m
[31m -[m
[31m -[m
[31m -$sql = "INSERT INTO sugerencias[m
[31m -        (id_sugerencia, nombre, correo, sugerencia)[m
[31m -        VALUES (?, ?, ?, ?)";[m
[31m -[m
[31m -$stmt = $conexion->prepare($sql);[m
[31m -[m
[31m -$stmt->bind_param([m
[31m -    "isss",[m
[31m -    $id_sugerencia,[m
[31m -    $nombre,[m
[31m -    $correo,[m
[31m -    $sugerencia[m
[31m -);[m
[31m -[m
[31m -if ($stmt->execute()) {[m
[31m -    echo "Sugerencia enviada correctamente.";[m
[31m -} else {[m
[31m -    echo "Error al guardar la sugerencia: " . $stmt->error;[m
[31m -}[m
[31m -[m
[31m -$stmt->close();[m
[31m -$conexion->close();[m
[31m -[m
[31m -?>[m
