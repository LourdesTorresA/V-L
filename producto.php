<?php
session_start();
require_once 'conexion.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT p.*, c.nombre AS categoria FROM producto p INNER JOIN categoria c ON p.id_categoria = c.id_categoria WHERE p.id_producto = $id";
$res = $conn->query($sql);
if ($res && $res->num_rows > 0) {
    $prod = $res->fetch_assoc();
} else {
    echo "Producto no encontrado.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($prod['nombre']); ?> - V&L Beauté</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Josefin+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Josefin Sans', Arial, sans-serif; background: #f8e9ec; margin: 0; }
        header {
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 40px;
        }
        .navbar-left, .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .logo {
            height: 40px;
        }
        .navbar a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            font-family: 'Playfair Display', serif;
        }
        .navbar a:hover {
            color: #e91e63;
        }
        .menu-productos {
            position: relative;
            display: inline-block;
        }
        .submenu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background: #fff;
            min-width: 160px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            padding: 8px 0;
            z-index: 1000;
        }
        .submenu li {
            list-style: none;
            padding: 8px 16px;
        }
        .submenu li a {
            text-decoration: none;
            color: #333;
            display: block;
            font-family: 'Josefin Sans', Arial, sans-serif;
        }
        .submenu li a:hover {
            background: #f3f3f3;
        }
        .menu-productos:hover .submenu {
            display: block;
        }
        .search-box {
            display: flex;
            align-items: center;
            background: #f3f3f3;
            padding: 5px 10px;
            border-radius: 20px;
        }
        .search-box input {
            border: none;
            outline: none;
            background: none;
            font-family: 'Josefin Sans', Arial, sans-serif;
        }
        .icon-btn {
            background: none;
            border: none;
            font-size: 1.3rem;
            cursor: pointer;
            color: #333;
        }
        .cart-count {
            background: #e91e63;
            color: white;
            font-size: 0.8rem;
            padding: 2px 6px;
            border-radius: 50%;
            position: relative;
            top: -10px;
            left: -8px;
        }
        .detalle-producto { max-width: 700px; margin: 40px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); padding: 30px; }
        .detalle-producto img { width: 100%; max-width: 350px; display: block; margin: 0 auto 20px auto; border-radius: 10px; background: #f8f6fa; }
        .detalle-producto h1 { font-family: 'Playfair Display', serif; font-size: 2rem; margin-bottom: 10px; }
        .detalle-producto .precio { color: #e91e63; font-weight: bold; font-size: 1.3rem; margin: 10px 0; }
        .detalle-producto .categoria { color: #888; font-size: 1rem; margin-bottom: 10px; }
        .detalle-producto p { font-size: 1.1rem; color: #444; }
        .btn-volver { display: inline-block; margin-top: 20px; background: #e91e63; color: #fff; padding: 8px 18px; border-radius: 8px; text-decoration: none; }
        .btn-volver:hover { background: #c2185b; }
        .btn-carrito {
            background: #e91e63;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'Josefin Sans', Arial, sans-serif;
            font-size: 1rem;
            font-weight: 600;
            margin-top: 18px;
            transition: background 0.2s;
        }
        .btn-carrito:hover { background: #c2185b; }
        /* Modal usuario */
        #usuarioModal .modal-content {
            max-width: 350px;
            align-items: center;
        }
        #usuarioModal h2 {
            color: #e91e63;
            font-family: 'Playfair Display', serif;
            margin-bottom: 18px;
        }
        #usuarioModal .btn-carrito {
            margin: 18px auto 0 auto;
            width: 80%;
        }
        /* Modal carrito */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            padding: 20px;
            width: 90%;
            max-width: 500px;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .carrito-items { max-height: 250px; overflow-y: auto; width: 100%; }
        .carrito-item { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #ddd; }
        .carrito-item span { flex: 1; }
        .qty-btn {
            padding: 2px 6px; border: 1px solid #ccc;
            margin: 0 3px; cursor: pointer;
            font-family: 'Josefin Sans', Arial, sans-serif;
        }
        .carrito-total { text-align: center; font-size: 1.2rem; font-weight: bold; margin-top: 10px; width: 100%; font-family: 'Josefin Sans', Arial, sans-serif; }
        .close-btn { background: #e91e63; color: white; border: none; padding: 6px 10px; cursor: pointer; font-family: 'Josefin Sans', Arial, sans-serif; }
        .btn-carrito {
            background: #e91e63; color: #fff; border: none;
            padding: 14px 0; border-radius: 8px;
            cursor: pointer; font-size: 1.15rem; font-weight: 600;
            margin: 32px auto 0 auto; width: 70%; display: block;
            font-family: 'Josefin Sans', Arial, sans-serif;
        }
        .btn-carrito:hover { background: #c2185b; }
    </style>
</head>
<body>
    <header>
        <div class="navbar">
            <div class="navbar-left">
                <a href="index.php">Inicio</a>
                <div class="menu-productos">
                    <a href="#">Productos ▼</a>
                    <ul class="submenu">
                        <li><a href="#">Labiales</a></li>
                        <li><a href="#">Sombras</a></li>
                        <li><a href="#">Bases</a></li>
                    </ul>
                </div>
                <a href="#">Quiénes Somos</a>
            </div>
            <img src="logo12.png" alt="Logo" class="logo">
            <div class="navbar-right">
                <div class="search-box">
                    <input type="text" id="buscarInput" placeholder="Buscar...">
                    <i class="fa fa-search" onclick="buscarProducto()"></i>
                </div>
                <i class="fa fa-user icon-btn" id="usuarioBtn"></i>
                <div style="position: relative;">
                    <i class="fa fa-shopping-cart icon-btn" id="carritoBtn"></i>
                    <span class="cart-count" id="cartCount">0</span>
                </div>
            </div>
        </div>
    </header>

    <div class="detalle-producto">
        <img src="<?php echo htmlspecialchars($prod['imagen']); ?>" alt="<?php echo htmlspecialchars($prod['nombre']); ?>">
        <h1><?php echo htmlspecialchars($prod['nombre']); ?></h1>
        <div class="categoria">Categoría: <?php echo htmlspecialchars($prod['categoria']); ?></div>
        <div class="precio">$<?php echo number_format($prod['precio'],2); ?></div>
        <p><?php echo nl2br(htmlspecialchars($prod['descripcion'])); ?></p>
        <button class="btn-carrito" onclick="agregarAlCarrito(<?php echo $prod['id_producto']; ?>, '<?php echo addslashes($prod['nombre']); ?>', <?php echo $prod['precio']; ?>)">Agregar al carrito</button>
        <br>
        <a href="index.php" class="btn-volver">← Volver al catálogo</a>
    </div>

    <!-- Modal Carrito -->
    <div class="modal" id="carritoModal">
        <div class="modal-content">
            <div style="width:100%; display:flex; justify-content:flex-end;">
                <button type="button" class="close-btn" onclick="cerrarCarrito()">Cerrar</button>
            </div>
            <h2>Tu Carrito</h2>
            <div class="carrito-items" id="carritoItems"></div>
            <div class="carrito-total">Total: $<span id="totalCarrito">0</span></div>
            <button type="button" class="btn-carrito" onclick="irACheckout()">Finalizar compra</button>
        </div>
    </div>

    <!-- Modal Usuario -->
    <div class="modal" id="usuarioModal">
        <div class="modal-content">
            <div style="width:100%; display:flex; justify-content:flex-end;">
                <button type="button" class="close-btn" onclick="cerrarUsuario()">Cerrar</button>
            </div>
            <h2>Mi Cuenta</h2>
            <button class="btn-carrito" onclick="window.location.href='login.php'">Iniciar sesión</button>
            <button class="btn-carrito" onclick="window.location.href='registro.php'">Registrarse</button>
        </div>
    </div>

    <form id="formCheckout" action="checkout.php" method="post" style="display:none;">
        <input type="hidden" name="carrito" id="inputCarrito">
    </form>

    <script>
        // Carrito simple en sessionStorage
        let carrito = [];
        if (sessionStorage.getItem('carrito')) {
            carrito = JSON.parse(sessionStorage.getItem('carrito'));
            actualizarCarrito();
        }

        function agregarAlCarrito(id, nombre, precio) {
            const item = carrito.find(p => p.id === id);
            if (item) {
                item.cantidad++;
            } else {
                carrito.push({id, nombre, precio, cantidad:1});
            }
            sessionStorage.setItem('carrito', JSON.stringify(carrito));
            actualizarCarrito();
            alert('Producto agregado al carrito');
        }

        function actualizarCarrito() {
            document.getElementById('cartCount').textContent = carrito.reduce((acc, p) => acc + p.cantidad, 0);
            const contenedor = document.getElementById('carritoItems');
            contenedor.innerHTML = '';
            let total = 0;
            carrito.forEach(p => {
                total += p.precio * p.cantidad;
                contenedor.innerHTML += `
                    <div class="carrito-item">
                        <span>${p.nombre}</span>
                        <div>
                            <button type="button" class="qty-btn" onclick="cambiarCantidad(${p.id}, -1)">-</button>
                            ${p.cantidad}
                            <button type="button" class="qty-btn" onclick="cambiarCantidad(${p.id}, 1)">+</button>
                        </div>
                        <span>$${(p.precio*p.cantidad).toFixed(2)}</span>
                        <button type="button" onclick="eliminarDelCarrito(${p.id})" class="qty-btn">x</button>
                    </div>`;
            });
            document.getElementById('totalCarrito').textContent = total.toFixed(2);
        }

        function cambiarCantidad(id, delta) {
            const item = carrito.find(p => p.id === id);
            if (item) {
                item.cantidad += delta;
                if (item.cantidad <= 0) eliminarDelCarrito(id);
            }
            sessionStorage.setItem('carrito', JSON.stringify(carrito));
            actualizarCarrito();
        }

        function eliminarDelCarrito(id) {
            carrito = carrito.filter(p => p.id !== id);
            sessionStorage.setItem('carrito', JSON.stringify(carrito));
            actualizarCarrito();
        }

        document.getElementById('carritoBtn').addEventListener('click', () => {
            document.getElementById('carritoModal').style.display = 'flex';
        });
        function cerrarCarrito() {
            document.getElementById('carritoModal').style.display = 'none';
        }

        document.getElementById('usuarioBtn').addEventListener('click', () => {
            document.getElementById('usuarioModal').style.display = 'flex';
        });
        function cerrarUsuario() {
            document.getElementById('usuarioModal').style.display = 'none';
        }

        function irACheckout() {
            if (carrito.length === 0) {
                alert("Tu carrito está vacío.");
                return;
            }
            document.getElementById('inputCarrito').value = JSON.stringify(carrito);
            document.getElementById('formCheckout').submit();
        }

        function buscarProducto() {
            const query = document.getElementById('buscarInput').value.toLowerCase();
            // No hay productos en esta vista, pero puedes implementar búsqueda si lo deseas
        }

        // cerrar modales con tecla Esc
        window.addEventListener('keydown', (e) => {
            if (e.key === "Escape") {
                cerrarCarrito();
                cerrarUsuario();
            }
        });
    </script>
</body>
</html>