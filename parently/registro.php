<?php
session_start();
$error = "";
$exito = "";

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$database = "login_db"; // Cambia esto por el nombre de tu BD

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_usuario = trim($_POST["nombre_usuario"]);
    $email = trim($_POST["email"]);
    $contraseña = $_POST["contraseña"];
    $contraseña_confirm = $_POST["contraseña_confirm"];

    // Validaciones
    if (empty($nombre_usuario) || empty($email) || empty($contraseña)) {
        $error = "Todos los campos son obligatorios.";
    } elseif (strlen($contraseña) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres.";
    } elseif ($contraseña !== $contraseña_confirm) {
        $error = "Las contraseñas no coinciden.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email no válido.";
    } else {
        // Verificar si el usuario ya existe
        $check = $conn->prepare("SELECT id FROM usuarios WHERE nombre_usuario = ? OR email = ?");
        $check->bind_param("ss", $nombre_usuario, $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "El usuario o email ya existe.";
        } else {
            // Encriptar contraseña y guardar
            $contraseña_hash = password_hash($contraseña, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre_usuario, email, contraseña) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nombre_usuario, $email, $contraseña_hash);

            if ($stmt->execute()) {
                $exito = "¡Registro exitoso! Redirigiendo...";
                header("refresh:2;url=login.php");
            } else {
                $error = "Error al registrar. Intenta de nuevo.";
            }
            $stmt->close();
        }
        $check->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <div class="left-section">
            <div class="heart-logo">💛</div>
            <h1>Registro</h1>

            <form method="POST" class="form">
                <div class="input-group">
                    <input type="text" name="nombre_usuario" placeholder="Nombre de usuario" required>
                    <span class="icon">👤</span>
                </div>

                <div class="input-group">
                    <input type="email" name="email" placeholder="Email" required>
                    <span class="icon">✉️</span>
                </div>

                <div class="input-group">
                    <input type="password" name="contraseña" placeholder="Contraseña" required>
                    <span class="icon">🔒</span>
                </div>

                <div class="input-group">
                    <input type="password" name="contraseña_confirm" placeholder="Confirmar contraseña" required>
                    <span class="icon">🔒</span>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($exito): ?>
                    <div class="alert alert-success"><?php echo $exito; ?></div>
                <?php endif; ?>

                <button type="submit" class="btn-primary">Registrarse</button>
            </form>

            <p class="social-text">O inicia sesión con plataformas sociales.</p>
            <div class="social-icons">
                <a href="#" class="social-btn">💬</a>
                <a href="#" class="social-btn">f</a>
            </div>

            <p class="login-link">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
        </div>

        <div class="right-section">
            <h2>Bienvenido de nuevo</h2>
            <p>¿Ya tienes una cuenta?</p>
            <a href="login.php" class="btn-secondary">Iniciar sesión</a>
        </div>
    </div>
</body>
</html>