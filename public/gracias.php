<?php require '../config/config.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Gracias por participar! | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <header>
        <h1>¡Gracias por participar!</h1>
        <a href="index.php">← Volver al inicio</a>
    </header>

    <main>
        <div class="thank-you-container">
            <div class="thank-you-card">
                <h2>Tu participación ha sido registrada</h2>
                <div class="icon">✓</div>

                <div class="thank-you-message">
                    <p>Hemos recibido tu comprobante de pago y lo estamos revisando.</p>
                    <p>Una vez aprobado, recibirás tus números de rifa por WhatsApp en el número que nos proporcionaste.</p>
                </div>

                <div class="next-steps">
                    <h3>Próximos pasos:</h3>
                    <ol>
                        <li>Revisaremos tu comprobante (esto puede tomar algunas horas)</li>
                        <li>Recibirás tus números de rifa por WhatsApp</li>
                        <li>El sorteo se realizará hoy a las 8:00 PM</li>
                        <li>Los resultados se publicarán en esta página</li>
                    </ol>
                </div>

                <div class="contact-info">
                    <p>Si tienes alguna duda, contáctanos al:</p>
                    <p class="whatsapp-number">+591 73241949</p>
                </div>

                <a href="index.php" class="cta-button">Volver al inicio</a>
            </div>
        </div>
    </main>
</body>

</html>