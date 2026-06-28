<?php
/* contact.php — Limpieza de Incendios Madrid
   Procesa el formulario de la landing y envía aviso por email.
   Requiere que el hosting tenga la función mail() habilitada. */

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
    exit;
}

// --- Recoger y limpiar datos ---
function clean($v) { return trim(htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8')); }

$nombre    = clean($_POST['nombre']    ?? '');
$poblacion = clean($_POST['poblacion'] ?? '');
$telefono  = clean($_POST['telefono']  ?? '');

// --- Validación mínima ---
if ($nombre === '' || $telefono === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Faltan datos obligatorios']);
    exit;
}

// --- Anti-spam básico (honeypot opcional) ---
if (!empty($_POST['website'])) { echo json_encode(['ok' => true]); exit; }

// --- Configuración ---
$destino = 'info@limpiezadeincendiosmadrid.es';
$asunto  = 'Nueva solicitud de presupuesto — ' . $nombre . ' (' . $poblacion . ')';

$cuerpo  = "Nueva solicitud desde limpiezadeincendiosmadrid.es\n\n";
$cuerpo .= "Nombre:    $nombre\n";
$cuerpo .= "Población: $poblacion\n";
$cuerpo .= "Teléfono:  $telefono\n\n";
$cuerpo .= "Fecha: " . date('d/m/Y H:i') . "\n";

$headers  = "From: web@limpiezadeincendiosmadrid.es\r\n";
$headers .= "Reply-To: $destino\r\n";
$headers .= "Content-Type: text/plain; charset=utf-8\r\n";

$enviado = @mail($destino, $asunto, $cuerpo, $headers);

echo json_encode(['ok' => (bool)$enviado]);
