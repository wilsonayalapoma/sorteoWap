<nav class="admin-nav">
    <a href="dashboard.php">Inicio</a>
    <a href="revisar_pagos.php">Revisar Pagos</a>
    <a href="sorteo.php">Realizar Sorteo</a>
    <a href="cerrar_dia.php" class="active">Cerrar Día</a>
    <a href="exportar_csv.php">Exportar Datos</a>
    <a href="?logout">Cerrar Sesión</a>
</nav>

<?php if (isset($_GET['logout'])): ?>
    <script>
        if (confirm("¿Estás seguro de cerrar sesión?")) {
            window.location.href = "logout.php";
        }
    </script>
<?php endif; ?>