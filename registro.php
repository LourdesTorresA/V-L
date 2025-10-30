<<?php
session_start();
require_once 'conexion.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recolección y limpieza de datos
    $usuario = trim($_POST["usuario"] ?? '');
    $email   = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';

    // Validaciones básicas
    if (empty($usuario) || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $mensaje = "Completa todos los campos correctamente. La contraseña debe tener al menos 6 caracteres.";
    } else {
        // 1) Verificar si el email ya está registrado
        $check = $conn->prepare("SELECT id_usuario FROM usuario WHERE email = ?");
        if ($check === false) {
            $mensaje = "Error en la consulta (check): " . $conn->error;
        } else {
            $check->bind_param("s", $email);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $mensaje = "Error: El correo ya está registrado.";
                $check->close();
            } else {
                $check->close();

                // 2) Insertar nuevo usuario con rol por defecto "usuario"
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $apellido_vacio = "";
                $rol = "usuario"; // 🔹 rol por defecto

                $sql = "INSERT INTO usuario (nombre, apellido, email, contrasenia, rol) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);

                if ($stmt === false) {
                    $mensaje = "Error en la consulta (insert): " . $conn->error;
                } else {
                    $stmt->bind_param("sssss", $usuario, $apellido_vacio, $email, $password_hash, $rol);
                    if ($stmt->execute()) {
                        $mensaje = "¡Registro exitoso! Ahora puedes iniciar sesión.";
                    } else {
                        $mensaje = "Error al guardar: " . $stmt->error;
                    }
                    $stmt->close();
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro | V&L Beauté</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #f8e9ec; font-family: 'Montserrat', Arial, sans-serif; }
        .registro-container { max-width: 380px; margin: 60px auto; background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(233,30,99,0.09); padding: 36px 32px 28px 32px; }
        h2 { font-family: 'Playfair Display', serif; color: #e91e63; text-align: center; margin-bottom: 24px; font-size: 2rem; }
        label { display:block; margin-top:18px; font-weight:600; color:#333; }
        input { width:100%; padding:10px; margin-top:7px; border-radius:8px; border:1px solid #e0e0e0; font-size:1rem; background:#f8f6fa; }
        .btn { background:#e91e63; color:#fff; border:none; padding:13px 0; border-radius:8px; cursor:pointer; font-size:1.1rem; font-weight:600; margin-top:28px; width:100%; box-shadow:0 2px 8px rgba(233,30,99,0.08); transition:background 0.2s; }
        .btn:hover { background:#c2185b; }
        .mensaje { margin-top:18px; text-align:center; color:#e91e63; font-weight:600; }
        .enlace-login { display:block; text-align:center; margin-top:22px; color:#e91e63; text-decoration:none; font-weight:600; }
        .enlace-login:hover { text-decoration:underline; }
    </style>
</head>
<body>
    <div class="registro-container">
        <h2>Crear cuenta</h2>
        <form method="post" autocomplete="off" novalidate>
            <label for="usuario">Usuario</label>
            <input type="text" name="usuario" id="usuario" required maxlength="30" value="<?php echo htmlspecialchars($_POST['usuario'] ?? ''); ?>">

            <label for="email">Correo electrónico</label>
            <input type="email" name="email" id="email" required maxlength="60" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">

            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" required minlength="6">

            <button class="btn" type="submit">Registrarse</button>
        </form>

        <?php if ($mensaje): ?>
            <div class="mensaje"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>

        <a class="enlace-login" href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
    </div>
</body>
</html>
