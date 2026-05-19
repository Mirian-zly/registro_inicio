<?php
session_start();
$error = "";

$servername = "localhost";
$username = "root";
$password = "";
$database = "login_db"; // Cambia esto

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_usuario = trim($_POST["nombre_usuario"]);
    $contraseña = $_POST["contraseña"];

    if (empty($nombre_usuario) || empty($contraseña)) {
        $error = "Completa todos los campos.";
    } else {
        $stmt = $conn->prepare("SELECT id, nombre_usuario, contraseña FROM usuarios WHERE nombre_usuario = ?");
        $stmt->bind_param("s", $nombre_usuario);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($contraseña, $row["contraseña"])) {
                $_SESSION["usuario_id"] = $row["id"];
                $_SESSION["usuario_nombre"] = $row["nombre_usuario"];
                header("Location: index.php");
                exit();
            } else {
                $error = "Contraseña incorrecta.";
            }
        } else {
            $error = "Usuario no encontrado.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container login-container">
        <div class="left-section login-left">
            <h2>Hola, bienvenido.</h2>
            <p>¿No tienes una cuenta?</p>
            <a href="registro.php" class="btn-secondary">Registrarse.</a>
        </div>

        <div class="right-section login-right">
            <div class="heart-logo">💛</div>
            <h1>Iniciar sesión</h1>

            <form method="POST" class="form">
                <div class="input-group">
                    <input type="text" name="nombre_usuario" placeholder="Nombre de usuario" required>
                    <span class="icon">👤</span>
                </div>

                <div class="input-group">
                    <input type="password" name="contraseña" placeholder="Contraseña" required>
                    <span class="icon">🔒</span>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <a href="#" class="forgot-password">¿Olvidaste tu contraseña?</a>

                <button type="submit" class="btn-primary">Iniciar sesión</button>
            </form>

            <p class="social-text">O inicia sesión con plataformas sociales.</p>
            <div class="social-icons">
                <a href="#" class="social-btn">💬</a>
                <a href="#" class="social-btn">f</a>
            </div>
        </div>
    </div>
</body>
</html>