<?php
session_start();
require_once 'conexion.php';
$mensaje = "";
$redirect = $_GET['redirect'] ?? 'index.php'; // Si viene desde checkout.php, se guarda

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
        $mensaje = "Completa todos los campos correctamente.";
    } else {
        // Incluimos el rol también
        $stmt = $conn->prepare("SELECT id_usuario, nombre, contrasenia, rol FROM usuario WHERE email = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($res->num_rows > 0) {
                $row = $res->fetch_assoc();

                if (password_verify($password, $row['contrasenia'])) {
                    // Guardamos toda la sesión del usuario
                    $_SESSION['id_usuario'] = $row['id_usuario'];
                    $_SESSION['usuario'] = $row['nombre'];
                    $_SESSION['email'] = $email;
                    $_SESSION['rol'] = $row['rol']; // 🔹 guardamos el rol

                    // Si es admin, lo enviamos directo al panel
                    if ($row['rol'] === 'admin') {
                        header("Location: admin.php");
                    } else {
                        header("Location: $redirect");
                    }
                    exit;
                } else {
                    $mensaje = "Contraseña incorrecta.";
                }
            } else {
                $mensaje = "Correo no registrado.";
            }
            $stmt->close();
        } else {
            $mensaje = "Error al preparar la consulta: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Iniciar sesión | V&L Beauté</title>
<style>
    body { background:#f8e9ec; font-family: Arial, sans-serif; }
    .login-container { max-width:380px;margin:60px auto;background:#fff;padding:36px;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,0.06); }
    h2{color:#e91e63;text-align:center;margin-bottom:18px;font-family:Georgia,serif;}
    label{display:block;margin-top:10px;font-weight:600;}
    input{width:100%;padding:10px;border-radius:8px;border:1px solid #e0e0e0;margin-top:6px;background:#f8f6fa}
    .btn{background:#e91e63;color:#fff;border:none;padding:12px;border-radius:8px;margin-top:18px;width:100%;cursor:pointer}
    .mensaje{color:#e91e63;text-align:center;margin-top:12px;font-weight:600}
</style>
</head>
<body>
<div class="login-container">
    <h2>Iniciar sesión</h2>
    <form method="post" action="login.php?redirect=<?php echo htmlspecialchars($redirect); ?>">
        <label for="email">Correo electrónico</label>
        <input type="email" name="email" id="email" required>
        <label for="password">Contraseña</label>
        <input type="password" name="password" id="password" required>
        <button class="btn" type="submit">Ingresar</button>
    </form>
    <?php if ($mensaje): ?><div class="mensaje"><?php echo htmlspecialchars($mensaje); ?></div><?php endif; ?>
    <p style="text-align:center;margin-top:12px"><a href="registro.php">¿No tienes cuenta? Regístrate</a></p>
</div>
</body>
</html>
