<?php
session_start();
require_once 'conexion.php';

// -------------------------------------------------------------
// Validar que estén los datos de compra en sesión
// -------------------------------------------------------------
if (!isset($_SESSION['cliente'], $_SESSION['carrito'], $_SESSION['metodo'])) {
    die("Error: datos de compra incompletos.");
}

$cliente = $_SESSION['cliente'];
$carrito = $_SESSION['carrito'];
$metodo  = $_SESSION['metodo'];

// aceptar ambas claves por compatibilidad (id_usuario o usuario_id)
$id_usuario = $_SESSION['id_usuario'] ?? $_SESSION['usuario_id'] ?? null;
$nro_tarjeta = $_SESSION['nro_tarjeta'] ?? null;
$tipo_tarjeta = $_SESSION['tipo_tarjeta'] ?? null;

$total = 0.0;
foreach ($carrito as $item) {
    $total += floatval($item['precio']) * intval($item['cantidad']);
}

// -------------------------------------------------------------
// Transacción: insertar pago -> medio -> pedido -> detalles -> update stock
// -------------------------------------------------------------
$conn->begin_transaction();
try {
    // 1) Insertar registro en pago
    $stmt = $conn->prepare("INSERT INTO pago (fecha, estado, monto_total) VALUES (NOW(), 'Pendiente', ?)");
    if (!$stmt) throw new Exception("Preparar pago: " . $conn->error);
    $stmt->bind_param("d", $total);
    if (!$stmt->execute()) throw new Exception("Ejecutar pago: " . $stmt->error);
    $id_pago = $stmt->insert_id;
    $stmt->close();

    // 2) Insertar medio de pago (si la tabla 'medio' existe y tiene esas columnas)
    //    Ajusta los nombres de columnas si tu tabla es diferente.
    $stmt = $conn->prepare("INSERT INTO medio (id_pago, tipo_medio, tipo_tarjeta, nro_tarjeta) VALUES (?, ?, ?, ?)");
    if (!$stmt) throw new Exception("Preparar medio: " . $conn->error);
    // usar valores nulos cuando no vengan
    $tipo_medio_val = $metodo;
    $tipo_tarjeta_val = $tipo_tarjeta ?? null;
    $nro_tarjeta_val = $nro_tarjeta ?? null;
    $stmt->bind_param("isss", $id_pago, $tipo_medio_val, $tipo_tarjeta_val, $nro_tarjeta_val);
    if (!$stmt->execute()) throw new Exception("Ejecutar medio: " . $stmt->error);
    $stmt->close();

    // 3) Insertar pedido: si hay usuario lo incluimos, si no lo dejamos NULL
    if (!empty($id_usuario)) {
        $stmt = $conn->prepare("INSERT INTO pedido (id_usuario, fecha_pedido, estado, id_pago) VALUES (?, NOW(), 'En proceso', ?)");
        if (!$stmt) throw new Exception("Preparar pedido (con usuario): " . $conn->error);
        $stmt->bind_param("ii", $id_usuario, $id_pago);
        if (!$stmt->execute()) throw new Exception("Ejecutar pedido (con usuario): " . $stmt->error);
        $id_pedido = $stmt->insert_id;
        $stmt->close();
    } else {
        // insertar con id_usuario = NULL
        $stmt = $conn->prepare("INSERT INTO pedido (id_usuario, fecha_pedido, estado, id_pago) VALUES (NULL, NOW(), 'En proceso', ?)");
        if (!$stmt) throw new Exception("Preparar pedido (sin usuario): " . $conn->error);
        $stmt->bind_param("i", $id_pago);
        if (!$stmt->execute()) throw new Exception("Ejecutar pedido (sin usuario): " . $stmt->error);
        $id_pedido = $stmt->insert_id;
        $stmt->close();
    }

    // 4) Insertar detalles y actualizar stock
    foreach ($carrito as $item) {
        $id_producto = (int)$item['id'];
        $cantidad = (int)$item['cantidad'];
        $precio = floatval($item['precio']);

        // verificar stock actual
        $res = $conn->query("SELECT stock, nombre FROM producto WHERE id_producto = $id_producto FOR UPDATE");
        if (!$res) throw new Exception("Error al consultar producto (id $id_producto): " . $conn->error);
        $row = $res->fetch_assoc();
        if (!$row) throw new Exception("Producto no encontrado (id $id_producto).");

        if ((int)$row['stock'] < $cantidad) {
            throw new Exception("Stock insuficiente para el producto \"" . htmlspecialchars($row['nombre']) . "\". Disponible: " . (int)$row['stock']);
        }

        // insertar detalle
        $stmt = $conn->prepare("INSERT INTO pedido_detalle (id_pedido, id_producto, cantidad, precio) VALUES (?, ?, ?, ?)");
        if (!$stmt) throw new Exception("Preparar detalle: " . $conn->error);
        $stmt->bind_param("iiid", $id_pedido, $id_producto, $cantidad, $precio);
        if (!$stmt->execute()) throw new Exception("Ejecutar detalle: " . $stmt->error);
        $stmt->close();

        // actualizar stock
        $update = $conn->prepare("UPDATE producto SET stock = stock - ? WHERE id_producto = ?");
        if (!$update) throw new Exception("Preparar update stock: " . $conn->error);
        $update->bind_param("ii", $cantidad, $id_producto);
        if (!$update->execute()) throw new Exception("Ejecutar update stock: " . $update->error);
        $update->close();
    }

    // si todo ok, commit
    $conn->commit();

    // limpiar variables de compra de sesión (no cerramos sesión del usuario)
    unset($_SESSION['carrito'], $_SESSION['cliente'], $_SESSION['metodo'], $_SESSION['nro_tarjeta'], $_SESSION['tipo_tarjeta']);

} catch (Exception $e) {
    $conn->rollback();
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Confirmación de compra</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
<style>
    body {
        background: #f8e9ec;
        font-family: 'Montserrat', sans-serif;
        margin: 0; padding: 0;
        display: flex; align-items: center; justify-content: center;
        height: 100vh;
    }
    .card {
        background: #fff;
        padding: 30px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        max-width: 500px;
    }
    h2 {
        color: #4CAF50;
        font-family: 'Playfair Display', serif;
        margin-bottom: 10px;
    }
    p {
        font-size: 16px;
        margin: 6px 0;
    }
    .pedido {
        font-weight: bold;
        color: #e91e63;
        font-size: 18px;
    }
    a {
        display: inline-block;
        margin-top: 16px;
        background: #e91e63;
        color: #fff;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }
    a:hover {
        background: #c2185b;
    }
</style>
</head>
<body>
<div class="card">
    <?php if (isset($error)): ?>
        <h2 style="color:#e91e63;">⚠ Error en la compra</h2>
        <p><?php echo htmlspecialchars($error); ?></p>
        <a href="index.php">Volver a la tienda</a>
    <?php else: ?>
        <h2>Compra realizada con éxito</h2>
        <p>Gracias por tu compra, <strong><?php echo htmlspecialchars($cliente['nombre']); ?></strong>.</p>
        <p>Tu número de pedido es: <span class="pedido"><?php echo htmlspecialchars($id_pedido ?? '—'); ?></span></p>
        <p>Se ha registrado un pago por <strong>$<?php echo number_format($total,2); ?></strong></p>
        <a href="perfil.php">Ver historial de pedidos</a>
    <?php endif; ?>
</div>
</body>
</html>
