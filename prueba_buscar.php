<?php
// buscar.php

// Conectar a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "inventario";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Recoger parámetros del formulario
$objeto = isset($_GET['objeto']) ? $_GET['objeto'] : '';
$codigo_interno = isset($_GET['codigo_interno']) ? $_GET['codigo_interno'] : '';
$estado = isset($_GET['estado']) ? $_GET['estado'] : '';

// Construir la consulta SQL
$sql = "SELECT * FROM articulos WHERE 1=1";

if (!empty($objeto)) {
    $sql .= " AND objeto LIKE '%" . $conn->real_escape_string($objeto) . "%'";
}

if (!empty($codigo_interno)) {
    $sql .= " AND codigo_interno LIKE '%" . $conn->real_escape_string($codigo_interno) . "%'";

}

if (!empty($estado)) {
    $sql .= " AND estado LIKE '%" . $conn->real_escape_string($estado) . "%'";
}

// Ejecutar la consulta
$result = $conn->query($sql);

// Mostrar resultados
if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr>
                <th>ID</th>
                <th>Objeto</th>
                <th>codigo Interno</th>
                <th>Estado</th>
            </tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["id"] . "</td>
                <td>" . $row["objeto"] . "</td>
                <td>" . $row["codigo_interno"] . "</td>
                <td>" . $row["estado"] . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "0 resultados";
}

// Cerrar conexión
$conn->close();
?>
