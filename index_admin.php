<?php
require_once 'verificar_s.php';
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

// Obtener el id del usuario desde la sesión
$usuario_id = $_SESSION['id_usuario'];

// Consultar el tipo de usuario desde la base de datos
require 'cone.php';
$sql = "SELECT usuario_tipo FROM usuario WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $usuario_tipo = $row['usuario_tipo'];

    // Verificar si el usuario es administrador
    if ($usuario_tipo !== 'administrador') {
        header("Location: Index.html");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}

$total_ventas_mes = 0;
$nuevos_pedidos_mes = 0;
$usuarios_registrados = 0;
$productos_en_stock = 0;
$productos_con_poco_stock = [];
$pedidos_recientes = [];
$productos_mas_vendidos = [];
$sucursales_con_mayor_venta = [];

// Calcular total de ventas del mes
$sql = "SELECT SUM(monto) as total FROM venta WHERE MONTH(fecha) = MONTH(CURRENT_DATE()) AND YEAR(fecha) = YEAR(CURRENT_DATE())";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $total_ventas_mes = $row['total'];
}

// Calcular nuevos pedidos del mes
$sql = "SELECT COUNT(*) as total FROM venta WHERE MONTH(fecha) = MONTH(CURRENT_DATE()) AND YEAR(fecha) = YEAR(CURRENT_DATE())";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $nuevos_pedidos_mes = $row['total'];
}

// Calcular total de usuarios registrados
$sql = "SELECT COUNT(*) as total FROM usuario";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $usuarios_registrados = $row['total'];
}

// Calcular productos en stock
$sql = "SELECT SUM(stock) as total FROM inventario";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $productos_en_stock = $row['total'];
}

// Obtener productos con poco stock (por ejemplo, menos de 5 unidades)
$sql = "SELECT p.nombre, i.stock FROM inventario i 
        JOIN producto p ON i.id_producto = p.id_producto
        WHERE i.stock <= 5";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $productos_con_poco_stock[] = $row;
}

// Obtener pedidos recientes
$sql = "SELECT id_venta, monto FROM venta ORDER BY fecha DESC LIMIT 5";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $pedidos_recientes[] = $row;
}

// Obtener productos más vendidos
$sql = "SELECT p.nombre, SUM(dv.cantidad) as total_vendido FROM detalles_de_venta dv 
        JOIN producto p ON dv.id_producto = p.id_producto
        GROUP BY dv.id_producto ORDER BY total_vendido DESC LIMIT 5";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $productos_mas_vendidos[] = $row;
}

// Obtener sucursales con mayor venta
$sql = "SELECT s.descripcion, SUM(v.monto) as total_vendido FROM venta v 
        JOIN sucursal s ON v.id_sucursal = s.id_sucursal
        GROUP BY v.id_sucursal ORDER BY total_vendido DESC LIMIT 5";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $sucursales_con_mayor_venta[] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Ava Shoes - Admin</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">

    <!-- Load fonts style after rendering the layout styles -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
</head>

<body>
    <!-- Start Top Nav -->
    <nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
        <div class="container text-light">
            <div class="w-100 d-flex justify-content-between">
                <div>
                    <i class="fa fa-envelope mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="mailto:info@company.com">info@company.com</a>
                    <i class="fa fa-phone mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="tel:010-020-0340">010-020-0340</a>
                </div>
                <div>
                    <a class="text-light" href="https://fb.com/templatemo" target="_blank" rel="sponsored"><i class="fab fa-facebook-f fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="https://twitter.com/" target="_blank"><i class="fab fa-twitter fa-sm fa-fw me-2"></i></a>
                    <a class="text-light" href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin fa-sm fa-fw"></i></a>
                </div>
            </div>
        </div>
    </nav>
    <!-- Close Top Nav -->

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-light shadow">
        <div class="container d-flex justify-content-between align-items-center">

            <a class="navbar-brand text-success logo h1 align-self-center" href="admin_dashboard.html">Ava Shoes</a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#templatemo_main_nav" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="align-self-center collapse navbar-collapse flex-fill  d-lg-flex justify-content-lg-between" id="templatemo_main_nav">
                <div class="flex-fill">
                    <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index_admin.html">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="productos.php">Productos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Clientes.php">Clientes</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="reportes.php">Reportes</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Sucursales.php">Sucursales</a>
                        </li>
                    </ul>
                </div>
                <div class="navbar align-self-center d-flex">
                    <a class="nav-icon position-relative text-decoration-none">
                        <i class="fa fa-fw fa-user text-dark mr-3"></i>
                        <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark">Admin</span>
                    </a>
                    <a href="logout.php">Cerrar sesión</a>
                </div>
            </div>
        </div>
    </nav>
    <!-- Close Header -->

    <!-- Dashboard Content -->
    <div class="container my-5">
        <div class="row">
            <div class="col-md-3">
                <div class="card bg-light mb-3">
                    <div class="card-header">Total Ventas</div>
                    <div class="card-body">
                        <h5 class="card-title">$<?php echo number_format($total_ventas_mes, 2); ?></h5>
                        <p class="card-text">Ingresos generados este mes.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light mb-3">
                    <div class="card-header">Nuevos Pedidos</div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $nuevos_pedidos_mes; ?></h5>
                        <p class="card-text">Pedidos realizados este mes.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light mb-3">
                    <div class="card-header">Usuarios Registrados</div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $usuarios_registrados; ?></h5>
                        <p class="card-text">Total de usuarios registrados.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light mb-3">
                    <div class="card-header">Productos en Stock</div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $productos_en_stock; ?></h5>
                        <p class="card-text">Cantidad de productos disponibles.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="card bg-light mb-3">
                    <div class="card-header">Productos con Poco Stock</div>
                    <div class="card-body">
                        <ul class="list-group">
                            <?php foreach ($productos_con_poco_stock as $producto): ?>
                                <li class="list-group-item"><?php echo $producto['nombre']; ?> - <?php echo $producto['stock']; ?> en stock</li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-light mb-3">
                    <div class="card-header">Pedidos Recientes</div>
                    <div class="card-body">
                        <ul class="list-group">
                            <?php foreach ($pedidos_recientes as $pedido): ?>
                                <li class="list-group-item">Pedido #<?php echo $pedido['id_venta']; ?> - $<?php echo number_format($pedido['monto'], 2); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Dashboard Content -->

    <!-- Start Footer -->
    <footer class="bg-dark" id="tempaltemo_footer">
        <div class="container">
            <div class="row">

                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-success border-bottom pb-3 border-light logo">Ava Shoes</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li>
                            <i class="fas fa-map-marker-alt fa-fw"></i>
                            Corregidora 32, Centro Histórico, 76000 Santiago de Querétaro, Qro.
                        </li>
                        <li>
                            <i class="fa fa-phone fa-fw"></i>
                            <a class="text-decoration-none" href="tel:010-020-0340">(442) 215-6789</a>
                        </li>
                        <li>
                            <i class="fa fa-envelope fa-fw"></i>
                            <a class="text-decoration-none" href="mailto:info@company.com">Ava_shoes@company.com</a>
                        </li>
                        <li>
                            <a class="text-decoration-none">100% Amigable con el medio ambiente</a>
                        </li>
                    </ul>
                </div>

                
                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-light border-bottom pb-3 border-light">Productos</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none" href="#">Hombre</a></li>
                        <li><a class="text-decoration-none" href="#">Mujer</a></li>
                        <li><a class="text-decoration-none" href="#">Adidas</a></li>
                        <li><a class="text-decoration-none" href="#">Puma</a></li>
                        <li><a class="text-decoration-none" href="#">Nike</a></li>
                        <li><a class="text-decoration-none" href="#">Converse</a></li>
                    </ul>
                </div>

                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-light border-bottom pb-3 border-light">Further Info</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none" href="index.html">Home</a></li>
                        <li><a class="text-decoration-none" href="about.html">Acerca de nosotros</a></li>
                        <li><a class="text-decoration-none" href="shop.html">Catalogo</a></li>
                        <li><a class="text-decoration-none" href="contact.html">Contactanos</a></li>
                    </ul>
                </div>

            </div>

            <div class="row text-light mb-4">
                <div class="col-12 mb-3">
                    <div class="w-100 my-3 border-top border-light"></div>
                </div>
                <div class="col-auto me-auto">
                    <ul class="list-inline text-left footer-icons">
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="http://facebook.com/"><i class="fab fa-facebook-f fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://www.instagram.com/"><i class="fab fa-instagram fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://twitter.com/"><i class="fab fa-twitter fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://www.linkedin.com/"><i class="fab fa-linkedin fa-lg fa-fw"></i></a>
                        </li>
                    </ul>
                </div>
                <div class="col-auto">
                    <label class="sr-only" for="subscribeEmail">Correo</label>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control bg-dark border-light" id="subscribeEmail" placeholder="Email address">
                        <div class="input-group-text btn-success text-light">Subscribe</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-100 bg-black py-3">
            <div class="container">
                <div class="row pt-2">
                    <div class="col-12">
                        <p class="text-left text-light">Copyright &copy; 2021 Ava Shoes</p>
                    </div>
                </div>
            </div>
        </div>

    </footer>
    <!-- End Footer -->

    <!-- Start Script -->
    <script src="assets/js/jquery-1.11.0.min.js"></script>
    <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/templatemo.js"></script>
    <script src="assets/js/custom.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>

</html>
