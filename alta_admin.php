<?php
require_once 'verificar_s.php';
// Inicia el buffer de salida para evitar problemas de encabezados
ob_start();

// Inicia la sesión
session_start();

// Incluye el archivo de conexión
require 'cone.php';

// Variable para controlar la visibilidad del formulario y mensajes
$form_visible = true;
$success_message = '';
$asignar_producto_link = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btningresar'])) {
    // Obtiene los datos del formulario
    $Nombre = $_POST['productNombre'];
    $descripcion = $_POST['productDescription'];
    $precio = $_POST['productPrice'];
    $categoria = $_POST['categoria'];
    $status = 'activo'; // Define el status como activo
    
    // Maneja la subida de archivo
    $imagen = $_FILES['imagen'];
    $imagen_tmp = $imagen['tmp_name'];
    $imagen_nombre = $imagen['name'];
    $imagen_tipo = $imagen['type'];
    
    // Verifica si el archivo es una imagen
    if ($imagen_tipo == 'image/jpeg' || $imagen_tipo == 'image/png') {
        // Sube la imagen a la carpeta deseada
        $ruta_imagen = 'imagenes/' . $imagen_nombre;
        move_uploaded_file($imagen_tmp, $ruta_imagen);
        
        // Llama al procedimiento almacenado para insertar el producto
        $sql = "CALL altas(?, ?, ?, ?, ?, ?, @id_producto)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $Nombre, $descripcion, $precio, $ruta_imagen, $categoria, $status);
        $stmt->execute();
        
        // Obtén el ID del producto insertado
        $result = $conn->query("SELECT @id_producto AS id_producto");
        $row = $result->fetch_assoc();
        $id_producto = $row['id_producto'];
        
        if ($id_producto > 0) {
            // Guarda el ID del producto en la sesión
            $_SESSION['id_producto'] = $id_producto;
            
            // Establece un mensaje de éxito
            $success_message = "Producto insertado correctamente con ID: $id_producto";
            
            // Genera el enlace de asignar producto a sucursales
            $asignar_producto_link = '<p><a href="alta_stock.php" class="btn btn-primary">Asignar producto a sucursales</a></p>';
            
            // Oculta el formulario después de la inserción
            $form_visible = false;
        } else {
            $_SESSION['error_message'] = "Error al insertar el producto: " . $conn->error;
        }
    } else {
        $_SESSION['error_message'] = "Error: solo se permiten archivos de imagen (jpg, png)";
    }
}

// Cierra la conexión
$conn->close();

// Envía el contenido del buffer de salida al navegador
ob_end_flush();
?>


<!DOCTYPE html>
<html lang="en">

<head>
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

    <style>
        html,
        body {
            height: 100%;
            margin: 0;
        }

        .wrapper {
            min-height: 100%;
            display: flex;
            flex-direction: column;
        }

        .content {
            flex: 1;
        }

        footer {
            position: relative;
            bottom: 0;
            width: 100%;
        }

        table {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
        }

        .btn-update,
        .btn-delete {
            margin: 5px;
        }
    </style>
    <title>Administrador - Productos</title>
</head>

<body>
    <div class="wrapper">
        <!-- Start Top Nav -->
        <nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
            <div class="container text-light">
                <div class="w-100 d-flex justify-content-between">
                    <div>
                        <i class="fa fa-envelope mx-2"></i>
                        <a class="navbar-sm-brand text-light text-decoration-none" href="mailto:avashoes@uteq.edu.com">Ava_shoes@company.com</a>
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
                <a class="navbar-brand text-success logo h1 align-self-center" href="index.html">
                    Ava Shoes
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#templatemo_main_nav" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="align-self-center collapse navbar-collapse flex-fill d-lg-flex justify-content-lg-between" id="templatemo_main_nav">
                    <div class="flex-fill">
                        <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="index_admin.html">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="productos.php">Productos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="Clientes.html">Clientes</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="reportes.html">Reportes</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="Sucursales.html">Sucursales</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        <!-- Close Header -->


<!-- Start Products Table -->
<div class="content">
    <div class="container py-5">
        <div class="row py-5">
            <div class="col-md-12">
                <h1>Agregar Producto</h1>
                <br>
                <!-- Formulario para agregar productos -->
                <?php if ($form_visible) { ?>
                    <form id="productForm" enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                    <div class="mb-3">
                        <label for="productNombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="productNombre" name="productNombre" required>
                    </div>
                        <div class="mb-3">
                            <label for="productDescription" class="form-label">Descripción</label>
                            <input type="text" class="form-control" id="productDescription" name="productDescription" required>
                        </div>
                        <div class="mb-3">
                            <label for="productPrice" class="form-label">Precio</label>
                            <input type="number" class="form-control" id="productPrice" name="productPrice" step="0.01" min="0.00" required>
                        </div>
                        <div class="mb-3">
                            <label for="productfoto" class="form-label">Foto</label>
                            <input type="file" class="form-control" id="productfoto" name="imagen" required>
                        </div>
                        <div class="mb-3">
                            <label for="productocategoria" class="form-label">Categoría</label>
                            <input type="text" class="form-control" id="productcategoria" name="categoria" required>
                        </div>
                        <input type="submit" class="btn btn-primary" name="btningresar" value="Agregar producto">
                        <br>
                        <br>
                    </form>
                <?php } ?>
                <?php if ($success_message) { ?>
                    <div class="success-message">
                        <center><strong><?= $success_message ?></strong></center>
                        <?= $asignar_producto_link ?>
                    </div>
                <?php } ?>
                <?php if (isset($_SESSION['error_message'])) { ?>
                    <div class="error-message">
                        <center><strong><?= $_SESSION['error_message'] ?></strong></center>
                    </div>
                    <?php unset($_SESSION['error_message']); ?>
                <?php } ?>
            </div>
        </div>
    </div>
</div> <!-- End Products Table -->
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
                        <h2 class="h2 text-light border-bottom pb-3 border-light">Información</h2>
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
                            <p class="text-left text-light">
                                Copyright &copy; 2021 Ava Shoes
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </footer>
        <!-- End Footer -->
    </div>
</body>

</html>