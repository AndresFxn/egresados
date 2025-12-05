<?php
// Configuración de la base de datos
$host = 'localhost';
$dbname = 'inventario'; // Nombre de la base de datos
$user = 'root';  // Cambia esto según tu configuración
$pass = '';      // Cambia esto según tu configuración

// Crear una conexión a la base de datos
$conn = new mysqli($host, $user, $pass, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Procesar el formulario cuando se envíe
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Nombre = $_POST['Nombre'];
    $password = $_POST['password'];

    // Preparar y ejecutar la consulta para obtener el usuario
    $stmt = $conn->prepare('SELECT password FROM usuarios WHERE Nombre = ?');
    $stmt->bind_param('s', $Nombre);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($hashed_password);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();
        
        // Verificar la contraseña
        if (password_verify($password, $hashed_password)) {
            header("Location: ../registro_inventario.html");
        } else {
            echo 'Contraseña incorrecta.';
        }
    } else {
        echo 'Usuario no resgistrado.';
    }

    $stmt->close();
}

$conn->close();
?>
