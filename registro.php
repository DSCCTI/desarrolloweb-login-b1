<?php
require 'db.php'; // usamos la conexión

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Recibir datos del formulario
    $nombre   = trim($_POST['nombre'] ?? '');
    $correo   = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    // 2. Validaciones básicas
    if ($nombre === "" || $correo === "" || $password === "") {
        $mensaje = "Todos los campos son obligatorios.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El correo no tiene un formato válido.";
    } else {
        // 3. Verificar si ya existe un usuario con ese correo
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $mensaje = "Ya existe un usuario registrado con ese correo.";
        } else {
            // 4. Hashear la contraseña
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // 5. Insertar en la base de datos
            $stmt_insert = $conn->prepare(
                "INSERT INTO usuarios (nombre, correo, password_hash) VALUES (?, ?, ?)"
            );
            $stmt_insert->bind_param("sss", $nombre, $correo, $password_hash);

            if ($stmt_insert->execute()) {
                $mensaje = "Registro exitoso. Ahora puedes iniciar sesión.";
            } else {
                $mensaje = "Error al registrar el usuario: " . $conn->error;
            }

            $stmt_insert->close();
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de usuario</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
   <div class="container">
    <h1>Registro de usuario</h1>

    <?php if ($mensaje !== ""): ?>
        <p class="msg <?php echo strpos($mensaje, 'exitoso') !== false ? 'ok' : 'error'; ?>">
            <?php echo htmlspecialchars($mensaje); ?>
        </p>
    <?php endif; ?>

    <form method="post" action="registro.php">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required>

        <label>Correo electrónico:</label><br>
        <input type="email" name="correo" required>

        <label>Contraseña:</label><br>
        <input type="password" name="password" required>

        <button type="submit">Registrarse</button>
    </form>

    <div class="link">
        <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
    </div>
</div>
</body>
</html>