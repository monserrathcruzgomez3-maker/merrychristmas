<?php
// Datos para conexión en XAMPP
$servername = "localhost";
$username   = "root";
$password   = ""; // por defecto vacío en XAMPP
$dbname     = "joyeria_navidad";

// Conectar a MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Recibir datos del formulario
$nombre  = $_POST['nombre'];
$correo  = $_POST['correo'];
$mensaje = $_POST['mensaje'];

// Insertar en la base de datos
$sql = "INSERT INTO contactos (nombre, correo, mensaje)
        VALUES ('$nombre', '$correo', '$mensaje')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>🎄 Gracias por tu mensaje 🎁</h2>";
    echo "<p>Tu deseo ha sido enviado correctamente.</p>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
