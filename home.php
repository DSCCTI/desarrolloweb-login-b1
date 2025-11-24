<?php
session_start();

// Si no hay sesión, redirigir a login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$nombre = $_SESSION['usuario_nombre'] ?? 'Usuario';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio - Página protegida</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <h1>Bienvenido, <?php echo htmlspecialchars($nombre); ?></h1>

    <p>Esta es una página protegida. Solo usuarios autenticados pueden verla.</p>

    <p><a href="logout.php">Cerrar sesión</a></p>
</div>
</body>
</html>