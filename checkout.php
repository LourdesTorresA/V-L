<?php 
session_start();

// ------------------------------------------------------------------------------------------------
// Lógica para guardar el carrito y redirigir al login si no hay sesión.
// ------------------------------------------------------------------------------------------------
// CORRECCIÓN: usar 'id_usuario' (coincide con login.php)
if (!isset($_SESSION['id_usuario'])) {
    // Guardar carrito temporalmente si viene por POST (desde index.js -> form)
    if (isset($_POST['carrito'])) {
        // Puede venir como JSON string
        $tmp = $_POST['carrito'];
        // Asegurarse de decodificar a array
        $decoded = json_decode($tmp, true);
        if (is_array($decoded)) {
            $_SESSION['carrito_temporal'] = $decoded;
        } else {
            // si no se pudo decodificar, intentar dejarlo vacío
            $_SESSION['carrito_temporal'] = [];
        }
    }
    header("Location: login.php?redirect=checkout.php");
    exit;
}

// ------------------------------------------------------------------------------------------------
// Inicializar el carrito de la sesión una vez que el usuario está logueado.
// ------------------------------------------------------------------------------------------------
if (isset($_POST['carrito'])) {
    $decoded = json_decode($_POST['carrito'], true);
    $_SESSION['carrito'] = is_array($decoded) ? $decoded : [];
} elseif (isset($_SESSION['carrito_temporal'])) {
    // restaurar temporal si existe
    $_SESSION['carrito'] = is_array($_SESSION['carrito_temporal']) ? $_SESSION['carrito_temporal'] : [];
    unset($_SESSION['carrito_temporal']);
}
$carrito = $_SESSION['carrito'] ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Checkout - V&L Beauté</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Josefin+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Josefin Sans', Arial, sans-serif; background: #f8e9ec; margin: 0; }
        .form-section { max-width: 450px; margin: 30px auto; background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);}
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 4px; border: 1px solid #ccc; border-radius: 6px; }
        .btn { background: #e91e63; color: #fff; border: none; padding: 10px 18px; border-radius: 6px; margin-top: 18px; cursor: pointer; font-weight: bold; }
        .btn:hover { background: #c2185b; }
        h3 { font-family: 'Playfair Display', serif; margin-bottom: 12px; }
        .resumen { margin-top: 24px; }
        ul { padding-left: 18px; }
        .paso { text-align: center; margin-bottom: 18px; font-weight: bold; color: #666; }
    </style>
</head>
<body>
<?php
// PASO 1: Datos del cliente
if (!isset($_POST['nombre']) && !isset($_GET['paso'])) {
?>
    <div class="form-section">
        <div class="paso">Paso 1 de 3: Información del cliente</div>
        <h3>Información del cliente</h3>
        <form method="post" action="checkout.php">
            <label>Nombre:</label>
            <input type="text" name="nombre" required>
            <label>Dirección de envío:</label>
            <input type="text" name="direccion" required>
            <label>Email:</label>
            <input type="email" name="email" required>
            <button class="btn" type="submit">Continuar</button>
        </form>
    </div>
<?php
// PASO 2: Selección de método de pago
} elseif (isset($_POST['nombre']) && !isset($_GET['paso'])) {
    $_SESSION['cliente'] = [
        'nombre' => htmlspecialchars($_POST['nombre']),
        'direccion' => htmlspecialchars($_POST['direccion']),
        'email' => htmlspecialchars($_POST['email'])
    ];
?>
    <div class="form-section">
        <div class="paso">Paso 2 de 3: Método de pago</div>
        <h3>Selecciona método de pago</h3>
        <form method="post" action="checkout.php?paso=pago">
            <label>Método de pago:</label>
            <select name="metodo" id="metodoPago" required onchange="mostrarCamposTarjeta()">
                <option value="">-- Selecciona un método --</option>
                <option value="Tarjeta de crédito">Tarjeta de crédito</option>
                <option value="PayPal">PayPal</option>
                <option value="Efectivo">Efectivo</option>
            </select>

            <div id="camposTarjeta" style="display:none; margin-top:15px;">
                <label>Tipo de tarjeta:</label>
                <select name="tipo_tarjeta">
                    <option value="Visa">Visa</option>
                    <option value="MasterCard">MasterCard</option>
                    <option value="American Express">American Express</option>
                </select>

                <label>Número de tarjeta:</label>
                <input type="text" name="nro_tarjeta" maxlength="19" placeholder="Ej: 1234 5678 9012 3456">

                <label>Fecha de vencimiento:</label>
                <input type="month" name="vencimiento">

                <label>CVV:</label>
                <input type="password" name="cvv" maxlength="4" placeholder="Ej: 123">
            </div>

            <button class="btn" type="submit">Siguiente</button>
        </form>
    </div>

    <script>
        function mostrarCamposTarjeta() {
            const metodo = document.getElementById('metodoPago').value;
            const campos = document.getElementById('camposTarjeta');
            campos.style.display = (metodo === "Tarjeta de crédito") ? "block" : "none";
        }
    </script>

<?php
// PASO 3: Confirmación del pedido
} elseif (isset($_GET['paso']) && $_GET['paso'] === 'pago' && isset($_POST['metodo'])) {
    // Guardar método y datos de tarjeta en sesión (si aplica)
    $_SESSION['metodo'] = htmlspecialchars($_POST['metodo']);
    if ($_SESSION['metodo'] === "Tarjeta de crédito") {
        // campos opcionales: validar mínimamente si llegan
        if (!empty($_POST['nro_tarjeta'])) {
            // sanitizar y quitar espacios
            $nro = preg_replace('/\s+/', '', $_POST['nro_tarjeta']);
            $_SESSION['nro_tarjeta'] = htmlspecialchars($nro);
        }
        if (!empty($_POST['tipo_tarjeta'])) {
            $_SESSION['tipo_tarjeta'] = htmlspecialchars($_POST['tipo_tarjeta']);
        }
        if (!empty($_POST['vencimiento'])) {
            $_SESSION['vencimiento'] = htmlspecialchars($_POST['vencimiento']);
        }
        // no guardamos CVV por seguridad en la sesión
    }
?>
    <div class="form-section resumen">
        <div class="paso">Paso 3 de 3: Confirmación</div>
        <h3>Resumen del pedido</h3>
        <p><strong>Nombre:</strong> <?php echo $_SESSION['cliente']['nombre']; ?></p>
        <p><strong>Dirección:</strong> <?php echo $_SESSION['cliente']['direccion']; ?></p>
        <p><strong>Email:</strong> <?php echo $_SESSION['cliente']['email']; ?></p>
        <p><strong>Método de pago:</strong> <?php echo $_SESSION['metodo']; ?></p>
        <?php if ($_SESSION['metodo'] === "Tarjeta de crédito" && isset($_SESSION['nro_tarjeta'])): ?>
            <p><strong>N° de tarjeta:</strong> **** **** **** <?php echo substr($_SESSION['nro_tarjeta'], -4); ?></p>
        <?php endif; ?>

        <h4>Productos:</h4>
        <?php
        $total = 0;
        if (!empty($carrito)) {
            echo '<ul>';
            foreach ($carrito as $item) {
                $subtotal = $item['precio'] * $item['cantidad'];
                $total += $subtotal;
                echo '<li>' . htmlspecialchars($item['nombre']) . ' x ' . $item['cantidad'] . ' - $' . number_format($subtotal, 2) . '</li>';
            }
            echo '</ul>';
            echo '<p><strong>Total: $' . number_format($total, 2) . '</strong></p>';
        } else {
            echo '<p style="color:red;">⚠ No hay productos en el carrito.</p>';
        }
        ?>
        <form method="post" action="confirmacion.php">
            <button class="btn" type="submit">Confirmar compra</button>
        </form>
    </div>
<?php
}
?>
<script>
// Vaciar carrito en el navegador (interfaz)
sessionStorage.removeItem('carrito');
</script>
</body>
</html>
