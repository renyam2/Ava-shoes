<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}
require_once 'funciones.php';
require_once 'cone.php'; // Asegúrate de incluir la conexión a la base de datos aquí

// Obtener los productos en el carrito
$productos = obtenerProductosEnCarrito();
if (!is_array($productos)) {
    $productos = [];
}

// Calcular subtotal y total
$total = 0;
foreach ($productos as $producto) {
    $cantidad = isset($_SESSION['carrito'][$producto['id_producto']]['cantidad']) ? $_SESSION['carrito'][$producto['id_producto']]['cantidad'] : 1;
    $subtotal = $producto['precio'] * $cantidad;
    $total += $subtotal;
}

// Guardar subtotal y total en la sesión
$_SESSION['subtotal'] = $total;
$_SESSION['total'] = $total; // Aquí puedes agregar el cálculo de IVA si es necesario

// Obtener las sucursales
$stmt_sucursales = $conn->prepare("SELECT id_sucursal, descripcion FROM sucursal");
$stmt_sucursales->execute();
$result_sucursales = $stmt_sucursales->get_result();
$sucursales = [];
while ($row = $result_sucursales->fetch_assoc()) {
    $sucursales[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Ava Shoes - Carrito de Compras</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
    <div class="container text-light">
        <div class="w-100 d-flex justify-content-between">
            <div>
                <i class="fa fa-envelope mx-2"></i>
                <a class="navbar-sm-brand text-light text-decoration-none" href="mailto:info@company.com">Ava_shoes@company.com</a>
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
<nav class="navbar navbar-expand-lg navbar-light shadow">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand text-success logo h1 align-self-center" href="index.html">Ava Shoes</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#templatemo_main_nav" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="align-self-center collapse navbar-collapse flex-fill d-lg-flex justify-content-lg-between" id="templatemo_main_nav">
            <div class="flex-fill">
                <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index_cliente.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.html">Acerca de nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="shop.php">Catalogo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.html">Contactanos</a>
                    </li>
                </ul>
            </div>
            <div class="navbar align-self-center d-flex">
                <a class="nav-icon position-relative text-decoration-none" href="Carrito_de_compras.php">
                    <strong>Ver carrito 
                    <?php
                    $conteo = count(obtenerIdsDeProductosEnCarrito());
                    if ($conteo > 0) {
                        printf("(%d)", $conteo);
                    }
                    ?>
                    &nbsp;<i class="fa fa-shopping-cart"></i></strong>
                    <i class="fa fa-fw fa-cart-arrow-down text-dark mr-1"></i>
                </a>
                <a class="nav-icon position-relative text-decoration-none" href="login.html">
                    <i class="fa fa-fw fa-user text-dark mr-3"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    <?php if (count($productos) <= 0) { ?>
        <section class="hero is-info">
            <div class="hero-body">
                <div class="container">
                    <br>
                    <h1 class="title">Todavía no hay productos</h1>
                    <h2 class="subtitle">Visita la tienda para agregar productos a tu carrito</h2>
                    <a href="shop.php" class="button is-warning">Ver tienda</a>
                </div>
            </div>
        </section>
    <?php } else { ?>
        <div class="columns">
            <div class="column">
                <br>
                <h2 class="is-size-2">Mi carrito de compras</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Sucursal</th>
                            <th>Precio individual</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th>Quitar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total = 0;
                        foreach ($productos as $producto) {
                            $id_producto = $producto['id_producto'];
                            $cantidad = isset($_SESSION['carrito'][$id_producto]['cantidad']) ? $_SESSION['carrito'][$id_producto]['cantidad'] : 1;
                            $subtotal = $producto['precio'] * $cantidad;
                            $total += $subtotal;
                            $rutaImagen = 'imagenes/' . basename($producto['foto']);
                            $id_sucursal = $producto['id_sucursal'];
                            $stmt_stock = $conn->prepare("SELECT stock FROM inventario WHERE id_producto = ? AND id_sucursal = ?");
                            $stmt_stock->bind_param("ii", $id_producto, $id_sucursal);
                            $stmt_stock->execute();
                            $result_stock = $stmt_stock->get_result();
                            $stock = $result_stock->fetch_assoc()['stock'];
                        ?>
                            <tr>
                                <td>
                                    <?php if (!empty($producto['foto']) && file_exists($rutaImagen)) { ?>
                                        <img src="<?php echo $rutaImagen; ?>" alt="<?php echo $producto['nombre']; ?>" width="50">
                                    <?php } else { ?>
                                        <span>Imagen no disponible</span>
                                    <?php } ?>
                                </td>
                                <td><?php echo $producto['nombre']; ?></td>
                                <td><?php echo $producto['descripcion']; ?></td>
                                <td><?php echo $producto['sucursal_descripcion']; ?></td>
                                <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                                <td>
                                    <input type="number" value="<?php echo $cantidad; ?>" min="1" max="<?php echo $stock; ?>" class="cantidad" data-id="<?php echo $producto['id_producto']; ?>" data-precio="<?php echo $producto['precio']; ?>" oninput="checkQuantity(this)">
                                </td>
                                <td class="total-producto">$<?php echo number_format($subtotal, 2); ?></td>
                                <td>
                                    <td>
    <form action="eliminar_del_carro.php" method="post">
        <input type="hidden" name="id_producto" value="<?php echo $id_producto; ?>">
        <input type="hidden" name="id_sucursal" value="<?php echo $id_sucursal; ?>">
        <button type="submit" class="btn btn-danger">Eliminar</button>
    </form>
</td>

                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <h3 class="is-size-4 has-text-right">Total: $<span id="total"><?php echo number_format($total, 2); ?></span></h3>

                <!-- Lista desplegable para seleccionar sucursal -->
                <div class="field">
                    <label class="label">Selecciona la sucursal para recoger el paquete:</label>
                    <div class="control">
                        <div class="select">
                            <select name="sucursal" id="sucursal">
                                <?php foreach ($sucursales as $sucursal) { ?>
                                    <option value="<?php echo $sucursal['id_sucursal']; ?>">
                                        <?php echo $sucursal['descripcion']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="has-text-right">
                    <a href="shop.php" class="button is-info is-large">Seguir comprando</a>
                    <form action="pago.php" method="post" style="display: inline;">
    <input type="hidden" name="total" value="<?php echo $total; ?>">
    <input type="hidden" name="sucursal" id="sucursal_seleccionada_input" value="">
    <button type="submit" class="button is-success is-large">Confirmar compra</button>
</form>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('.cantidad').on('input', function () {
            var id_producto = $(this).data('id');
            var cantidad = parseInt($(this).val());
            var precio = parseFloat($(this).data('precio'));
            var maxStock = parseInt($(this).attr('max'));

            if (isNaN(cantidad) || cantidad <= 0 || cantidad > maxStock) {
                alert('Cantidad inválida. Debe ser mayor a 0 y no exceder el stock disponible.');
                $(this).val(maxStock);
                cantidad = maxStock;
            }

            $.post('actualizar_cantidad.php', {
                id_producto: id_producto,
                cantidad: cantidad
            }, function (respuesta) {
                var json = JSON.parse(respuesta);
                if (json.status === 'success') {
                    // Calcula el nuevo subtotal para el producto
                    var total_producto = cantidad * precio;
                    $('input[data-id="' + id_producto + '"]').closest('tr').find('.total-producto').text('$' + total_producto.toFixed(2));

                    // Recalcula el total sumando todos los subtotales
                    calculateTotal();
                } else {
                    alert('Error: ' + json.message);
                }
            }).fail(function () {
                alert('Error al actualizar la cantidad. Intente de nuevo más tarde.');
            });
        });

        function calculateTotal() {
            var total = 0;
            $('.total-producto').each(function () {
                var subtotalTexto = $(this).text();
                var subtotal = parseFloat(subtotalTexto.replace('$', '').replace(',', ''));
                // Asegúrate de que el subtotal sea un número válido
                if (!isNaN(subtotal)) {
                    total += subtotal;
                }
            });
            $('#total').text('$' + total.toFixed(2));
        }
    });

    function checkQuantity(input) {
        const max = parseInt(input.max);
        if (parseInt(input.value) > max) {
            input.value = max;
        }
        actualizarTotal(input);
    }

    function actualizarTotal(input) {
        const precio = parseFloat(input.dataset.precio);
        const cantidad = parseInt(input.value);
        const totalProducto = precio * cantidad;
        const totalProductoElement = input.closest('tr').querySelector('.total-producto');
        totalProductoElement.textContent = '$' + totalProducto.toFixed(2);

        let total = 0;
        document.querySelectorAll('.total-producto').forEach(function(element) {
            total += parseFloat(element.textContent.replace('$', ''));
        });
        document.getElementById('total').textContent = total.toFixed(2);
    }
    document.querySelector('form[action="pago.php"]').addEventListener('submit', function(event) {
        var sucursalSeleccionada = document.getElementById('sucursal').value;
        document.getElementById('sucursal_seleccionada_input').value = sucursalSeleccionada;
    });


</script>

</body>
</html>
