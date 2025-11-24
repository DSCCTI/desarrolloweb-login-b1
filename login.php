<?php
session_start();
require 'db.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo   = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($correo === "" || $password === "") {
        $mensaje = "Debes ingresar correo y contraseña.";
    } else {
        // Buscar al usuario por correo
        $stmt = $conn->prepare("SELECT id, nombre, password_hash FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $nombre, $password_hash);
            $stmt->fetch();

            // Verificar contraseña
            if (password_verify($password, $password_hash)) {
                // Guardar datos en la sesión
                $_SESSION['usuario_id'] = $id;
                $_SESSION['usuario_nombre'] = $nombre;

                // Redirigir a página protegida
                header("Location: home.php");
                exit;
            } else {
                $mensaje = "Contraseña incorrecta.";
            }
        } else {
            $mensaje = "No existe un usuario con ese correo.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <h1>Iniciar sesión</h1>

    <?php if ($mensaje !== ""): ?>
        <p class="msg error"><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">
        <label>Correo electrónico:</label>
        <input type="email" name="correo" required>

        <label>Contraseña:</label>
        <input type="password" name="password" required>

        <button type="submit">Entrar</button>
    </form>

    <div class="link">
        <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </div>
</div>
</body>
</html>