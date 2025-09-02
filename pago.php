<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

require_once 'funciones.php';
require_once 'cone.php';

// Recuperar el total con IVA desde la sesión
$total_con_iva = isset($_SESSION['total']) ? $_SESSION['total'] : 0; // Este total ya incluye el IVA
$tasa_iva = 0.16;
$subtotal_sin_iva = $total_con_iva / (1 + $tasa_iva); // Calcular el total sin IVA

// Obtener los productos en el carrito
$productos = obtenerProductosEnCarrito();
$productos_actualizados = [];

foreach ($productos as $producto) {
    $id_producto = $producto['id_producto'];
    $cantidad = isset($_SESSION['carrito'][$id_producto]['cantidad']) ? $_SESSION['carrito'][$id_producto]['cantidad'] : 1;

    // Obtener la sucursal correspondiente al producto
    $id_sucursal = $producto['id_sucursal'];
    $stmt_sucursal = $conn->prepare("SELECT descripcion FROM sucursal WHERE id_sucursal = ?");
    $stmt_sucursal->bind_param("i", $id_sucursal);
    $stmt_sucursal->execute();
    $result_sucursal = $stmt_sucursal->get_result();
    if ($row = $result_sucursal->fetch_assoc()) {
        $producto['sucursal_descripcion'] = $row['descripcion'];
    } else {
        $producto['sucursal_descripcion'] = 'Sucursal no disponible';
    }

    // Actualizar el array de productos con la sucursal obtenida
    $productos_actualizados[] = $producto;
}

// Verificar si la sucursal ha sido seleccionada y guardarla en la sesión
if (isset($_POST['sucursal'])) {
    $_SESSION['sucursal_seleccionada'] = $_POST['sucursal'];
}

// Obtener la sucursal seleccionada desde la sesión
$sucursal_seleccionada = '';
if (isset($_SESSION['sucursal_seleccionada'])) {
    $id_sucursal = $_SESSION['sucursal_seleccionada'];
    $stmt_sucursal = $conn->prepare("SELECT descripcion FROM sucursal WHERE id_sucursal = ?");
    $stmt_sucursal->bind_param("i", $id_sucursal);
    $stmt_sucursal->execute();
    $result_sucursal = $stmt_sucursal->get_result();
    if ($row = $result_sucursal->fetch_assoc()) {
        $sucursal_seleccionada = $row['descripcion'];
    } else {
        $sucursal_seleccionada = 'Sucursal no disponible';
    }
}

// Cerrar la conexión a la base de datos
$conn->close();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Ava Shoes - Pago</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <script src="https://www.paypal.com/sdk/js?client-id=Aae9s5-1LzYJrTYa7RryINItSWa8GozIRZEcmeyneBtf20VIfQTLSVetqxumTCwfpUPGflYcY9p-zRAW&currency=MXN"></script>
</head>
<body>
<div class="container">
<?php if (count($productos_actualizados) <= 0) { ?>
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
            <h2 class="is-size-2">Pago</h2>
            <br>

            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Sucursal</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($productos_actualizados as $producto) {
                        $cantidad = isset($_SESSION['carrito'][$producto['id_producto']]['cantidad']) ? $_SESSION['carrito'][$producto['id_producto']]['cantidad'] : 1;
                        $subtotal_producto = $producto['precio'] * $cantidad;
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($producto['sucursal_descripcion']); ?></td>
                            <td class="subtotal">$<?php echo number_format($subtotal_producto, 2); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="is-size-4 has-text-right"><strong>Total Sin IVA</strong></td>
                        <td id="total_sin_iva" class="is-size-4"><strong>$<?php echo number_format($subtotal_sin_iva, 2); ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="is-size-4 has-text-right"><strong>Total</strong></td>
                        <td id="total_con_iva" class="is-size-4"><strong>$<?php echo number_format($total_con_iva, 2); ?></strong></td>
                    </tr>
                </tfoot>
            </table>
            <?php if (!empty($sucursal_seleccionada)) { ?>
                <div class="alert alert-info">
                    Sucursal seleccionada para recoger el paquete: <strong><?php echo htmlspecialchars($sucursal_seleccionada); ?></strong>
                </div>
            <?php } ?>
            <div id="paypal-button-container"></div>

            <script>
              document.addEventListener('DOMContentLoaded', function() {
                // Define `total` globalmente con el valor total de la compra
                var totalConIva = <?php echo number_format($total_con_iva, 2, '.', ''); ?>;

                paypal.Buttons({
                  style: {
                    color: 'blue',
                    shape: 'pill',
                    label: 'pay',
                  },
                  createOrder: function(data, actions) {
                    return actions.order.create({
                      purchase_units: [{
                        amount: {
                          value: totalConIva.toString()  // Asegúrate de convertir a cadena
                        }
                      }]
                    });
                  },
                  onApprove: function(data, actions) {
                    return actions.order.capture().then(function(details) {
                      console.log('Detalles de la transacción:', details);

                      // Preparar los datos para enviar al servidor
                      const datos = {
                        amount: totalConIva,
                        cantidad: <?php echo count($productos_actualizados); ?>,
                        payer_email: details.payer.email_address,
                        token: data.orderID,
                        PayerID: data.payerID,
                        id_sucursal: '<?php echo isset($id_sucursal) ? $id_sucursal : ''; ?>',
                        productos: <?php echo json_encode($productos_actualizados); ?>
                      };

                      console.log('Datos a enviar:', datos);

                      return fetch('guardar_compra.php', {
                        method: 'POST',
                        headers: {
                          'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(datos)
                      })
                      .then(response => response.json())
                      .then(res => {
                        console.log('Respuesta del servidor:', res);
                        if (res.status === 'success') {
                          window.location.href = 'confirmar_compra.php';
                        } else {
                          alert('Error: ' + res.message);
                        }
                      })
                      .catch(error => {
                        console.error('Error en la solicitud:', error);
                        alert('Error al procesar la compra. Por favor, inténtalo de nuevo.');
                      });
                    });
                  }
                }).render('#paypal-button-container');
              });
            </script>
            
        </div>
    </div>
<?php } ?>
</div>
</body>
</html>
