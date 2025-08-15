<?php require '../config/config.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reglamento de la Rifa | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        /* Estilos específicos para la página de reglamento */
        .reglamento-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .reglamento-header {
            text-align: center;
            margin-bottom: 2rem;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 1rem;
        }

        .reglamento-section {
            margin-bottom: 2rem;
        }

        .reglamento-section h2 {
            color: #2c3e50;
            border-left: 4px solid #2c3e50;
            padding-left: 1rem;
        }

        .reglamento-list {
            padding-left: 1.5rem;
        }

        .reglamento-list li {
            margin-bottom: 0.5rem;
        }

        .highlight {
            background-color: #fff8e1;
            padding: 1rem;
            border-left: 4px solid #ffc107;
            margin: 1rem 0;
        }

        .important-note {
            background-color: #ffebee;
            padding: 1rem;
            border-left: 4px solid #c62828;
            margin: 1rem 0;
        }
    </style>
</head>

<body>
    <header>
        <h1>Reglamento de Participación</h1>
        <nav>
            <a href="index.php">← Volver al inicio</a>
        </nav>
    </header>

    <main>
        <div class="reglamento-container">
            <div class="reglamento-header">
                <h1><?= APP_NAME ?></h1>
                <p>Normas y condiciones para participar en nuestros sorteos diarios</p>
                <p class="highlight">Fecha de última actualización: <?= date('d/m/Y') ?></p>
            </div>

            <div class="reglamento-section">
                <h2>1. Sobre los sorteos</h2>
                <ul class="reglamento-list">
                    <li>Los sorteos se realizan <strong>diariamente</strong> a las 8:00 PM.</li>
                    <li>Cada día constituye un sorteo independiente.</li>
                    <li>Los boletos adquiridos solo son válidos para el sorteo del día en que fueron comprados.</li>
                    <li>Se seleccionarán <strong>3 ganadores</strong> por sorteo.</li>
                </ul>
            </div>

            <div class="reglamento-section">
                <h2>2. Adquisición de boletos</h2>
                <ul class="reglamento-list">
                    <li>Cada boleto tiene un valor de <strong>Bs. <?= PRECIO_BOLETO ?></strong>.</li>
                    <li>Puedes comprar tantos boletos como desees.</li>
                    <li>Los pagos se realizan mediante:
                        <ul>
                            <li>Transferencia QR</li>
                            <li>TigoMoney</li>
                            <li>Depósitos bancarios</li>
                        </ul>
                    </li>
                    <li>Debes enviar el comprobante de pago para validar tu participación.</li>
                </ul>

                <div class="highlight">
                    <strong>Importante:</strong> Los boletos solo se asignarán después de verificado el pago.
                    La verificación puede tardar hasta 2 horas dependiendo del volumen de participantes.
                </div>
            </div>

            <div class="reglamento-section">
                <h2>3. Distribución de premios</h2>
                <ul class="reglamento-list">
                    <li>El <strong>50%</strong> de la recaudación del día será para el 1er premio.</li>
                    <li>El <strong>30%</strong> de la recaudación del día será para el 2do premio.</li>
                    <li>El <strong>20%</strong> de la recaudación del día será para el 3er premio.</li>
                    <li>Los montos exactos se publicarán antes de cada sorteo.</li>
                </ul>
            </div>

            <div class="reglamento-section">
                <h2>4. Selección de ganadores</h2>
                <ul class="reglamento-list">
                    <li>Los ganadores se seleccionarán mediante un sistema aleatorio computarizado.</li>
                    <li>El proceso de sorteo será transmitido en vivo por nuestra página de Facebook.</li>
                    <li>Los resultados se publicarán en nuestra página web y se notificarán a los ganadores por WhatsApp.</li>
                </ul>
            </div>

            <div class="reglamento-section">
                <h2>5. Reclamación de premios</h2>
                <ul class="reglamento-list">
                    <li>Los ganadores tienen <strong>24 horas</strong> para reclamar su premio.</li>
                    <li>Deben presentar su documento de identidad para verificación.</li>
                    <li>Los pagos se realizarán mediante transferencia bancaria o móvil.</li>
                </ul>

                <div class="important-note">
                    <strong>Nota:</strong> Pasadas las 24 horas sin reclamar, el premio será donado a una institución benéfica.
                </div>
            </div>

            <div class="reglamento-section">
                <h2>6. Disposiciones generales</h2>
                <ul class="reglamento-list">
                    <li>Los participantes deben ser mayores de 18 años.</li>
                    <li>Cada participante es responsable de proporcionar información correcta y actualizada.</li>
                    <li>La organización se reserva el derecho de descalificar participantes que no cumplan con las normas.</li>
                    <li>Cualquier situación no prevista en este reglamento será resuelta por los organizadores.</li>
                </ul>
            </div>

            <div class="reglamento-section">
                <p style="text-align: center; font-style: italic;">
                    Al participar en nuestros sorteos, aceptas automáticamente todos los términos y condiciones establecidos en este reglamento.
                </p>
                <p style="text-align: center; margin-top: 2rem;">
                    <a href="participar.php" class="cta-button">Quiero Participar</a>
                </p>
            </div>
        </div>
    </main>
</body>

</html>