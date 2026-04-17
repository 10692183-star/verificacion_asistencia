<?php
// Configuración de conexión (Asegúrate de que coincida con tus datos)
$host = 'localhost';
$db   = 'sistema_asistencia';
$user = 'root'; 
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error crítico de conexión: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre    = trim($_POST['nombre']);
    $correo    = trim($_POST['correo']);
    $matricula = trim($_POST['matricula']);

    if (!empty($nombre) && !empty($correo) && !empty($matricula)) {
        try {
            // Insertar el nuevo estudiante vinculado a ese QR
            $sql = "INSERT INTO estudiantes (nombre, correo, matricula) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $correo, $matricula]);

            echo "
            <div style='text-align:center; padding:50px; font-family:sans-serif;'>
                <h2 style='color:green;'>✅ Estudiante Registrado</h2>
                <p>El estudiante <b>$nombre</b> ha sido vinculado al código <b>$matricula</b>.</p>
                <a href='nuevo_estudiante.html'>Registrar otro</a> | <a href='index.html'>Ir al Escáner de Asistencia</a>
            </div>";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Error de duplicado
                echo "<script>alert('Error: Ese código QR o correo ya está asignado a otro alumno.'); window.history.back();</script>";
            } else {
                echo "Error: " . $e->getMessage();
            }
        }
    } else {
        echo "Por favor, llena todos los campos.";
    }
}
?>