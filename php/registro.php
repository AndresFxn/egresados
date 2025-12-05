<?php
$servername = "localhost";
$username = "root"; // cambiar si el usuario es diferente
$password = ""; // cambiar la contraseña si es diferente
$dbname = "inventario"; // Escribir el nombre de la Base de Datos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Recoger los datos del formulario
$nombre = $_POST['nombre'];
$password = $_POST['password'];

// Encriptar la contraseña
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// Preparar y ejecutar la consulta
$sql = "INSERT INTO usuarios (nombre, password) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $nombre, $hashed_password);

if ($stmt->execute()) {
    header("location: ../registro_exitoso.html" );
} else {
    echo "Error: " . $stmt->error;
}

// Cerrar la conexión
$stmt->close();
$conn->close();
?>