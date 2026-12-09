
<?php

include("conexion.php");

// Verificar que el formulario se envió mediante POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Acceso no permitido.");
}

// Recibir los datos
$nombre = trim($_POST['nombre'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$sugerencia = trim($_POST['sugerencia'] ?? '');

// Validar campos
if ($nombre === '' || $correo === '' || $sugerencia === '') {
    exit("Por favor, completa todos los campos.");
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    exit("El correo electrónico no es válido.");
}

// Preparar consulta
$sql = "INSERT INTO sugerencias (nombre, correo, sugerencia)
        VALUES (?, ?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    exit("Error al preparar la consulta: " . $conexion->error);
}

$stmt->bind_param("sss", $nombre, $correo, $sugerencia);

// Guardar información
if ($stmt->execute()) {
    echo "¡Tu sugerencia fue enviada correctamente! Gracias por ayudarnos a mejorar Zybyn Gaming.";
} else {
    echo "Error al guardar la sugerencia.";
}

$stmt->close();
$conexion->close();

?>
