<?php
// Incluye el archivo de conexión
require_once 'verificar_s.php';
require 'cone.php';
session_start();

// Procesamiento del formulario para actualizar el inventario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_stock']) && isset($_POST['var-value']) && isset($_POST['reportType'])) {
    // Obtiene las cantidades desde el formulario
    $cantidades = $_POST['var-value'];
    $sucursal = $_POST['reportType'];

    // Itera sobre cada producto y actualiza el stock
    foreach ($cantidades as $id_producto => $cantidad) {
        // Convierte el valor a entero
        $cantidad = (int)$cantidad;

        // Solo actualiza si la cantidad es mayor a 0
        if ($cantidad > 0) {
            // Consulta para actualizar el stock
            $sql_update = "UPDATE inventario SET stock = stock + ? WHERE id_producto = ? AND id_sucursal = (SELECT id_sucursal FROM sucursal WHERE descripcion = ?)";

            // Prepara la consulta
            if ($stmt = $conn->prepare($sql_update)) {
                // Enlaza parámetros (cantidad a agregar, id del producto, y descripción de la sucursal)
                $stmt->bind_param("iis", $cantidad, $id_producto, $sucursal);

                // Ejecuta la consulta
                if ($stmt->execute()) {
                    // Verifica si se afectó alguna fila
                    if ($stmt->affected_rows > 0) {
                        echo "Stock actualizado para el producto ID $id_producto<br>";
                    } else {
                        echo "No se encontró coincidencia para el producto ID $id_producto y la sucursal seleccionada<br>";
                    }
                } else {
                    echo "Error al ejecutar la consulta: " . $stmt->error . "<br>";
                }

                // Cierra el statement
                $stmt->close();
            } else {
                echo "Error al preparar la consulta: " . $conn->error . "<br>";
            }
        }
    }

    // Cierra la conexión
    $conn->close();

    // Redirige con un mensaje de éxito
    header("Location: Sucursales.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>AS Administrador Sucursales</title>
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

            <a class="navbar-brand text-success logo h1 align-self-center" href="admin_dashboard.html">Ava Shoes </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#templatemo_main_nav" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="align-self-center collapse navbar-collapse flex-fill  d-lg-flex justify-content-lg-between" id="templatemo_main_nav">
                <div class="flex-fill">
                    <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index_admin.php">Home</a>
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
            </div>
        </div>
    </nav>


    <div class="content">
        <div class="container py-5">
            <div class="row py-5">
                <div class="col-md-12">
                    <h1>Sucursales</h1>
                    <br>
                    <form method="post" action="Sucursales.php">
                        <div class="mb-3">
                            <label for="reportType" class="form-label">Selecciona una sucursal:</label>
                            <select class="form-control mt-1" id="reportType" name="reportType">
                                <option value="Sucursal Queretaro">Sucursal Queretaro</option>
                                <option value="Sucursal Ciudad de Mexico">Sucursal Ciudad de Mexico</option>
                                <option value="Sucursal Nuevo León">Sucursal Nuevo León</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Mostrar Inventario</button>
                    </form>
                    <br>
                    <form method="post" action="Sucursales.php">
                        <input type="hidden" name="reportType" value="<?php echo isset($_POST['reportType']) ? $_POST['reportType'] : ''; ?>">
                        <table id="productTable" class="table mt-4">
                            <thead>
                                <tr>
                                    <th>ID Producto</th>
                                    <th>Descripción</th>
                                    <th>Precio</th>
                                    <th>Foto</th>
                                    <th>Categoría</th>
                                    <th>Stock Actual</th>
                                    <th>Cantidad a Agregar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Verifica si se ha enviado el formulario para mostrar el inventario
                                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reportType'])) {
                                    // Consulta SQL para obtener el inventario por sucursal
                                    $sql = "SELECT p.id_producto, p.descripcion, p.precio, p.foto, p.categoria, i.stock
                                        FROM producto p
                                        INNER JOIN inventario i ON p.id_producto = i.id_producto
                                        INNER JOIN sucursal s ON i.id_sucursal = s.id_sucursal
                                        WHERE s.descripcion = ?";

                                    // Prepara la consulta
                                    $stmt = $conn->prepare($sql);

                                    // Enlaza parámetros (sucursal seleccionada del formulario)
                                    $sucursal = $_POST['reportType'];
                                    $stmt->bind_param("s", $sucursal);

                                    // Ejecuta la consulta
                                    $stmt->execute();

                                    // Obtiene el resultado
                                    $result = $stmt->get_result();

                                    // Verifica si hay filas de resultados
                                    if ($result->num_rows > 0) {
                                        // Itera sobre cada fila de resultados
                                        while ($row = $result->fetch_assoc()) {
                                            // Imprime cada fila como una fila de la tabla HTML
                                            echo "<tr>";
                                            echo "<td>" . $row['id_producto'] . "</td>";
                                            echo "<td>" . $row['descripcion'] . "</td>";
                                            echo "<td>" . $row['precio'] . "</td>";
                                            echo '<td><img src="' . $row['foto'] . '" alt="' . $row['descripcion'] . '" width="50"></td>';
                                            echo "<td>" . $row['categoria'] . "</td>";
                                            echo "<td>" . $row['stock'] . "</td>";
                                            echo '<td><input type="number" class="form-control text-center" value="0" id="var-value-' . $row['id_producto'] . '" name="var-value[' . $row['id_producto'] . ']"></td>';
                                            echo "</tr>";
                                        }
                                    } else {
                                        // Si no hay resultados
                                        echo '<tr><td colspan="7">No se encontraron productos para esta sucursal.</td></tr>';
                                    }

                                    // Cierra la conexión y libera recursos
                                    $stmt->close();
                                } else {
                                    // Mensaje si no se ha enviado el formulario
                                    echo '<tr><td colspan="7">Selecciona una sucursal para mostrar el inventario.</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                        <div class="text-center">
                            <button type="submit" name="add_stock" class="btn btn-primary">Agregar</button>
                        </div>
                    </form>

                    <?php if (isset($_GET['success']) && $_GET['success'] == 1) : ?>
                        <div class="alert alert-success mt-4">
                            Stock actualizado correctamente.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>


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
                        <p class="text-left text-light">
                            Copyright &copy; 2021 Ava Shoes
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </footer>

    <script src="assets/js/jquery-1.11.0.min.js"></script>
    <script src="assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/templatemo.js"></script>
    <script src="assets/js/custom.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>

</html>