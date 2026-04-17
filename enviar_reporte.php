<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

// ── Conexión BD ──────────────────────────────────────────
$host = 'localhost';
$db   = 'sistema_asistencia';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
} catch (PDOException $e) {
    die("Error de conexión");
}

// ── Obtener asistencias de hoy ───────────────────────────
$query = "SELECT e.matricula, e.nombre, a.fecha_hora 
          FROM asistencias a 
          JOIN estudiantes e ON a.estudiante_id = e.id 
          WHERE DATE(a.fecha_hora) = CURDATE()
          ORDER BY a.fecha_hora ASC";

$stmt = $pdo->query($query);
$asistencias = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($asistencias) === 0) {
    echo "No hay asistencias registradas hoy para enviar.";
    exit;
}

// ── Construir HTML del reporte ───────────────────────────
$html = "<h2>Reporte de Asistencia — " . date('d/m/Y') . "</h2>";
$html .= "<table border='1' cellpadding='10' style='border-collapse:collapse; font-family:Arial;'>
            <tr style='background:#007bff; color:white;'>
                <th>Matrícula</th><th>Nombre</th><th>Hora de Entrada</th>
            </tr>";

foreach ($asistencias as $row) {
    $html .= "<tr>
                <td>{$row['matricula']}</td>
                <td>{$row['nombre']}</td>
                <td>{$row['fecha_hora']}</td>
              </tr>";
}
$html .= "</table><p>Total presentes: <b>" . count($asistencias) . "</b></p>";

// ── Enviar con PHPMailer ─────────────────────────────────
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'js9880676@gmail.com';
    $mail->Password   = 'efmw cxim jpyd azme';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom('js9880676@gmail.com', 'Sistema de Asistencia');
    $mail->addAddress('Jose.pablo.colato@clases.edu.sv', 'Docente');

    $mail->isHTML(true);
    $mail->Subject = 'Reporte de Asistencias — ' . date('d/m/Y');
    $mail->Body    = $html;
    $mail->AltBody = 'Ver el reporte en un cliente de correo compatible con HTML.';

    $mail->send();
    echo "Reporte enviado exitosamente al docente.";

} catch (Exception $e) {
    echo "Error al enviar: {$mail->ErrorInfo}";
}
?>