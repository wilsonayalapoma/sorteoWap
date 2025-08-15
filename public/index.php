<?php require '../config/config.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <header>
        <h1><?= APP_NAME ?></h1>
        <nav>
            <a href="reglamento.php">Reglamento</a>
            <a href="participar.php">Participar</a>
            <a href="winners.php">Ganadores Anteriores</a>
        </nav>
    </header>

    <main>
        <section class="counter">
            <h2>Recaudación del día</h2>
            <div id="live-counter">Bs. <span class="amount">0.00</span></div>
            <p>Cada Bs. <?= PRECIO_BOLETO ?> = 1 boleto para el sorteo</p>
        </section>

        <section class="how-to-participate">
            <h2>¿Cómo participar?</h2>
            <ol>
                <li>Realiza tu pago por QR, TigoMoney o depósito bancario</li>
                <li>Sube tu comprobante con tus datos</li>
                <li>Recibirás tus números de rifa por WhatsApp</li>
            </ol>
            <a href="participar.php" class="cta-button">Participar Ahora</a>
        </section>
    </main>

    <script>
        // Actualización en tiempo real del contador
        function updateCounter() {
            fetch('conteo.json.php')
                .then(response => response.json())
                .then(data => {
                    document.querySelector('#live-counter .amount').textContent = data.total.toFixed(2);
                });
        }

        // Actualizar cada 30 segundos
        updateCounter();
        setInterval(updateCounter, 30000);
    </script>
</body>

</html>