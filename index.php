<?php
session_start();
require_once 'conexion.php'; // debe definir $conn (mysqli)

// Obtener productos y categorías
$sql = "SELECT p.id_producto, p.nombre, p.precio, p.descripcion, p.imagen, p.stock, c.nombre AS categoria
        FROM producto p
        INNER JOIN categoria c ON p.id_categoria = c.id_categoria";
$resultado = $conn->query($sql);

// Obtener todas las categorías para el menú
$categorias = [];
if ($resultado && $resultado->num_rows > 0) {
    $resultado->data_seek(0);
    while($row = $resultado->fetch_assoc()){
        if (!in_array($row['categoria'], $categorias)){
            $categorias[] = $row['categoria'];
        }
    }
    $resultado->data_seek(0);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>V&L Beauté</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Josefin Sans', sans-serif; margin: 0; background: #f8e9ec; display: flex; flex-direction: column; min-height: 100vh; }
        header { background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 10px 40px; }
        .navbar-left, .navbar-right { display: flex; align-items: center; gap: 20px; }
        .logo { height: 40px; }
        .navbar a { text-decoration: none; color: #333; font-weight: 600; font-family: 'Josefin Sans', sans-serif; }
        .navbar a:hover { color: #e91e63; }
        .menu-productos { position: relative; display: inline-block; }
        .submenu { display: none; position: absolute; top: 100%; left: 0; background: #fff; min-width: 160px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); padding: 8px 0; z-index: 1000; }
        .submenu li { list-style: none; padding: 8px 16px; }
        .submenu li a { text-decoration: none; color: #333; display: block; font-family: 'Josefin Sans', sans-serif; }
        .submenu li a:hover { background: #f3f3f3; }
        .submenu.abierto { display: block; }
        .search-box { display: flex; align-items: center; background: #f3f3f3; padding: 5px 10px; border-radius: 20px; }
        .search-box input { border: none; outline: none; background: none; font-family: 'Josefin Sans', sans-serif; }
        .icon-btn { background: none; border: none; font-size: 1.3rem; cursor: pointer; color: #333; }
        .cart-count { background: #e91e63; color: white; font-size: 0.8rem; padding: 2px 6px; border-radius: 50%; position: relative; top: -10px; left: -8px; }
        .hero { background: url('hero.jpg') center/cover no-repeat; height: 100vh; min-height: 500px; display: flex; justify-content: flex-start; align-items: center; padding-left: 80px; }
        .hero-text { background: rgba(255, 255, 255, 0); color: black; padding: 40px 60px; border-radius: 18px; text-align: left; max-width: 500px; }
        .hero-text h1 { font-family: 'Josefin Sans', sans-serif; font-size: 3rem; margin-bottom: 18px; }
        .hero-text p { font-size: 1.2rem; font-family: 'Josefin Sans', sans-serif; }
        .btn-shop { margin-top: 25px; background:#e91e63; color:white; border:none; padding:12px 24px; border-radius:8px; cursor:pointer; font-size:1rem; font-family:'Josefin Sans', sans-serif; }
        .btn-shop:hover { background:#c2185b; }
        .catalogo { padding: 30px; text-align: center; }
        .catalogo h2 { font-family: 'Josefin Sans', sans-serif; font-size: 2rem; }
        .productos { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
        .producto { background: white; border-radius: 10px; padding: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .producto img { max-width: 100%; height: 200px; object-fit: contain; display: block; margin: 0 auto 10px auto; border-radius: 8px; background: #f8f6fa; }
        .producto h3 { font-family: 'Josefin Sans', sans-serif; font-size: 1.2rem; }
        .producto .precio { color: #e91e63; font-weight: bold; font-family: 'Josefin Sans', sans-serif; }
        .stock { font-size: 0.9rem; color: #555; margin-top: 4px; font-family:'Josefin Sans',sans-serif; }
        .producto button { background: #e91e63; border: none; padding: 8px 12px; color: white; cursor: pointer; border-radius: 5px; font-family: 'Josefin Sans', sans-serif; }
        .producto button:hover { background:#c2185b; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); justify-content: center; align-items: center; }
        .modal-content { background: white; padding: 20px; width: 90%; max-width: 500px; border-radius: 10px; display: flex; flex-direction: column; align-items: center; }
        .carrito-items { max-height: 250px; overflow-y: auto; width: 100%; }
        .carrito-item { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #ddd; }
        .carrito-item span { flex: 1; }
        .qty-btn { padding: 2px 6px; border: 1px solid #ccc; margin: 0 3px; cursor: pointer; font-family: 'Josefin Sans', sans-serif; }
        .carrito-total { text-align: center; font-size: 1.2rem; font-weight: bold; margin-top: 10px; width: 100%; font-family: 'Josefin Sans', sans-serif; }
        .close-btn { background: #e91e63; color: white; border: none; padding: 6px 10px; cursor: pointer; font-family: 'Josefin Sans', sans-serif; }
        .btn-carrito { background: #e91e63; color: #fff; border: none; padding: 14px 0; border-radius: 8px; cursor: pointer; font-size: 1.15rem; font-weight: 600; margin: 32px auto 0 auto; width: 70%; display: block; font-family: 'Josefin Sans', sans-serif; }
        .btn-carrito:hover { background: #c2185b; }
        footer { margin-top: auto; background-color: #e91e63; color: #fff; padding: 20px 0; text-align: center; font-size: 0.9em; }
        footer p { margin: 5px 0; }
        footer a { color: #fff; text-decoration: none; font-weight: 600; }
        footer a:hover { text-decoration: underline; }
    </style>
</head>

<body>
<header>
    <div class="navbar">
        <div class="navbar-left">
            <a href="#">Inicio</a>
            <div class="menu-productos">
                <a href="#" id="productosBtn">Productos ▼</a>
                <ul class="submenu" id="submenuProductos">
                    <?php foreach($categorias as $cat): ?>
                        <li><a href="#" class="categoria-link" data-categoria="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="#" class="categoria-link" data-categoria="Todos">Todos</a></li>
                </ul>
            </div>
            <a href="somos.php">Quiénes Somos</a>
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

<section class="hero">
    <div class="hero-text">
        <h1>Descubrí tu Belleza</h1>
        <p>Elegancia y estilo en cada producto de belleza.</p>
        <p>Nuestra misión es brindarte calidad y confianza para resaltar lo mejor de vos.</p>
        <button class="btn-shop" onclick="window.location.href='#catalogo'">Shop Now</button>
    </div>
</section>

<section id="catalogo" class="catalogo">
    <h2>Catálogo de Productos</h2>
    <div class="productos" id="productosGrid">
        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php $resultado->data_seek(0); ?>
            <?php while($row = $resultado->fetch_assoc()): ?>
                <div class="producto" data-categoria="<?php echo htmlspecialchars($row['categoria']); ?>">
                    <a href="producto.php?id=<?php echo $row['id_producto']; ?>">
                        <img src="<?php echo htmlspecialchars($row['imagen']); ?>" alt="<?php echo htmlspecialchars($row['nombre']); ?>">
                    </a>
                    <h3><?php echo htmlspecialchars($row['nombre']); ?></h3>
                    <p class="precio">$<?php echo number_format($row['precio'],2); ?></p>
                    <p class="stock">Stock disponible: <?php echo $row['stock']; ?></p>
                    <button type="button" onclick="agregarAlCarrito(<?php echo $row['id_producto']; ?>, '<?php echo addslashes($row['nombre']); ?>', <?php echo $row['precio']; ?>, <?php echo $row['stock']; ?>)">Agregar al carrito</button>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No hay productos disponibles.</p>
        <?php endif; ?>
    </div>
</section>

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

<div class="modal" id="usuarioModal">
    <div class="modal-content">
        <div style="width:100%; display:flex; justify-content:flex-end;">
            <button type="button" class="close-btn" onclick="cerrarUsuario()">Cerrar</button>
        </div>
        <h2>Mi Cuenta</h2>
        <?php if(isset($_SESSION['usuario'])): ?>
            <p>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?></p>
            <button class="btn-carrito" onclick="window.location.href='perfil.php'">Ver Perfil</button>
            <button class="btn-carrito" onclick="window.location.href='logout.php'">Cerrar Sesión</button>
            <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                <button class="btn-carrito" onclick="window.location.href='admin.php'">Ir al panel de administración</button>
            <?php endif; ?>
        <?php else: ?>
            <button class="btn-carrito" onclick="window.location.href='login.php'">Iniciar sesión</button>
            <button class="btn-carrito" onclick="window.location.href='registro.php'">Registrarse</button>
        <?php endif; ?>
    </div>
</div>

<form id="formCheckout" action="checkout.php" method="post" style="display:none;">
    <input type="hidden" name="carrito" id="inputCarrito">
</form>

<script>
let carrito = [];
if (sessionStorage.getItem('carrito')) {
    carrito = JSON.parse(sessionStorage.getItem('carrito'));
    actualizarCarrito();
}

function agregarAlCarrito(id, nombre, precio, stock) {
    const item = carrito.find(p => p.id === id);
    if (item) {
        if (item.cantidad >= stock) { alert("Stock máximo alcanzado."); return; }
        item.cantidad++;
    } else { carrito.push({id, nombre, precio, cantidad:1, stock}); }
    sessionStorage.setItem('carrito', JSON.stringify(carrito));
    actualizarCarrito();
}

function actualizarCarrito() {
    document.getElementById('cartCount').textContent = carrito.reduce((acc,p)=>acc+p.cantidad,0);
    const cont = document.getElementById('carritoItems'); cont.innerHTML=''; let total=0;
    carrito.forEach(p=>{
        total+=p.precio*p.cantidad;
        cont.innerHTML+=`
        <div class="carrito-item">
            <span>${p.nombre}</span>
            <div>
                <button type="button" class="qty-btn" onclick="cambiarCantidad(${p.id},-1)">-</button>
                ${p.cantidad}
                <button type="button" class="qty-btn" onclick="cambiarCantidad(${p.id},1)">+</button>
            </div>
            <span>$${(p.precio*p.cantidad).toFixed(2)}</span>
            <button type="button" onclick="eliminarDelCarrito(${p.id})" class="qty-btn">x</button>
        </div>`;
    });
    document.getElementById('totalCarrito').textContent = total.toFixed(2);
}

function cambiarCantidad(id, delta) {
    const item = carrito.find(p=>p.id===id);
    if(item){
        if(delta>0 && item.cantidad>=item.stock){ alert("No hay más stock."); return; }
        item.cantidad+=delta;
        if(item.cantidad<=0) eliminarDelCarrito(id);
    }
    sessionStorage.setItem('carrito', JSON.stringify(carrito));
    actualizarCarrito();
}

function eliminarDelCarrito(id){
    carrito=carrito.filter(p=>p.id!==id);
    sessionStorage.setItem('carrito', JSON.stringify(carrito));
    actualizarCarrito();
}

document.getElementById('carritoBtn').addEventListener('click',()=>{document.getElementById('carritoModal').style.display='flex';});
function cerrarCarrito(){document.getElementById('carritoModal').style.display='none';}

document.getElementById('usuarioBtn').addEventListener('click',()=>{document.getElementById('usuarioModal').style.display='flex';});
function cerrarUsuario(){document.getElementById('usuarioModal').style.display='none';}

function irACheckout(){
    if(carrito.length===0){alert("Tu carrito está vacío."); return;}
    document.getElementById('inputCarrito').value = JSON.stringify(carrito);
    document.getElementById('formCheckout').submit();
}

function buscarProducto(){
    const query=document.getElementById('buscarInput').value.toLowerCase();
    document.querySelectorAll('.producto').forEach(p=>{
        const nombre=p.querySelector('h3').textContent.toLowerCase();
        p.style.display=nombre.includes(query)?"block":"none";
    });
}

// --- FILTRO POR CATEGORÍA ---
document.querySelectorAll('.categoria-link').forEach(link=>{
    link.addEventListener('click', e=>{
        e.preventDefault();
        const cat = e.target.dataset.categoria;
        document.querySelectorAll('.producto').forEach(p=>{
            p.style.display=(cat==="Todos" || p.dataset.categoria===cat)?"block":"none";
        });
    });
});

// --- MENÚ PRODUCTOS POR CLIC ---
const productosBtn = document.getElementById('productosBtn');
const submenuProductos = document.getElementById('submenuProductos');
productosBtn.addEventListener('click', e=>{e.preventDefault(); submenuProductos.classList.toggle('abierto');});
document.addEventListener('click', e=>{
    if(!productosBtn.contains(e.target) && !submenuProductos.contains(e.target)){
        submenuProductos.classList.remove('abierto');
    }
});

window.addEventListener('keydown', e=>{
    if(e.key==="Escape"){cerrarCarrito(); cerrarUsuario();}
});
</script>

<footer>
    <p>Para soporte, contáctanos: <a href="mailto:vylbeaute@gmail.com">vylbeaute@gmail.com</a></p>
    <p>&copy; <?php echo date("Y"); ?> V&L Beauté. Todos los derechos reservados.</p>
</footer>
</body>
</html>