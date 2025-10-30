<?php  
session_start();
require_once 'conexion.php'; // debe definir $conn (mysqli)

// Mensajes
$mensaje = "";
$errores = [];

// --- comprobar sesión y rol ---
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}
$id_usuario_sesion = (int)$_SESSION['id_usuario'];

// si no tenemos rol en sesión, consultarlo
if (!isset($_SESSION['rol'])) {
    $stmtr = $conn->prepare("SELECT rol, nombre FROM usuario WHERE id_usuario = ?");
    $stmtr->bind_param("i", $id_usuario_sesion);
    $stmtr->execute();
    $resr = $stmtr->get_result();
    if ($resr && $rowr = $resr->fetch_assoc()) {
        $_SESSION['rol'] = $rowr['rol'];
        $_SESSION['nombre_usuario'] = $rowr['nombre'];
    } else {
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit;
    }
    $stmtr->close();
}

if ($_SESSION['rol'] !== 'admin') {
    die("Acceso denegado. Se requiere rol de administrador.");
}

// --- acciones: agregar/editar/eliminar/estado ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    if ($accion === 'agregar_producto') {
        $nombre = trim($_POST['nombre'] ?? '');
        $precio = floatval($_POST['precio'] ?? 0);
        $stock = intval($_POST['stock'] ?? 0);
        $descripcion = trim($_POST['descripcion'] ?? '');
        $categoria_input = trim($_POST['categoria'] ?? '');
        $imagen = trim($_POST['imagen'] ?? '');

        if ($nombre === '') $errores[] = "Nombre requerido.";
        if ($precio <= 0) $errores[] = "Precio inválido.";
        if ($categoria_input === '') $errores[] = "Selecciona o escribe una categoría.";

        if (empty($errores)) {
            // Si la categoría es un número, usarla. Si es texto, crearla si no existe
            if (ctype_digit($categoria_input)) {
                $id_categoria = intval($categoria_input);
            } else {
                $stmtc = $conn->prepare("SELECT id_categoria FROM categoria WHERE nombre = ?");
                $stmtc->bind_param("s", $categoria_input);
                $stmtc->execute();
                $res = $stmtc->get_result();
                if ($row = $res->fetch_assoc()) {
                    $id_categoria = $row['id_categoria'];
                } else {
                    $stmt_insert = $conn->prepare("INSERT INTO categoria (nombre) VALUES (?)");
                    $stmt_insert->bind_param("s", $categoria_input);
                    $stmt_insert->execute();
                    $id_categoria = $stmt_insert->insert_id;
                    $stmt_insert->close();
                    $mensaje = "Se creó la nueva categoría: " . htmlspecialchars($categoria_input) . ". ";
                }
                $stmtc->close();
            }

            // Insertar producto
            $stmt = $conn->prepare("INSERT INTO producto (id_categoria, nombre, precio, stock, descripcion, imagen) VALUES (?, ?, ?, ?, ?, ?)");
            if (!$stmt) {
                $errores[] = "Error al preparar insert producto: " . $conn->error;
            } else {
                // id_categoria (i), nombre (s), precio (d), stock (i), descripcion (s), imagen (s)
                $stmt->bind_param("isdiss", $id_categoria, $nombre, $precio, $stock, $descripcion, $imagen);
                if ($stmt->execute()) {
                    $mensaje .= "Producto agregado correctamente.";
                } else {
                    $errores[] = "Error al agregar producto: " . $conn->error;
                }
                $stmt->close();
            }
        }
    }

    // editar producto
    if ($accion === 'editar_producto') {
        $id = intval($_POST['id_producto'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $precio = floatval($_POST['precio'] ?? 0);
        $stock = intval($_POST['stock'] ?? 0);
        $descripcion = trim($_POST['descripcion'] ?? '');
        $id_categoria = intval($_POST['categoria'] ?? 0);
        $imagen = trim($_POST['imagen'] ?? '');

        if ($id <= 0) $errores[] = "ID inválido.";
        if ($nombre === '') $errores[] = "Nombre requerido.";
        if ($precio <= 0) $errores[] = "Precio inválido.";

        if (empty($errores)) {
            $stmt = $conn->prepare("UPDATE producto SET id_categoria=?, nombre=?, precio=?, stock=?, descripcion=?, imagen=? WHERE id_producto=?");
            if (!$stmt) {
                $errores[] = "Error al preparar update: " . $conn->error;
            } else {
                $stmt->bind_param("isdissi", $id_categoria, $nombre, $precio, $stock, $descripcion, $imagen, $id);
                if ($stmt->execute()) {
                    $mensaje = "Producto actualizado correctamente.";
                } else {
                    $errores[] = "Error al actualizar producto: " . $conn->error;
                }
                $stmt->close();
            }
        }
    }

    // eliminar producto
    if ($accion === 'eliminar_producto') {
        $id = intval($_POST['id_producto'] ?? 0);
        if ($id <= 0) $errores[] = "ID inválido para eliminar.";

        if (empty($errores)) {
            // Verificar si el producto está en algún pedido
            $check = $conn->prepare("SELECT COUNT(*) AS total FROM pedido_detalle WHERE id_producto = ?");
            $check->bind_param("i", $id);
            $check->execute();
            $resCheck = $check->get_result()->fetch_assoc();
            $check->close();

            $teniaPedidos = ($resCheck['total'] > 0);

            // Eliminar primero los detalles de pedido si existían
            if ($teniaPedidos) {
                $conn->query("DELETE FROM pedido_detalle WHERE id_producto = $id");
            }

            // Eliminar el producto
            $stmt = $conn->prepare("DELETE FROM producto WHERE id_producto = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                $mensaje = $teniaPedidos 
                    ? "Producto eliminado correctamente (también se eliminaron los pedidos asociados)." 
                    : "Producto eliminado correctamente.";
            } else {
                $errores[] = "Error al eliminar: " . $conn->error;
            }
            $stmt->close();
        }
    }

    // actualizar estado pedido
    if ($accion === 'actualizar_estado') {
        $id_pedido = intval($_POST['id_pedido'] ?? 0);
        $nuevo_estado = trim($_POST['estado'] ?? '');
        $estados_validos = ['En proceso', 'Empaquetado', 'Enviado', 'Entregado', 'Cancelado'];
        if ($id_pedido <= 0) $errores[] = "ID de pedido inválido.";
        if (!in_array($nuevo_estado, $estados_validos)) $errores[] = "Estado inválido.";
        if (empty($errores)) {
            $stmt = $conn->prepare("UPDATE pedido SET estado = ? WHERE id_pedido = ?");
            $stmt->bind_param("si", $nuevo_estado, $id_pedido);
            if ($stmt->execute()) {
                $mensaje = "Estado del pedido actualizado.";
            } else {
                $errores[] = "Error al actualizar estado: " . $conn->error;
            }
            $stmt->close();
        }
    }
}

// obtener datos para mostrar
$categorias = [];
$res = $conn->query("SELECT id_categoria, nombre FROM categoria ORDER BY nombre");
if ($res) {
    while ($r = $res->fetch_assoc()) $categorias[] = $r;
}

$productos = [];
$res = $conn->query("SELECT p.id_producto, p.nombre, p.precio, p.stock, p.descripcion, p.imagen, c.nombre as categoria, p.id_categoria
                     FROM producto p
                     LEFT JOIN categoria c ON p.id_categoria = c.id_categoria
                     ORDER BY p.id_producto DESC");
if ($res) {
    while ($r = $res->fetch_assoc()) $productos[] = $r;
}

$pedidos = [];
$res = $conn->query("SELECT pe.id_pedido, pe.id_usuario, pe.fecha_pedido, pe.estado, pa.monto_total, u.nombre as cliente
                     FROM pedido pe
                     LEFT JOIN pago pa ON pe.id_pago = pa.id_pago
                     LEFT JOIN usuario u ON pe.id_usuario = u.id_usuario
                     ORDER BY pe.fecha_pedido DESC");
if ($res) {
    while ($r = $res->fetch_assoc()) $pedidos[] = $r;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin - Panel V&L Beauté</title>
<link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    :root{
        --rosa-1:#f7c6d0;
        --rosa-2:#f0a6ca;
        --rosa-3:#e91e63;
        --gris:#f7f3f5;
        --texto:#333;
    }
    body{font-family:'Josefin Sans',sans-serif;background:var(--gris);margin:0;padding:20px;color:var(--texto);}
    h1{margin:0 0 12px;font-size:26px;color:var(--rosa-3)}
    .container{max-width:1100px;margin:0 auto;}
    .row{display:flex;gap:20px;flex-wrap:wrap;}
    .card{background:#fff;border-radius:10px;padding:16px;box-shadow:0 6px 18px rgba(0,0,0,0.06);flex:1;min-width:280px;}
    .card h2{font-size:18px;margin:0 0 12px;color:var(--rosa-3)}
    form input[type=text], form input[type=number], form textarea, form select {width:100%;padding:8px;margin:6px 0;border:1px solid #e6d6dd;border-radius:8px}
    form textarea{min-height:70px;resize:vertical}
    .btn {background:var(--rosa-3);color:white;padding:8px 14px;border:none;border-radius:8px;cursor:pointer;font-weight:600}
    .btn.ghost {background:transparent;color:var(--rosa-3);border:1px solid var(--rosa-2)}
    .btn.danger {background:#c2185b}
    table{width:100%;border-collapse:collapse}
    th, td{padding:8px;border-bottom:1px solid #f0e6ea;text-align:left;font-size:14px}
    .thumb{width:60px;height:60px;border-radius:8px;object-fit:cover;border:1px solid #eee}
    .actions {display:flex;gap:8px;align-items:center}
    .prod-actions {display:flex;flex-direction:column;gap:6px;align-items:flex-end}
    .small {font-size:13px;color:#666}
    .btn-compact {padding:6px 10px;border-radius:6px;font-size:13px}
    .inline-form {display:grid;grid-template-columns:60px 1fr 110px 90px;gap:8px;align-items:center}
    .inline-form .info {font-size:13px}
    @media (max-width:800px){
        .inline-form {grid-template-columns:60px 1fr;grid-auto-rows:auto}
        .prod-actions {flex-direction:row;justify-content:flex-end}
    }
    .mensaje {padding:8px;border-radius:8px;margin-bottom:10px}
    .success {background:#e8f6ef;color:#116644}
    .error {background:#feecec;color:#9a1f3a}
    select.estado {padding:6px;border-radius:6px;border:1px solid #e6d6dd}
</style>
</head>
<body>
<div class="container">
    <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px">
        <div>
            <h1>Panel de Administración</h1>
            <div class="small">Usuario: <?php echo htmlspecialchars($_SESSION['nombre_usuario'] ?? ''); ?> — Rol: <?php echo htmlspecialchars($_SESSION['rol']); ?></div>
        </div>
        <div>
            <a href="index.php" class="btn ghost" style="margin-right:8px">Ver Tienda</a>
            <a href="logout.php" class="btn">Cerrar sesión</a>
        </div>
    </header>

    <?php if ($mensaje): ?>
        <div class="mensaje success"><?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>
    <?php if (!empty($errores)): ?>
        <div class="mensaje error"><?php echo implode("<br>", array_map('htmlspecialchars',$errores)); ?></div>
    <?php endif; ?>

    <div class="row">
        <!-- AGREGAR PRODUCTO -->
        <div class="card" style="flex-basis:360px">
            <h2>Agregar producto</h2>
            <form method="post" onsubmit="return confirm('Agregar producto?')">
                <input type="hidden" name="accion" value="agregar_producto">
                <label>Nombre</label>
                <input type="text" name="nombre" required>
                <label>Precio</label>
                <input type="number" step="0.01" name="precio" required>
                <label>Stock</label>
                <input type="number" name="stock" required>
                <label>Categoría</label>
                <select name="categoria" required>
                    <option value="">-- selecciona --</option>
                    <?php foreach($categorias as $c): ?>
                        <option value="<?php echo $c['id_categoria'] ?>"><?php echo htmlspecialchars($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="small">O escribe una nueva categoría en el siguiente campo:</small>
                <input type="text" name="categoria" placeholder="Escribir nueva categoría (opcional)">
                <label>Imagen (URL)</label>
                <input type="text" name="imagen" placeholder="https://.../imagen.jpg">
                <label>Descripción</label>
                <textarea name="descripcion"></textarea>
                <div style="text-align:right;margin-top:8px">
                    <button class="btn" type="submit">Agregar</button>
                </div>
            </form>
        </div>

        <!-- LISTA PRODUCTOS -->
        <div class="card" style="flex:2 1 600px">
            <h2>Productos</h2>
            <table>
                <thead>
                    <tr><th></th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Categoria</th><th style="width:180px">Acciones</th></tr>
                </thead>
                <tbody>
                <?php if (count($productos)===0): ?>
                    <tr><td colspan="6" class="small">No hay productos.</td></tr>
                <?php else: ?>
                    <?php foreach($productos as $p): ?>
                        <tr>
                            <td>
                                <?php if (!empty($p['imagen'])): ?>
                                    <img src="<?php echo htmlspecialchars($p['imagen']) ?>" alt="" class="thumb">
                                <?php else: ?>
                                    <div style="width:60px;height:60px;border-radius:8px;background:#f3d7e0;display:flex;align-items:center;justify-content:center;color:#fff">N/A</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="font-weight:600"><?php echo htmlspecialchars($p['nombre']) ?></div>
                                <div class="small"><?php echo htmlspecialchars($p['descripcion']) ?></div>
                            </td>
                            <td>$<?php echo number_format($p['precio'],2) ?></td>
                            <td><?php echo (int)$p['stock'] ?></td>
                            <td><?php echo htmlspecialchars($p['categoria']) ?></td>
                            <td>
                                <div class="prod-actions">
                                    <button class="btn-compact btn ghost" onclick="abrirEditar(<?php echo $p['id_producto']?>)">Editar</button>

                                    <form method="post" style="margin:0;">
                                        <input type="hidden" name="accion" value="eliminar_producto">
                                        <input type="hidden" name="id_producto" value="<?php echo $p['id_producto'] ?>">
                                        <button type="submit" class="btn-compact btn danger" onclick="return confirm('Eliminar producto? Esto no se puede deshacer.')">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- EDITAR MODAL -->
    <div id="modalEditar" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);align-items:center;justify-content:center;">
        <div style="background:#fff;padding:16px;border-radius:10px;width:520px;max-width:95%;box-shadow:0 8px 30px rgba(0,0,0,0.18)">
            <h2 style="margin-top:0">Editar producto</h2>
            <form id="formEditar" method="post">
                <input type="hidden" name="accion" value="editar_producto">
                <input type="hidden" name="id_producto" id="edit_id">
                <label>Nombre</label>
                <input type="text" name="nombre" id="edit_nombre" required>
                <label>Precio</label>
                <input type="number" step="0.01" name="precio" id="edit_precio" required>
                <label>Stock</label>
                <input type="number" name="stock" id="edit_stock" required>
                <label>Categoría</label>
                <select name="categoria" id="edit_categoria">
                    <?php foreach($categorias as $c): ?>
                        <option value="<?php echo $c['id_categoria'] ?>"><?php echo htmlspecialchars($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
                <label>Imagen (URL)</label>
                <input type="text" name="imagen" id="edit_imagen">
                <label>Descripción</label>
                <textarea name="descripcion" id="edit_descripcion"></textarea>
                <div style="display:flex;justify-content:space-between;margin-top:10px">
                    <button type="button" class="btn ghost" onclick="cerrarEditar()">Cancelar</button>
                    <div>
                        <button type="submit" class="btn">Guardar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div style="height:18px"></div>

    <!-- PEDIDOS -->
    <div class="card">
        <h2>Pedidos</h2>
        <table>
            <thead><tr><th>ID</th><th>Cliente</th><th>Fecha</th><th>Estado</th><th>Total</th><th>Acción</th></tr></thead>
            <tbody>
            <?php if (count($pedidos)===0): ?>
                <tr><td colspan="6" class="small">No hay pedidos.</td></tr>
            <?php else: ?>
                <?php foreach($pedidos as $pe): ?>
                    <tr>
                        <td><?php echo $pe['id_pedido'] ?></td>
                        <td><?php echo htmlspecialchars($pe['cliente'] ?? 'Guest') ?></td>
                        <td><?php echo $pe['fecha_pedido'] ?></td>
                        <td>
                            <form method="post" style="display:flex;gap:8px;align-items:center;">
                                <input type="hidden" name="accion" value="actualizar_estado">
                                <input type="hidden" name="id_pedido" value="<?php echo $pe['id_pedido'] ?>">
                                <select name="estado" class="estado">
                                    <?php
                                    $estados = ['En proceso','Empaquetado','Enviado','Entregado','Cancelado'];
                                    foreach($estados as $est){
                                        $sel = ($pe['estado'] === $est) ? 'selected' : '';
                                        echo "<option value=\"".htmlspecialchars($est)."\" $sel>".htmlspecialchars($est)."</option>";
                                    }
                                    ?>
                                </select>
                                <button class="btn-compact btn" type="submit">Guardar</button>
                            </form>
                        </td>
                        <td>$<?php echo number_format($pe['monto_total'],2) ?></td>
                        <td><a class="btn ghost" href="ver_pedido.php?id=<?php echo $pe['id_pedido'] ?>">Ver detalles</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<script>
const productos = <?php echo json_encode($productos, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP); ?>;

function abrirEditar(id){
    const prod = productos.find(p => parseInt(p.id_producto) === parseInt(id));
    if(!prod) return alert('Producto no encontrado');
    document.getElementById('edit_id').value = prod.id_producto;
    document.getElementById('edit_nombre').value = prod.nombre;
    document.getElementById('edit_precio').value = prod.precio;
    document.getElementById('edit_stock').value = prod.stock;
    document.getElementById('edit_descripcion').value = prod.descripcion;
    document.getElementById('edit_imagen').value = prod.imagen;
    const selCat = document.getElementById('edit_categoria');
    if(selCat){
        for(let i=0;i<selCat.options.length;i++){
            if(selCat.options[i].text === prod.categoria || selCat.options[i].value == prod.id_categoria){
                selCat.selectedIndex = i; break;
            }
        }
    }
    document.getElementById('modalEditar').style.display = 'flex';
}

function cerrarEditar(){
    document.getElementById('modalEditar').style.display = 'none';
}

document.getElementById('modalEditar').addEventListener('click', function(e){
    if(e.target === this) cerrarEditar();
});
</script>
</body>
</html>
