<?php require '../config/config.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganadores Anteriores | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        /* Estilos específicos para la página de ganadores */
        .winners-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .winners-header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #2c3e50;
        }

        .search-form {
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
        }

        .search-form input[type="date"] {
            flex: 1;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .winners-list {
            margin-top: 2rem;
        }

        .winner-day {
            margin-bottom: 3rem;
            border-bottom: 1px solid #eee;
            padding-bottom: 2rem;
        }

        .winner-day:last-child {
            border-bottom: none;
        }

        .winner-day-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px dashed #ddd;
        }

        .winner-day-date {
            font-size: 1.25rem;
            color: #2c3e50;
            font-weight: bold;
        }

        .winner-day-total {
            font-size: 1rem;
            color: #666;
        }

        .winners-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .winner-card {
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .winner-card.puesto-1 {
            background-color: #fff8e1;
            border-top: 4px solid #ffc107;
        }

        .winner-card.puesto-2 {
            background-color: #e8f5e9;
            border-top: 4px solid #4caf50;
        }

        .winner-card.puesto-3 {
            background-color: #e3f2fd;
            border-top: 4px solid #2196f3;
        }

        .winner-position {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .winner-prize {
            font-size: 1.25rem;
            color: #2e7d32;
            font-weight: bold;
            margin: 0.5rem 0;
        }

        .winner-info {
            margin: 0.5rem 0;
        }

        .winner-ticket {
            font-family: monospace;
            background-color: #f5f5f5;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            display: inline-block;
        }

        .no-winners {
            text-align: center;
            padding: 2rem;
            background-color: #f5f5f5;
            border-radius: 8px;
        }

        @media (max-width: 600px) {
            .search-form {
                flex-direction: column;
            }

            .winner-day-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>
</head>

<body>
    <header>
        <h1>Ganadores Anteriores</h1>
        <nav>
            <a href="index.php">← Volver al inicio</a>
        </nav>
    </header>

    <main>
        <div class="winners-container">
            <div class="winners-header">
                <h2>Historial de Ganadores</h2>
                <p>Consulta los resultados de sorteos anteriores</p>
            </div>

            <form method="get" class="search-form">
                <input type="date" name="fecha" id="fecha" value="<?= isset($_GET['fecha']) ? htmlspecialchars($_GET['fecha']) : '' ?>">
                <button type="submit" class="cta-button">Buscar</button>
                <a href="winners.php" class="cta-button">Ver Todos</a>
            </form>

            <div class="winners-list">
                <?php
                try {
                    // Consulta para obtener los sorteos con ganadores
                    $sql = "
                        SELECT s.id, s.fecha, s.total_recaudado, s.ejecutado,
                               COUNT(g.id) as cantidad_ganadores
                        FROM sorteos s
                        LEFT JOIN ganadores g ON s.id = g.sorteo_id
                        WHERE s.ejecutado = 1
                    ";

                    // Filtrar por fecha si se especificó
                    if (isset($_GET['fecha']) && !empty($_GET['fecha'])) {
                        $sql .= " AND s.fecha = :fecha";
                        $params = [':fecha' => $_GET['fecha']];
                    } else {
                        $params = [];
                    }

                    $sql .= " GROUP BY s.id ORDER BY s.fecha DESC LIMIT 10";

                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($params);
                    $sorteos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if (empty($sorteos)) {
                        echo '<div class="no-winners">';
                        if (isset($_GET['fecha'])) {
                            echo '<p>No se encontraron resultados para la fecha seleccionada.</p>';
                        } else {
                            echo '<p>Aún no hay sorteos realizados.</p>';
                            echo '<p>El primer sorteo se realizará hoy a las 8:00 PM.</p>';
                        }
                        echo '</div>';
                    } else {
                        foreach ($sorteos as $sorteo) {
                            // Obtener los ganadores de este sorteo
                            $stmt = $pdo->prepare("
                                SELECT g.puesto, g.premio, b.numero, p.nombre
                                FROM ganadores g
                                JOIN boletos b ON g.boleto_id = b.id
                                JOIN participantes p ON g.participante_id = p.id
                                WHERE g.sorteo_id = ?
                                ORDER BY g.puesto
                            ");
                            $stmt->execute([$sorteo['id']]);
                            $ganadores = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            if (!empty($ganadores)) {
                                echo '<div class="winner-day">';
                                echo '<div class="winner-day-header">';
                                echo '<div>';
                                echo '<span class="winner-day-date">' . date('d/m/Y', strtotime($sorteo['fecha'])) . '</span>';
                                echo '<span class="winner-day-total"> - Recaudado: Bs. ' . number_format($sorteo['total_recaudado'], 2) . '</span>';
                                echo '</div>';
                                echo '<a href="ver_sorteo.php?id=' . $sorteo['id'] . '" class="cta-button small">Ver Detalles</a>';
                                echo '</div>';

                                echo '<div class="winners-grid">';
                                foreach ($ganadores as $ganador) {
                                    echo '<div class="winner-card puesto-' . $ganador['puesto'] . '">';
                                    echo '<div class="winner-position">' . $ganador['puesto'] . '° Lugar</div>';
                                    echo '<div class="winner-prize">Bs. ' . number_format($ganador['premio'], 2) . '</div>';
                                    echo '<div class="winner-info"><strong>Ganador:</strong> ' . htmlspecialchars($ganador['nombre']) . '</div>';
                                    echo '<div class="winner-info"><strong>Boleto:</strong> <span class="winner-ticket">' . $ganador['numero'] . '</span></div>';
                                    echo '</div>';
                                }
                                echo '</div>'; // cierre de winners-grid
                                echo '</div>'; // cierre de winner-day
                            }
                        }
                    }
                } catch (PDOException $e) {
                    echo '<div class="alert error">Error al cargar los ganadores: ' . htmlspecialchars($e->getMessage()) . '</div>';
                }
                ?>
            </div>
        </div>
    </main>

    <script>
        // Establecer la fecha máxima como hoy
        document.getElementById('fecha').max = new Date().toISOString().split("T")[0];
    </script>
</body>

</html>