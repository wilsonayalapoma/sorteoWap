<?php
require '../config/config.php';
requireAdminAuth();

// Obtener la fecha actual
$fechaActual = date('Y-m-d');

// Verificar si ya se cerró el día
$stmt = $pdo->prepare("SELECT * FROM sorteos WHERE fecha = ?");
$stmt->execute([$fechaActual]);
$sorteo = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Si no existe un sorteo para hoy, crearlo
        if (!$sorteo) {
            // Calcular total recaudado hoy
            $stmt = $pdo->prepare("
                SELECT COALESCE(SUM(monto), 0) as total 
                FROM pagos 
                WHERE fecha = ? AND estado = 'aprobado'
            ");
            $stmt->execute([$fechaActual]);
            $recaudacion = $stmt->fetch();

            $stmt = $pdo->prepare("
                INSERT INTO sorteos (
                    fecha, total_recaudado,
                    porcentaje_premio_1, porcentaje_premio_2, porcentaje_premio_3
                ) VALUES (?, ?, 50, 30, 20)
            ");
            $stmt->execute([$fechaActual, $recaudacion['total']]);

            $_SESSION['success_message'] = "Día cerrado correctamente. Total recaudado: Bs. " . number_format($recaudacion['total'], 2);
        } else {
            $_SESSION['info_message'] = "El día ya fue cerrado anteriormente";
        }

        $pdo->commit();
        redirect('dashboard.php');
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error_message'] = "Error al cerrar el día: " . $e->getMessage();
        redirect('cerrar_dia.php');
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cerrar Día | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="../public/assets/css/styles.css">
    <style>
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .summary-card {
            padding: 1.5rem;
            margin-bottom: 2rem;
            border-radius: 8px;
            background-color: #f8f9fa;
            border-left: 4px solid #6c757d;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .summary-value {
            font-weight: bold;
        }

        .btn-confirm {
            background-color: #dc3545;
            color: white;
        }

        .btn-confirm:hover {
            background-color: #c82333;
        }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="container">
        <h1>Cerrar Día</h1>
        <p>Fecha: <?= date('d/m/Y', strtotime($fechaActual)) ?></p>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert error"><?= $_SESSION['error_message'] ?></div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <?php if ($sorteo): ?>
            <div class="alert info">
                El día ya fue cerrado. Total recaudado: Bs. <?= number_format($sorteo['total_recaudado'], 2) ?>
            </div>
        <?php else: ?>
            <!-- Resumen del día -->
            <div class="summary-card">
                <h3>Resumen del Día</h3>

                <?php
                // Obtener estadísticas del día
                $stmt = $pdo->prepare("
                    SELECT 
                        COUNT(*) as total_participantes,
                        COALESCE(SUM(monto), 0) as total_recaudado,
                        COUNT(DISTINCT participante_id) as participantes_unicos
                    FROM pagos 
                    WHERE fecha = ? AND estado = 'aprobado'
                ");
                $stmt->execute([$fechaActual]);
                $resumen = $stmt->fetch();

                // Obtener cantidad de boletos generados hoy
                $stmt = $pdo->prepare("
                    SELECT COUNT(*) as total_boletos 
                    FROM boletos 
                    WHERE fecha = ?
                ");
                $stmt->execute([$fechaActual]);
                $boletos = $stmt->fetch();
                ?>

                <div class="summary-item">
                    <span>Total Recaudado:</span>
                    <span class="summary-value">Bs. <?= number_format($resumen['total_recaudado'], 2) ?></span>
                </div>
                <div class="summary-item">
                    <span>Participantes:</span>
                    <span class="summary-value"><?= $resumen['participantes_unicos'] ?></span>
                </div>
                <div class="summary-item">
                    <span>Pagos Aprobados:</span>
                    <span class="summary-value"><?= $resumen['total_participantes'] ?></span>
                </div>
                <div class="summary-item">
                    <span>Boletos Generados:</span>
                    <span class="summary-value"><?= $boletos['total_boletos'] ?></span>
                </div>
                <div class="summary-item">
                    <span>Premio 1er Lugar (50%):</span>
                    <span class="summary-value">Bs. <?= number_format($resumen['total_recaudado'] * 0.5, 2) ?></span>
                </div>
                <div class="summary-item">
                    <span>Premio 2do Lugar (30%):</span>
                    <span class="summary-value">Bs. <?= number_format($resumen['total_recaudado'] * 0.3, 2) ?></span>
                </div>
                <div class="summary-item">
                    <span>Premio 3er Lugar (20%):</span>
                    <span class="summary-value">Bs. <?= number_format($resumen['total_recaudado'] * 0.2, 2) ?></span>
                </div>
            </div>

            <!-- Formulario de confirmación -->
            <form method="post" onsubmit="return confirm('¿Estás seguro de cerrar el día? Esta acción no se puede deshacer.');">
                <div class="form-group">
                    <label for="notas">Notas (opcional):</label>
                    <textarea id="notas" name="notas" rows="3" class="form-control"></textarea>
                </div>

                <button type="submit" class="btn btn-confirm">Confirmar Cierre del Día</button>
                <a href="dashboard.php" class="btn">Cancelar</a>
            </form>
        <?php endif; ?>
    </div>
</body>

</html>