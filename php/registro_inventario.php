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
$objeto = $_POST['objeto'];
$codigo_interno = $_POST['codigo_interno'];
$cantidad = $_POST['cantidad'];
$ubicacion = $_POST['ubicacion'];
$estado = $_POST['estado'];
$zona = $_POST['zona'];

// Encriptar la contraseña
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// Preparar y ejecutar la consulta
$sql = "INSERT INTO articulos (objeto, codigo_interno, cantidad, ubicacion, estado, zona) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $objeto, $codigo_interno, $cantidad, $ubicacion, $estado, $zona);

if ($stmt->execute()) {
    header("location: ../registro_inventario.html" );
} else {
    echo "Error:" . $stmt->error;
}

// Cerrar la conexión
$stmt->close();
$conn->close();
?>