<?php
require '../config/config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validar datos
        $nombre = sanitizeInput($_POST['nombre']);
        $telefono = sanitizeInput($_POST['telefono']);
        $documento = sanitizeInput($_POST['documento']);
        $monto = (float)$_POST['monto'];
        $metodo = sanitizeInput($_POST['metodo']);
        $fecha = date('Y-m-d');

        if (empty($nombre) || empty($telefono) || empty($documento) || $monto < PRECIO_BOLETO) {
            throw new Exception("Por favor complete todos los campos correctamente");
        }

        // Procesar imagen del comprobante
        $comprobantePath = null;
        if (isset($_FILES['comprobante'])) {
            $file = $_FILES['comprobante'];

            if ($file['error'] === UPLOAD_ERR_OK) {
                if ($file['size'] > MAX_UPLOAD_SIZE) {
                    throw new Exception("El archivo es demasiado grande (máximo 2MB)");
                }

                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

                if (!in_array($ext, $allowed)) {
                    throw new Exception("Formato de archivo no permitido. Use JPG, PNG o PDF");
                }

                // Crear directorio si no existe
                if (!is_dir(UPLOAD_DIR)) {
                    mkdir(UPLOAD_DIR, 0755, true);
                }

                $filename = uniqid() . '.' . $ext;
                $comprobantePath = 'assets/uploads/' . $filename;
                move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $filename);
            }
        }

        // Iniciar transacción
        $pdo->beginTransaction();

        // Insertar participante
        $stmt = $pdo->prepare("
            INSERT INTO participantes (nombre, telefono, documento) 
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$nombre, $telefono, $documento]);
        $participanteId = $pdo->lastInsertId();

        // Insertar pago
        $stmt = $pdo->prepare("
            INSERT INTO pagos (
                participante_id, fecha, monto, metodo, comprobante_path, estado
            ) VALUES (?, ?, ?, ?, ?, 'pendiente')
        ");
        $stmt->execute([
            $participanteId,
            $fecha,
            $monto,
            $metodo,
            $comprobantePath
        ]);

        // Confirmar transacción
        $pdo->commit();

        // Redirigir a página de gracias
        redirect('gracias.php');
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Participar en la Rifa</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <header>
        <h1>Participar en <?= APP_NAME ?></h1>
        <a href="index.php">← Volver al inicio</a>
    </header>

    <main>
        <?php if ($error): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nombre">Nombre Completo*</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono/WhatsApp*</label>
                <input type="tel" id="telefono" name="telefono" required>
            </div>

            <div class="form-group">
                <label for="documento">Número de Documento*</label>
                <input type="text" id="documento" name="documento" required>
            </div>

            <div class="form-group">
                <label for="monto">Monto Pagado (Bs.)*</label>
                <input type="number" id="monto" name="monto" min="<?= PRECIO_BOLETO ?>" step="0.01" required>
                <small>Cada Bs. <?= PRECIO_BOLETO ?> = 1 boleto</small>
            </div>

            <div class="form-group">
                <label for="metodo">Método de Pago*</label>
                <select id="metodo" name="metodo" required>
                    <option value="">Seleccione...</option>
                    <option value="QR">Pago por QR</option>
                    <option value="TigoMoney">TigoMoney</option>
                    <option value="Depósito">Depósito Bancario</option>
                </select>
            </div>

            <div class="form-group">
                <label for="comprobante">Comprobante de Pago*</label>
                <input type="file" id="comprobante" name="comprobante" accept="image/*,.pdf" required>
                <small>Formatos: JPG, PNG o PDF (máx. 2MB)</small>
            </div>

            <button type="submit">Enviar Participación</button>
        </form>
    </main>
</body>

</html>