<?php
session_start();
require_once 'conexion.php'; // Debe definir $conn (mysqli)

// Validar conexión
if (!isset($conn) || !$conn) {
    die("Error: conexión a la base de datos no disponible.");
}

// Validar sesión mínima
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

// Obtener id del pedido
$id_pedido = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id_pedido <= 0) {
    die("Pedido inválido.");
}

/*
  Consulta principal: traemos pedido + pago + usuario.
  NOTA: si tu estructura de tablas tiene nombres distintos, ajusta los
  nombres de columnas en la SELECT (por ejemplo si "email" en usuario se llama otra cosa).
*/
$sqlPedido = "
    SELECT pe.id_pedido,
           pe.id_usuario,
           pe.fecha_pedido,
           pe.estado,
           pe.id_pago,
           pa.monto_total,
           u.nombre AS cliente_nombre,
           u.email AS cliente_email
    FROM pedido pe
    LEFT JOIN pago pa ON pe.id_pago = pa.id_pago
    LEFT JOIN usuario u ON pe.id_usuario = u.id_usuario
    WHERE pe.id_pedido = ?
    LIMIT 1
";

$stmt = $conn->prepare($sqlPedido);
if ($stmt === false) {
    die("Error al preparar consulta de pedido: " . $conn->error);
}
$stmt->bind_param("i", $id_pedido);
if (!$stmt->execute()) {
    $stmt->close();
    die("Error al ejecutar consulta de pedido: " . $conn->error);
}
$res = $stmt->get_result();
if (!$res || $res->num_rows === 0) {
    $stmt->close();
    die("Pedido no encontrado.");
}
$pedido = $res->fetch_assoc();
$stmt->close();

// Consulta detalles del pedido (productos)
$sqlDetalles = "
    SELECT pd.id_producto,
       pd.cantidad,
       pd.precio,
       pr.nombre,
       pr.imagen
FROM pedido_detalle pd
LEFT JOIN producto pr ON pd.id_producto = pr.id_producto
WHERE pd.id_pedido = ?

";
$stmt2 = $conn->prepare($sqlDetalles);
if ($stmt2 === false) {
    die("Error al preparar consulta de detalles: " . $conn->error);
}
$stmt2->bind_param("i", $id_pedido);
if (!$stmt2->execute()) {
    $stmt2->close();
    die("Error al ejecutar consulta de detalles: " . $conn->error);
}
$det_res = $stmt2->get_result();
$detalles = [];
while ($r = $det_res->fetch_assoc()) $detalles[] = $r;
$stmt2->close();

// Datos de cliente desde sesión (si existen)
$cliente_session = $_SESSION['cliente'] ?? null;
$cliente_nombre = $cliente_session['nombre'] ?? $pedido['cliente_nombre'] ?? 'Desconocido';
$cliente_email = $cliente_session['email'] ?? $pedido['cliente_email'] ?? '';
$cliente_direccion = $cliente_session['direccion'] ?? 'No registrada';

// Calcular total si hace falta
$total_calculado = 0.0;
foreach ($detalles as $it) {
    $total_calculado += floatval($it['precio']) * intval($it['cantidad']);
}
$total_mostrar = $pedido['monto_total'] ?? $total_calculado;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ver Pedido #<?php echo htmlspecialchars($pedido['id_pedido']); ?></title>
<link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{
    --rosa-3:#e91e63;
    --gris:#f7f3f5;
    --texto:#333;
}
body{font-family:'Josefin Sans',sans-serif;background:var(--gris);margin:0;padding:20px;color:var(--texto);}
.container{max-width:900px;margin:0 auto;}
.card{background:#fff;border-radius:10px;padding:18px;box-shadow:0 6px 18px rgba(0,0,0,0.06);margin-bottom:16px;}
h1{color:var(--rosa-3);margin:0 0 8px}
.small{color:#666;font-size:14px}
.table{width:100%;border-collapse:collapse}
.table th,.table td{padding:10px;border-bottom:1px solid #f0e6ea;text-align:left}
.thumb{width:64px;height:64px;object-fit:cover;border-radius:8px;border:1px solid #eee}
.total{font-weight:700;color:var(--rosa-3);font-size:18px}
.btn{background:var(--rosa-3);color:#fff;padding:8px 12px;border-radius:8px;text-decoration:none;display:inline-block}
.info-row{display:flex;gap:12px;flex-wrap:wrap}
.info-box{background:#fbf0f4;padding:10px;border-radius:8px;border:1px solid #f3d7df}
</style>
</head>
<body>
<div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <h1>Pedido #<?php echo htmlspecialchars($pedido['id_pedido']); ?></h1>
        <div class="small">Fecha: <?php echo htmlspecialchars($pedido['fecha_pedido']); ?></div>
    </div>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap">
            <div style="flex:1">
                <h3>Cliente</h3>
                <div class="small"><?php echo htmlspecialchars($cliente_nombre); ?></div>
                <div class="small"><?php echo htmlspecialchars($cliente_email); ?></div>
            </div>
            <div style="flex:1">
                <h3>Envío</h3>
                <div class="info-box"><?php echo nl2br(htmlspecialchars($cliente_direccion)); ?></div>
            </div>
            <div style="flex:1">
                <h3>Estado</h3>
                <div class="small"><?php echo htmlspecialchars($pedido['estado']); ?></div>
                <div style="margin-top:8px">Pago: <strong><?php echo htmlspecialchars($pedido['id_pago'] ?? 'N/A'); ?></strong></div>
            </div>
        </div>
    </div>

    <div class="card">
        <h3>Productos</h3>
        <table class="table">
            <thead>
                <tr>
                    <th></th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio unitario</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($detalles) === 0): ?>
                    <tr><td colspan="5" class="small">No hay items en este pedido.</td></tr>
                <?php else: ?>
                    <?php foreach ($detalles as $it): ?>
                        <tr>
                            <td>
                                <?php if (!empty($it['imagen'])): ?>
                                    <img src="<?php echo htmlspecialchars($it['imagen']); ?>" class="thumb" alt="">
                                <?php else: ?>
                                    <div style="width:64px;height:64px;border-radius:8px;background:#f3d7e0;display:inline-block"></div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($it['nombre']); ?></td>
                            <td><?php echo (int)$it['cantidad']; ?></td>
                            <td>$<?php echo number_format(floatval($it['precio']),2); ?></td>
                            <td>$<?php echo number_format(floatval($it['precio']) * intval($it['cantidad']),2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="display:flex;justify-content:flex-end;margin-top:12px;align-items:center;gap:16px">
            <div class="small">Total registrado (pago):</div>
            <div class="total">$<?php echo number_format($total_mostrar,2); ?></div>
        </div>
    </div>

    <div style="display:flex;gap:8px">
        <a class="btn" href="admin.php">Volver</a>
    </div>
</div>
</body>
</html>
