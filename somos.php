<?php
session_start();
require_once 'conexion.php';

// Obtener categorías para el menú desplegable
$sql = "SELECT nombre FROM categoria";
$resultado = $conn->query($sql);
$categorias = [];
if ($resultado && $resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $categorias[] = $row['nombre'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quiénes Somos | V&L Beauté</title>
<link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body {
    font-family: 'Josefin Sans', sans-serif;
    background-color: #fdeef5;
    margin: 0;
    color: #3d3d3d;
}

/* NAVBAR */
header {
    background: #fff;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 40px;
}
.navbar-left, .navbar-right {
    display: flex;
    align-items: center;
    gap: 20px;
}
.logo { height: 40px; }
.navbar a {
    text-decoration: none;
    color: #333;
    font-weight: 600;
    transition: 0.3s;
}
.navbar a:hover, .navbar a.active { color: #e91e63; }

.menu-productos { position: relative; display: inline-block; }
.submenu {
    display: none;
    position: absolute;
    top: 100%; left: 0;
    background: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    padding: 8px 0;
    z-index: 1000;
}
.submenu li { list-style: none; }
.submenu li a {
    display: block;
    padding: 8px 16px;
    color: #333;
    text-decoration: none;
}
.submenu li a:hover { background: #ffe3ec; }
.submenu.abierto { display: block; }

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
    font-family: 'Josefin Sans', sans-serif;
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

/* HERO */
.hero {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 60px;
    flex-wrap: wrap;
    padding: 100px 60px;
    background-color: #fdeef5;
}
.hero-text {
    flex: 1 1 450px;
    max-width: 500px;
}
.hero h1 {
    color: #e91e63;
    font-size: 2.8em;
    margin-bottom: 15px;
}
.hero p {
    font-size: 1.1em;
    line-height: 1.7em;
}
.hero img {
    flex: 1 1 350px;
    width: 420px;
    border-radius: 15px;
}
.btn-etica {
    display: inline-block;
    background: #e91e63;
    color: white;
    padding: 12px 28px;
    border-radius: 25px;
    text-decoration: none;
    margin-top: 15px;
    transition: 0.3s;
}
.btn-etica:hover {
    background: #ff4081;
    transform: scale(1.05);
}

/* VALORES */
.valores {
    background: #fff;
    border-radius: 20px;
    margin: 40px auto;
    width: 90%;
    max-width: 1000px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 50px;
    text-align: center;
}
.valores h2 {
    color: #e91e63;
    font-size: 2em;
    margin-bottom: 40px;
}
.valores-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    justify-items: center;
}
.valor {
    background-color: #fdeef5;
    padding: 25px;
    border-radius: 15px;
    width: 90%;
    max-width: 250px;
    transition: all 0.3s;
}
.valor:hover { transform: translateY(-5px); background-color: #ffd7e6; }
.valor i {
    font-size: 2.2em;
    color: #e91e63;
}
.valor h3 { color: #e91e63; margin-top: 10px; }

/* OFRECEMOS Y NO OFRECEMOS */
.ofrecemos, .no-ofrecemos {
    background: #fff;
    border-radius: 20px;
    margin: 40px auto;
    width: 90%;
    max-width: 1000px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 50px;
    gap: 40px;
    text-align: left;
}
.ofrecemos h2, .no-ofrecemos h2 {
    color: #e91e63;
    font-size: 1.8em;
    margin-bottom: 15px;
}
.ofrecemos ul, .no-ofrecemos ul {
    list-style: none;
    line-height: 1.9em;
    font-size: 1.05em;
    margin: 0;
    padding: 0;
    flex: 1;
}
.ofrecemos img, .no-ofrecemos img {
    width: 350px;
    height: 350px;
    object-fit: cover;
    border-radius: 15px;
    transition: transform 0.3s ease;
}
.ofrecemos img:hover, .no-ofrecemos img:hover {
    transform: scale(1.05);
}
.no-ofrecemos {
    flex-direction: row-reverse;
}

/* FOOTER */
footer {
    background:#e91e63;
    color:white;
    padding:15px;
    text-align:center;
    font-size:0.9em;
    margin-top:50px;
}
</style>
</head>
<body>

<header>
    <div class="navbar">
        <div class="navbar-left">
            <a href="index.php">Inicio</a>
            <div class="menu-productos">
                <a href="#" id="productosBtn">Productos ▼</a>
                <ul class="submenu" id="submenuProductos">
                    <?php foreach ($categorias as $cat): ?>
                        <li><a href="index.php?categoria=<?php echo urlencode($cat); ?>"><?php echo htmlspecialchars($cat); ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="index.php?categoria=Todos">Todos</a></li>
                </ul>
            </div>
            <a href="somos.php" class="active">Quiénes Somos</a>
        </div>
        <img src="logo12.png" alt="Logo" class="logo">
        <div class="navbar-right">
            <div class="search-box">
                <input type="text" id="buscarInput" placeholder="Buscar...">
                <i class="fa fa-search"></i>
            </div>
            <i class="fa fa-user icon-btn"></i>
            <div style="position: relative;">
                <i class="fa fa-shopping-cart icon-btn"></i>
                <span class="cart-count">0</span>
            </div>
        </div>
    </div>
</header>

<section class="hero">
    <div class="hero-text">
        <h1>¿Quiénes Somos?</h1>
        <p>En <strong>V&L Beauté</strong> creemos que la belleza nace del bienestar y la confianza.  
        Somos un emprendimiento dedicado a la comercialización responsable de cosméticos y productos de cuidado personal.  
        Nuestra misión es acompañar a cada persona en su búsqueda de bienestar, ofreciendo productos seguros, certificados y asesoramiento ético.</p>

        <a href="codigoetica.pdf" target="_blank" class="btn-etica">Ver Código de Ética (PDF)</a>
    </div>
    <img src="jajas.png" alt="Equipo V&L Beauté">
</section>

<section class="valores">
    <h2>Nuestros Valores</h2>
    <div class="valores-grid">
        <div class="valor"><i class="fa fa-certificate"></i><h3>Calidad</h3><p>Seleccionamos productos certificados y seguros.</p></div>
        <div class="valor"><i class="fa fa-handshake"></i><h3>Honestidad</h3><p>Información clara y transparente sobre ingredientes y precios.</p></div>
        <div class="valor"><i class="fa fa-heart"></i><h3>Respeto</h3><p>Atención inclusiva y trato digno a todos los clientes.</p></div>
        <div class="valor"><i class="fa fa-shield-heart"></i><h3>Seguridad</h3><p>Prioridad en la salud y bienestar de cada persona.</p></div>
        <div class="valor"><i class="fa fa-leaf"></i><h3>Sustentabilidad</h3><p>Compromiso ambiental y reducción de residuos.</p></div>
        <div class="valor"><i class="fa fa-star"></i><h3>Compromiso</h3><p>Pasión, aprendizaje y mejora continua.</p></div>
    </div>
</section>

<section class="ofrecemos">
    <div>
        <h2>Lo que ofrecemos</h2>
        <ul>
            <li> Cosméticos originales y certificados</li>
            <li> Asesoramiento en colorimetría</li>
            <li> Atención amable y profesional</li>
            <li> Transparencia total en precios</li>
            <li> Compromiso con la sustentabilidad</li>
        </ul>
    </div>
    <img src="ofrecemos.png" alt="Productos cosméticos">
</section>

<section class="no-ofrecemos">
    <div>
        <h2>Lo que no ofrecemos</h2>
        <ul>
            <li> Productos alterados o sin certificación</li>
            <li> Cosméticos vencidos o abiertos</li>
            <li> Promesas falsas de resultados</li>
            <li> Pruebas médicas sobre la piel</li>
            <li> Marcas que testean en animales</li>
        </ul>
    </div>
    <img src="noofre.png" alt="Malos productos">
</section>

<footer>
    © 2025 <strong>V&L Beauté</strong> — Todos los derechos reservados.
</footer>

<script>
const productosBtn = document.getElementById('productosBtn');
const submenu = document.getElementById('submenuProductos');
productosBtn.addEventListener('click', e => {
    e.preventDefault();
    submenu.classList.toggle('abierto');
});
document.addEventListener('click', e => {
    if (!productosBtn.contains(e.target) && !submenu.contains(e.target)) {
        submenu.classList.remove('abierto');
    }
});
</script>
</body>
</html>
