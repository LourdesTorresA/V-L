<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "vel");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$id_usuario = $_SESSION['id_usuario'];

$sql = "SELECT p.id_pedido, p.fecha_pedido, p.estado, pg.monto_total
        FROM pedido p
        INNER JOIN pago pg ON p.id_pago = pg.id_pago
        WHERE p.id_usuario = ?
        ORDER BY p.fecha_pedido DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mi Perfil | V&L Beauté</title>
<style>
    body { background:#f8e9ec; font-family: Arial, sans-serif; }
    .perfil-container { max-width:700px;margin:40px auto;background:#fff;padding:24px;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,0.08);}
    h2{color:#e91e63;text-align:center;margin-bottom:18px;font-family:Georgia,serif;}
    table { width:100%; border-collapse:collapse; margin-top:18px; }
    th,td { border:1px solid #ddd; padding:10px; text-align:center; }
    th { background:#f8e9ec; }
</style>
</head>
<body>
<div class="perfil-container">
    <h2>Historial de pedidos</h2>
    <?php if ($res->num_rows > 0): ?>
        <table>
            <tr><th>ID Pedido</th><th>Fecha</th><th>Estado</th><th>Total</th></tr>
            <?php while ($row = $res->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id_pedido']; ?></td>
                    <td><?php echo $row['fecha_pedido']; ?></td>
                    <td><?php echo $row['estado']; ?></td>
                    <td>$<?php echo number_format($row['monto_total'],2); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No tienes pedidos registrados.</p>
    <?php endif; ?>
    <p style="margin-top:18px;text-align:center;"><a href="index.php">← Volver al inicio</a></p>
</div>
</body>
</html>
