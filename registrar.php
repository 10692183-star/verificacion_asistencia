<?php
// Configuración de la base de datos usando PDO (Estándar profesional)
$host = 'localhost';
$db   = 'sistema_asistencia';
$user = 'root'; // Cambia esto por tu usuario
$pass = '';     // Cambia esto por tu contraseña

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die(json_encode(['status' => 'error', 'mensaje' => 'Error de conexión a BD']));
}

// Recibir la petición
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matricula = trim($_POST['matricula'] ?? '');

    if (empty($matricula)) {
        echo json_encode(['status' => 'error', 'mensaje' => 'QR vacío']);
        exit;
    }

    // 1. Verificar si el estudiante existe
    $stmt = $pdo->prepare("SELECT id, nombre FROM estudiantes WHERE matricula = ?");
    $stmt->execute([$matricula]);
    $estudiante = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$estudiante) {
        echo json_encode(['status' => 'error', 'mensaje' => 'Estudiante no encontrado en el sistema']);
        exit;
    }

    // 2. (Opcional) Verificar si ya registró asistencia hoy para no duplicar
    $stmtCheck = $pdo->prepare("SELECT id FROM asistencias WHERE estudiante_id = ? AND DATE(fecha_hora) = CURDATE()");
    $stmtCheck->execute([$estudiante['id']]);
    if ($stmtCheck->fetch()) {
        echo json_encode(['status' => 'error', 'mensaje' => $estudiante['nombre'] . ' ya registró asistencia hoy.']);
        exit;
    }

    // 3. Registrar la asistencia
    $stmtInsert = $pdo->prepare("INSERT INTO asistencias (estudiante_id) VALUES (?)");
    if ($stmtInsert->execute([$estudiante['id']])) {
        echo json_encode(['status' => 'success', 'mensaje' => 'Asistencia de ' . $estudiante['nombre'] . ' registrada correctamente.']);
    } else {
        echo json_encode(['status' => 'error', 'mensaje' => 'Error al guardar en la base de datos.']);
    }
}
?>