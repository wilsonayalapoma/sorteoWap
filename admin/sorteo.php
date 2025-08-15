<?php
require '../config/config.php';
requireAdminAuth();

// Verificar si ya se realizó el sorteo hoy
$fechaActual = date('Y-m-d');
$stmt = $pdo->prepare("SELECT * FROM sorteos WHERE fecha = ?");
$stmt->execute([$fechaActual]);
$sorteoHoy = $stmt->fetch();

if ($sorteoHoy && $sorteoHoy['ejecutado']) {
    $_SESSION['error_message'] = "El sorteo de hoy ya fue realizado";
    redirect('dashboard.php');
}

// Obtener recaudación del día
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(monto), 0) as total 
    FROM pagos 
    WHERE fecha = ? AND estado = 'aprobado'
");
$stmt->execute([$fechaActual]);
$recaudacion = $stmt->fetch();

// Si no hay recaudación suficiente
if ($recaudacion['total'] < (PRECIO_BOLETO * 3)) { // Mínimo 3 boletos para sorteo
    $_SESSION['error_message'] = "No hay suficiente recaudación para realizar el sorteo (mínimo 3 boletos)";
    redirect('dashboard.php');
}

// Procesar sorteo si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Crear registro de sorteo si no existe
        if (!$sorteoHoy) {
            $stmt = $pdo->prepare("
                INSERT INTO sorteos (
                    fecha, total_recaudado, 
                    porcentaje_premio_1, porcentaje_premio_2, porcentaje_premio_3
                ) VALUES (?, ?, 50, 30, 20)
            ");
            $stmt->execute([$fechaActual, $recaudacion['total']]);
            $sorteoId = $pdo->lastInsertId();
        } else {
            $sorteoId = $sorteoHoy['id'];
        }

        // Obtener todos los boletos válidos para el sorteo de hoy
        $stmt = $pdo->prepare("
            SELECT b.id, b.numero, b.participante_id, p.nombre, p.telefono 
            FROM boletos b
            JOIN participantes p ON b.participante_id = p.id
            WHERE b.fecha = ?
            ORDER BY RAND()
        ");
        $stmt->execute([$fechaActual]);
        $boletos = $stmt->fetchAll();

        if (count($boletos) < 3) {
            throw new Exception("No hay suficientes boletos para realizar el sorteo");
        }

        // Calcular premios
        $premio1 = $recaudacion['total'] * 0.50;
        $premio2 = $recaudacion['total'] * 0.30;
        $premio3 = $recaudacion['total'] * 0.20;

        // Seleccionar ganadores
        $ganadores = [
            ['puesto' => 1, 'boleto' => $boletos[0], 'premio' => $premio1],
            ['puesto' => 2, 'boleto' => $boletos[1], 'premio' => $premio2],
            ['puesto' => 3, 'boleto' => $boletos[2], 'premio' => $premio3]
        ];

        // Registrar ganadores
        foreach ($ganadores as $ganador) {
            $stmt = $pdo->prepare("
                INSERT INTO ganadores (
                    sorteo_id, puesto, boleto_id, participante_id, premio
                ) VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $sorteoId,
                $ganador['puesto'],
                $ganador['boleto']['id'],
                $ganador['boleto']['participante_id'],
                $ganador['premio']
            ]);
        }

        // Marcar sorteo como ejecutado
        $stmt = $pdo->prepare("
            UPDATE sorteos 
            SET ejecutado = 1 
            WHERE id = ?
        ");
        $stmt->execute([$sorteoId]);

        $pdo->commit();

        $_SESSION['sorteo_resultados'] = $ganadores;
        redirect('sorteo.php?resultados=1');
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error_message'] = "Error al realizar el sorteo: " . $e->getMessage();
        redirect('sorteo.php');
    }
}

// Mostrar resultados si se acaban de generar
$mostrarResultados = isset($_GET['resultados']) && isset($_SESSION['sorteo_resultados']);
$ganadores = $mostrarResultados ? $_SESSION['sorteo_resultados'] : [];
if ($mostrarResultados) {
    unset($_SESSION['sorteo_resultados']);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Realizar Sorteo</title>
    <link rel="stylesheet" href="../public/assets/css/styles.css">
</head>

<body>
    <header>
        <h1>Realizar Sorteo Diario</h1>
        <a href="dashboard.php">← Volver al Panel</a>
    </header>

    <main>
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert error"><?= $_SESSION['error_message'] ?></div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <?php if ($mostrarResultados): ?>
            <div class="sorteo-resultados">
                <h2>Resultados del Sorteo - <?= $fechaActual ?></h2>

                <div class="ganadores-container">
                    <?php foreach ($ganadores as $ganador): ?>
                        <div class="ganador-card puesto-<?= $ganador['puesto'] ?>">
                            <h3><?= $ganador['puesto'] ?>° Premio</h3>
                            <p><strong>Boleto:</strong> <?= $ganador['boleto']['numero'] ?></p>
                            <p><strong>Ganador:</strong> <?= $ganador['boleto']['nombre'] ?></p>
                            <p><strong>Teléfono:</strong> <?= $ganador['boleto']['telefono'] ?></p>
                            <p><strong>Premio:</strong> Bs. <?= number_format($ganador['premio'], 2) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <a href="winners.php" class="cta-button">Publicar Resultados</a>
            </div>
        <?php else: ?>
            <div class="sorteo-info">
                <h2>Información del Sorteo</h2>
                <p><strong>Fecha:</strong> <?= $fechaActual ?></p>
                <p><strong>Total Recaudado:</strong> Bs. <?= number_format($recaudacion['total'], 2) ?></p>
                <p><strong>Boletos Participantes:</strong> <?= (int)($recaudacion['total'] / PRECIO_BOLETO) ?></p>

                <h3>Distribución de Premios</h3>
                <ul>
                    <li>1° Premio: 50% (Bs. <?= number_format($recaudacion['total'] * 0.50, 2) ?>)</li>
                    <li>2° Premio: 30% (Bs. <?= number_format($recaudacion['total'] * 0.30, 2) ?>)</li>
                    <li>3° Premio: 20% (Bs. <?= number_format($recaudacion['total'] * 0.20, 2) ?>)</li>
                </ul>

                <form method="post" onsubmit="return confirm('¿Está seguro de realizar el sorteo? Esta acción no se puede deshacer.');">
                    <button type="submit" class="cta-button">Realizar Sorteo</button>
                </form>
            </div>
        <?php endif; ?>
    </main>
</body>

</html>