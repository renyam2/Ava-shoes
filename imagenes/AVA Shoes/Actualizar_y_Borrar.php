<!DOCTYPE html>
<html lang="en">

<head>
    <title>Zay Shop - About Page</title>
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
    <!--TemplateMo 559 Zay Shop https://templatemo.com/tm-559-zay-shop-->
</head>

<body>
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
                            <a class="nav-link" href="Sucursales.php">Sucursales</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <head>
        <meta charset="UTF-8">
        <title>Actualizar Producto</title>
    </head>

    <body>

        <?php
        include('cone.php');
        

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST["accion"]) && $_POST["accion"] == "actualizar") {
                $id_producto = intval($_POST["id_producto"]);
                $Nombre_nueva = !empty($_POST["Nombre_nueva"]) ? $_POST["Nombre_nueva"] : null;
                $descripcion_nueva = !empty($_POST["descripcion_nueva"]) ? $_POST["descripcion_nueva"] : null;
                $precio_nuevo = !empty($_POST["precio_nuevo"]) ? floatval($_POST["precio_nuevo"]) : null;
                $categoria_nueva = !empty($_POST["categoria_nueva"]) ? $_POST["categoria_nueva"] : null;
                $status_nuevo = !empty($_POST["status_nuevo"]) ? $_POST["status_nuevo"] : null; // Nuevo campo
                $ruta_foto = "";
        
                if (!empty($_FILES["foto_nueva"]["name"])) {
                    $foto = $_FILES["foto_nueva"];
                    $ruta_foto = "imagenes/" . basename($foto["name"]);
        
                    if (!move_uploaded_file($foto["tmp_name"], $ruta_foto)) {
                        echo "<p><b>Error al subir la imagen.</b></p>";
                        exit;
                    }
                }
        
                $query = "UPDATE producto SET ";
                $updates = array();
                $params = array();
        
                if ($Nombre_nueva !== null) {
                    $updates[] = "Nombre = ?";
                    $params[] = $Nombre_nueva;
                }
        
                if ($descripcion_nueva !== null) {
                    $updates[] = "descripcion = ?";
                    $params[] = $descripcion_nueva;
                }
        
                if ($precio_nuevo !== null) {
                    $updates[] = "precio = ?";
                    $params[] = $precio_nuevo;
                }
        
                if (!empty($ruta_foto)) {
                    $updates[] = "foto = ?";
                    $params[] = $ruta_foto;
                }
        
                if ($categoria_nueva !== null) {
                    $updates[] = "categoria = ?";
                    $params[] = $categoria_nueva;
                }
        
                if ($status_nuevo !== null) {
                    $updates[] = "status = ?"; // Actualización del campo status
                    $params[] = $status_nuevo;
                }
        
                $query .= implode(", ", $updates);
                $query .= " WHERE id_producto = ?";
                $params[] = $id_producto;
        
                $stmt = $conn->prepare($query);
                $types = str_repeat('s', count($params));
                $stmt->bind_param($types, ...$params);
        
                if ($stmt->execute()) {
                    echo "<p><b>Producto actualizado correctamente.</b></p>";
                } else {
                    echo "<p><b>Error al actualizar el producto: " . $stmt->error . "</b></p>";
                }
            } elseif (isset($_POST["accion"]) && $_POST["accion"] == "borrar") {
                $id_producto = intval($_POST["id_producto"]);
        
                // Primero elimina los registros en inventario que referencian el producto
                $query_delete_inventario = "DELETE FROM inventario WHERE id_producto = ?";
                $stmt_inventario = $conn->prepare($query_delete_inventario);
                $stmt_inventario->bind_param("i", $id_producto);
                $stmt_inventario->execute();
        
                // Luego elimina el producto
                $query_delete_producto = "DELETE FROM producto WHERE id_producto = ?";
                $stmt_producto = $conn->prepare($query_delete_producto);
                $stmt_producto->bind_param("i", $id_producto);
        
                if ($stmt_producto->execute()) {
                    echo "<p><b>Producto eliminado correctamente.</b></p>";
                } else {
                    echo "<p><b>Error al borrar el producto: " . $stmt_producto->error . "</b></p>";
                }
            }
        }
        
        // Movido fuera del bloque if
        if (isset($_GET["id_producto"])) {
            $id_producto = intval($_GET["id_producto"]);
            $query = "SELECT id_producto, Nombre, descripcion, precio, foto, categoria, status FROM producto WHERE id_producto = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $id_producto);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $producto = $resultado->fetch_assoc();
        
            if ($producto) {  
        ?>
            <div class="container my-5">
                <div class="card">
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <h2>Actualizar Producto</h2>
                            <br>
                            <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($producto["id_producto"]); ?>">
                            <div class="mb-3">
                                <label for="id_producto" class="form-label">ID del Producto (No se puede modificar)</label>
                                <input type="text" class="form-control" id="id_producto" name="id_producto" value="<?php echo htmlspecialchars($producto["id_producto"]); ?>" readonly>
                            </div>
                            
                            <div class="mb-3">
                                <label for="Nombre" class="form-label">Nombre (No se puede modificar)</label>
                                <input type="text" class="form-control" id="Nombre" name="Nombre" value="<?php echo htmlspecialchars($producto["Nombre"]); ?>" readonly>
                            </div>
        
                            <div class="mb-3">
                                <label for="Nombre" class="form-label">Nombre (dejar en blanco para no modificar)</label>
                                <textarea class="form-control" id="Nombre_nueva" rows="3" name="Nombre_nueva"></textarea>
                            </div>
        
                            <div class="mb-3">
                                <label for="descripcion" class="form-label">Descripción Actual del Producto</label>
                                <textarea class="form-control" id="descripcion" rows="3" readonly><?php echo htmlspecialchars($producto["descripcion"]); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="descripcion_nueva" class="form-label">Nueva Descripción del Producto (dejar en blanco para no modificar)</label>
                                <textarea class="form-control" id="descripcion_nueva" rows="3" name="descripcion_nueva"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="precio" class="form-label">Precio Actual</label>
                                <input type="number" class="form-control" id="precio" name="precio" value="<?php echo htmlspecialchars($producto["precio"]); ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="precio_nuevo" class="form-label">Nuevo Precio (dejar en blanco para no modificar)</label>
                                <input type="number" class="form-control" id="precio_nuevo" name="precio_nuevo">
                            </div>
                            <div class="mb-3">
                                <label for="foto_actual" class="form-label">Imagen Actual del Producto</label><br>
                                <img src="<?php echo htmlspecialchars($producto["foto"]); ?>" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                                <input type="hidden" name="foto_actual" value="<?php echo htmlspecialchars($producto["foto"]); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="foto_nueva" class="form-label">Seleccionar Nueva Imagen del Producto</label>
                                <input class="form-control" type="file" id="foto_nueva" name="foto_nueva">
                            </div>
                            <div class="mb-3">
                                <label for="categoria" class="form-label">Categoría Actual</label>
                                <input type="text" class="form-control" id="categoria" name="categoria" value="<?php echo htmlspecialchars($producto["categoria"]); ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="categoria_nueva" class="form-label">Nueva Categoría (dejar en blanco para no modificar)</label>
                                <input type="text" class="form-control" id="categoria_nueva" name="categoria_nueva">
                            </div>
                            <div class="mb-3">
                                <label for="status_nuevo" class="form-label">Estado Actual: <?php echo htmlspecialchars($producto["status"]); ?></label>
                                <select class="form-control" id="status_nuevo" name="status_nuevo">
                                    <option value="activo" <?php if ($producto["status"] == "Activo") echo "selected"; ?>>Activo</option>
                                    <option value="inactivo" <?php if ($producto["status"] == "Inactivo") echo "selected"; ?>>Inactivo</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary" name="accion" value="actualizar"><b>Actualizar</b></button>
                            <button type="submit" class="btn btn-danger" name="accion" value="borrar"><b>Borrar</b></button>
                            <a href="productos.php" class='btn btn-primary'>Volver</a>
                        </form>
                    </div>
                </div>
            </div>
        <?php
            } else {
                echo "<p><b>Error: Producto no encontrado.</b></p>";
            }
        } else {
            echo "<p><b>ID de producto no especificado.</b></p>";
        }
        
        $conn->close();
        ?>
    </body>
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
</html>