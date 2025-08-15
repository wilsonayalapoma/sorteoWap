<?php
require '../config/config.php';

header('Content-Type: application/json');

try {
    // Obtener la fecha actual
    $fechaActual = date('Y-m-d');

    // Consultar recaudación del día
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(monto), 0) as total 
        FROM pagos 
        WHERE fecha = ? AND estado = 'aprobado'
    ");
    $stmt->execute([$fechaActual]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'total' => (float)$result['total'],
        'boletos' => (int)($result['total'] / PRECIO_BOLETO),
        'date' => $fechaActual
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Error al obtener el conteo'
    ]);
}
