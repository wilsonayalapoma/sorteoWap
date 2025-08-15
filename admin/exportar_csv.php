<?php
require '../config/config.php';
requireAdminAuth();

// Establecer headers para descarga CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=reporte_rifa_' . date('Y-m-d') . '.csv');

// Crear output stream
$output = fopen('php://output', 'w');

// Opciones de exportación
$exportOptions = [
    'participantes' => 'Participantes',
    'pagos' => 'Pagos',
    'boletos' => 'Boletos',
    'sorteos' => 'Sorteos',
    'ganadores' => 'Ganadores'
];

// Determinar qué datos exportar
$exportType = $_GET['type'] ?? 'participantes';

// Escribir BOM para UTF-8
fwrite($output, "\xEF\xBB\xBF");

switch ($exportType) {
    case 'participantes':
        // Encabezados para participantes
        fputcsv($output, [
            'ID',
            'Nombre',
            'Teléfono',
            'Documento',
            'Fecha Registro'
        ], ';');

        // Consulta participantes
        $stmt = $pdo->query("
            SELECT id, nombre, telefono, documento, created_at 
            FROM participantes 
            ORDER BY created_at DESC
        ");

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            fputcsv($output, $row, ';');
        }
        break;

    case 'pagos':
        // Encabezados para pagos
        fputcsv($output, [
            'ID',
            'Participante ID',
            'Nombre',
            'Fecha Pago',
            'Monto',
            'Método',
            'Estado',
            'Notas',
            'Fecha Registro'
        ], ';');

        // Consulta pagos
        $stmt = $pdo->query("
            SELECT p.id, p.participante_id, pt.nombre, p.fecha, p.monto, 
                   p.metodo, p.estado, p.nota_admin, p.created_at
            FROM pagos p
            JOIN participantes pt ON p.participante_id = pt.id
            ORDER BY p.fecha DESC, p.created_at DESC
        ");

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            fputcsv($output, $row, ';');
        }
        break;

    case 'boletos':
        // Encabezados para boletos
        fputcsv($output, [
            'ID',
            'Número',
            'Participante ID',
            'Nombre',
            'Fecha Sorteo',
            'Pago ID',
            'Monto Pago',
            'Fecha Registro'
        ], ';');

        // Consulta boletos
        $stmt = $pdo->query("
            SELECT b.id, b.numero, b.participante_id, p.nombre, b.fecha, 
                   b.pago_id, pg.monto, b.created_at
            FROM boletos b
            JOIN participantes p ON b.participante_id = p.id
            JOIN pagos pg ON b.pago_id = pg.id
            ORDER BY b.fecha DESC, b.created_at DESC
        ");

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            fputcsv($output, $row, ';');
        }
        break;

    case 'sorteos':
        // Encabezados para sorteos
        fputcsv($output, [
            'ID',
            'Fecha',
            'Total Recaudado',
            'Premio 1ro (50%)',
            'Premio 2do (30%)',
            'Premio 3ro (20%)',
            'Ejecutado',
            'Fecha Registro'
        ], ';');

        // Consulta sorteos
        $stmt = $pdo->query("
            SELECT 
                id, fecha, total_recaudado,
                (total_recaudado * 0.5) as premio1,
                (total_recaudado * 0.3) as premio2,
                (total_recaudado * 0.2) as premio3,
                CASE WHEN ejecutado = 1 THEN 'Sí' ELSE 'No' END as ejecutado,
                created_at
            FROM sorteos
            ORDER BY fecha DESC
        ");

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            fputcsv($output, $row, ';');
        }
        break;

    case 'ganadores':
        // Encabezados para ganadores
        fputcsv($output, [
            'ID',
            'Sorteo ID',
            'Fecha Sorteo',
            'Puesto',
            'Boleto ID',
            'Número Boleto',
            'Participante ID',
            'Nombre',
            'Teléfono',
            'Premio (Bs)',
            'Fecha Registro'
        ], ';');

        // Consulta ganadores
        $stmt = $pdo->query("
            SELECT 
                g.id, g.sorteo_id, s.fecha, g.puesto,
                g.boleto_id, b.numero, 
                g.participante_id, p.nombre, p.telefono,
                g.premio, g.created_at
            FROM ganadores g
            JOIN sorteos s ON g.sorteo_id = s.id
            JOIN boletos b ON g.boleto_id = b.id
            JOIN participantes p ON g.participante_id = p.id
            ORDER BY s.fecha DESC, g.puesto ASC
        ");

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            fputcsv($output, $row, ';');
        }
        break;
}

fclose($output);
exit;
