<?php
require '../config/config.php';
requireAdminAuth();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exportar Datos | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="../public/assets/css/styles.css">
    <style>
        .export-container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .export-option {
            margin-bottom: 1.5rem;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            transition: all 0.3s;
        }

        .export-option:hover {
            border-color: #3498db;
            background-color: #f8f9fa;
        }

        .export-option h3 {
            margin-top: 0;
            color: #2c3e50;
        }

        .btn-export {
            display: inline-block;
            padding: 0.5rem 1rem;
            background-color: #27ae60;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-export:hover {
            background-color: #219653;
        }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="export-container">
        <h1>Exportar Datos</h1>
        <p>Selecciona el tipo de datos que deseas exportar:</p>

        <div class="export-option">
            <h3>Participantes</h3>
            <p>Listado completo de todos los participantes registrados.</p>
            <a href="exportar_csv.php?type=participantes" class="btn-export">Exportar Participantes</a>
        </div>

        <div class="export-option">
            <h3>Pagos</h3>
            <p>Historial de todos los pagos registrados con su estado.</p>
            <a href="exportar_csv.php?type=pagos" class="btn-export">Exportar Pagos</a>
        </div>

        <div class="export-option">
            <h3>Boletos</h3>
            <p>Listado de todos los boletos generados en el sistema.</p>
            <a href="exportar_csv.php?type=boletos" class="btn-export">Exportar Boletos</a>
        </div>

        <div class="export-option">
            <h3>Sorteos</h3>
            <p>Historial de sorteos realizados con montos recaudados.</p>
            <a href="exportar_csv.php?type=sorteos" class="btn-export">Exportar Sorteos</a>
        </div>

        <div class="export-option">
            <h3>Ganadores</h3>
            <p>Listado de todos los ganadores de sorteos anteriores.</p>
            <a href="exportar_csv.php?type=ganadores" class="btn-export">Exportar Ganadores</a>
        </div>
    </div>
</body>

</html>