<?php
require '../config/config.php';
requireAdminAuth();

// Obtener estadísticas
$fechaActual = date('Y-m-d');

// Total recaudado hoy
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(monto), 0) as total 
    FROM pagos 
    WHERE fecha = ? AND estado = 'aprobado'
");
$stmt->execute([$fechaActual]);
$recaudacionHoy = $stmt->fetch(PDO::FETCH_ASSOC);

// Pagos pendientes
$stmt = $pdo->prepare("
    SELECT COUNT(*) as total 
    FROM pagos 
    WHERE estado = 'pendiente'
");
$stmt->execute();
$pagosPendientes = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel de Control</title>
    <link rel="stylesheet" href="../public/assets/css/styles.css">
</head>

<body>
    <header>
        <h1>Panel de Control - <?= APP_NAME ?></h1>
        <nav>
            <a href="dashboard.php">Inicio</a>
            <a href="revisar_pagos.php">Revisar Pagos</a>
            <a href="sorteo.php">Realizar Sorteo</a>
            <a href="exportar_seleccion.php">Exportar Datos</a>
            <a href="cerrar_dia.php">Cerrar Día</a>
            <a href="?logout">Cerrar Sesión</a>
        </nav>
    </header>

    <main>
        <div class="stats-container">
            <div class="stat-card">
                <h3>Recaudación Hoy</h3>
                <p>Bs. <?= number_format($recaudacionHoy['total'], 2) ?></p>
                <p><?= (int)($recaudacionHoy['total'] / PRECIO_BOLETO) ?> boletos</p>
            </div>

            <div class="stat-card">
                <h3>Pagos Pendientes</h3>
                <p><?= $pagosPendientes['total'] ?></p>
                <a href="revisar_pagos.php">Revisar</a>
            </div>
        </div>
    </main>

    <?php if (isset($_GET['logout'])): ?>
        <script>
            if (confirm("¿Está seguro que desea cerrar sesión?")) {
                window.location.href = "logout.php";
            } else {
                window.location.href = "dashboard.php";
            }
        </script>
    <?php endif; ?>
</body>

</html>