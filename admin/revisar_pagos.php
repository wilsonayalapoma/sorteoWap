<?php
require '../config/config.php';
requireAdminAuth();

// Obtener pagos pendientes
$stmt = $pdo->query("
    SELECT p.*, part.nombre, part.telefono 
    FROM pagos p
    JOIN participantes part ON p.participante_id = part.id
    WHERE p.estado = 'pendiente'
    ORDER BY p.created_at ASC
");
$pagosPendientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Procesar acción (aprobar/rechazar)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    $pagoId = (int)$_POST['pago_id'];
    $accion = $_POST['accion'];
    $nota = sanitizeInput($_POST['nota'] ?? '');

    try {
        $pdo->beginTransaction();

        if ($accion === 'aprobar') {
            // Actualizar estado del pago
            $stmt = $pdo->prepare("
                UPDATE pagos 
                SET estado = 'aprobado', nota_admin = ?
                WHERE id = ?
            ");
            $stmt->execute([$nota, $pagoId]);

            // Obtener información del pago
            $stmt = $pdo->prepare("
                SELECT p.*, part.nombre, part.telefono 
                FROM pagos p
                JOIN participantes part ON p.participante_id = part.id
                WHERE p.id = ?
            ");
            $stmt->execute([$pagoId]);
            $pago = $stmt->fetch();

            // Calcular cantidad de boletos (cada Bs. 5 = 1 boleto)
            $cantidadBoletos = (int)($pago['monto'] / PRECIO_BOLETO);

            // Generar boletos
            $ultimoBoleto = $pdo->query("SELECT MAX(id) as max_id FROM boletos")->fetch();
            $numeroBase = $ultimoBoleto ? $ultimoBoleto['max_id'] + 1 : 1;

            for ($i = 1; $i <= $cantidadBoletos; $i++) {
                $numeroBoleto = date('Ymd') . '-' . str_pad($numeroBase + $i - 1, 6, '0', STR_PAD_LEFT);

                $stmt = $pdo->prepare("
                    INSERT INTO boletos (pago_id, fecha, numero, participante_id)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([
                    $pagoId,
                    $pago['fecha'],
                    $numeroBoleto,
                    $pago['participante_id']
                ]);
            }

            // TODO: Enviar notificación al participante (WhatsApp/email)

            $_SESSION['success_message'] = "Pago aprobado y boletos generados exitosamente";
        } elseif ($accion === 'rechazar') {
            $stmt = $pdo->prepare("
                UPDATE pagos 
                SET estado = 'rechazado', nota_admin = ?
                WHERE id = ?
            ");
            $stmt->execute([$nota, $pagoId]);

            $_SESSION['success_message'] = "Pago rechazado exitosamente";
        }

        $pdo->commit();
        redirect('revisar_pagos.php');
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error_message'] = "Error al procesar la acción: " . $e->getMessage();
        redirect('revisar_pagos.php');
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Revisar Pagos Pendientes</title>
    <link rel="stylesheet" href="../public/assets/css/styles.css">
</head>

<body>
    <header>
        <h1>Revisar Pagos Pendientes</h1>
        <a href="dashboard.php">← Volver al Panel</a>
    </header>

    <main>
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert success"><?= $_SESSION['success_message'] ?></div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert error"><?= $_SESSION['error_message'] ?></div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <?php if (empty($pagosPendientes)): ?>
            <div class="alert info">No hay pagos pendientes de revisión</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Participante</th>
                        <th>Teléfono</th>
                        <th>Monto</th>
                        <th>Método</th>
                        <th>Comprobante</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pagosPendientes as $pago): ?>
                        <tr>
                            <td><?= $pago['fecha'] ?></td>
                            <td><?= $pago['nombre'] ?></td>
                            <td><?= $pago['telefono'] ?></td>
                            <td>Bs. <?= number_format($pago['monto'], 2) ?></td>
                            <td><?= $pago['metodo'] ?></td>
                            <td>
                                <?php if ($pago['comprobante_path']): ?>
                                    <a href="../<?= $pago['comprobante_path'] ?>" target="_blank">Ver</a>
                                <?php else: ?>
                                    Sin comprobante
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="post" class="inline-form">
                                    <input type="hidden" name="pago_id" value="<?= $pago['id'] ?>">
                                    <input type="hidden" name="accion" value="aprobar">
                                    <button type="submit" class="btn-approve">Aprobar</button>
                                </form>

                                <form method="post" class="inline-form">
                                    <input type="hidden" name="pago_id" value="<?= $pago['id'] ?>">
                                    <input type="hidden" name="accion" value="rechazar">
                                    <input type="text" name="nota" placeholder="Motivo (opcional)" class="small-input">
                                    <button type="submit" class="btn-reject">Rechazar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>

</html>