<?php
require_once 'cone.php'; // Asegúrate de incluir el archivo de configuración

function iniciarSesionSiNoEstaIniciada()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

// Obtener la conexión a la base de datos
function obtenerConexion()
{
    global $conn; // Accede a la variable $conn definida en cone.php
    return $conn;
}

function obtenerProductosEnCarrito()
{
    $bd = obtenerConexion();
    iniciarSesionSiNoEstaIniciada();
    $idUsuario = $_SESSION['id_usuario']; // Obtener id_usuario de la sesión
    $sentencia = $bd->prepare("SELECT producto.id_producto, producto.Nombre, producto.descripcion, producto.precio, producto.foto
    FROM producto
    INNER JOIN carrito
    ON producto.id_producto = carrito.id_inventario
    WHERE carrito.id_usuario = ?");
    $sentencia->bind_param('i', $idUsuario);
    $sentencia->execute();
    $resultado = $sentencia->get_result();
    return $resultado->fetch_all(MYSQLI_ASSOC);
}


function quitarProductoDelCarrito($idProducto)
{
    $bd = obtenerConexion();
    iniciarSesionSiNoEstaIniciada();
    $idUsuario = $_SESSION['id_usuario']; // Obtener id_usuario de la sesión

    // Obtener la cantidad del producto en el carrito
    $sentencia = $bd->prepare("SELECT cantidad FROM carrito WHERE id_usuario = ? AND id_inventario = ?");
    $sentencia->bind_param('ii', $idUsuario, $idProducto);
    $sentencia->execute();
    $sentencia->bind_result($cantidadCarrito);
    $sentencia->fetch();
    $sentencia->close();

    // Eliminar el producto del carrito
    $sentencia = $bd->prepare("DELETE FROM carrito WHERE id_usuario = ? AND id_inventario = ?");
    $sentencia->bind_param('ii', $idUsuario, $idProducto);
    if ($sentencia->execute()) {
        // Restaurar la cantidad al inventario
        $sentencia = $bd->prepare("UPDATE inventario SET stock = stock + ? WHERE id_producto = ?");
        $sentencia->bind_param('ii', $cantidadCarrito, $idProducto);
        return $sentencia->execute();
    } else {
        throw new Exception("Error al quitar el producto del carrito: " . $sentencia->error);
    }
}


function obtenerIdsDeProductosEnCarrito()
{
    $bd = obtenerConexion();
    iniciarSesionSiNoEstaIniciada();
    $idUsuario = $_SESSION['id_usuario']; // Obtener id_usuario de la sesión
    $sentencia = $bd->prepare("SELECT id_inventario FROM carrito WHERE id_usuario = ?");
    $sentencia->bind_param('i', $idUsuario);
    $sentencia->execute();
    $resultado = $sentencia->get_result();
    return $resultado->fetch_all(MYSQLI_ASSOC);
}

function agregarProductoAlCarrito($idProducto, $idVenta, $idUsuario)
{
    $bd = obtenerConexion();
    iniciarSesionSiNoEstaIniciada();

    // Verificar si el producto existe en la tabla `producto` y obtener su stock del inventario
    $sentencia = $bd->prepare("SELECT stock FROM inventario WHERE id_producto = ?");
    $sentencia->bind_param('i', $idProducto);
    $sentencia->execute();
    $sentencia->bind_result($stockProducto);
    $sentencia->fetch();
    $sentencia->close();

    if ($stockProducto > 0) {
        // Verificar si la venta existe en la tabla `venta`
        $sentencia = $bd->prepare("SELECT COUNT(*) FROM venta WHERE id_venta = ?");
        $sentencia->bind_param('i', $idVenta);
        $sentencia->execute();
        $sentencia->bind_result($ventaExiste);
        $sentencia->fetch();
        $sentencia->close();

        if ($ventaExiste > 0) {
            // Si la venta y el producto existen, proceder a agregarlo al carrito
            $precioQuery = "(SELECT precio FROM producto WHERE id_producto = ?)";
            $sentencia = $bd->prepare("INSERT INTO carrito(id_usuario, id_inventario, id_venta, cantidad, precio, subtotal, total) VALUES (?, ?, ?, 1, $precioQuery, $precioQuery, $precioQuery)");
            $sentencia->bind_param('iiiiii', $idUsuario, $idProducto, $idVenta, $idProducto, $idProducto, $idProducto);

            if ($sentencia->execute()) {
                // Restar la cantidad del stock del producto en inventario
                $nuevoStock = $stockProducto - 1;
                $sentencia = $bd->prepare("UPDATE inventario SET stock = ? WHERE id_producto = ?");
                $sentencia->bind_param('ii', $nuevoStock, $idProducto);
                $sentencia->execute();

                return true;
            } else {
                throw new Exception("Error al agregar el producto al carrito: " . $sentencia->error);
            }
        } else {
            throw new Exception("La venta con ID $idVenta no existe en la tabla 'venta'.");
        }
    } else {
        throw new Exception("El producto con ID $idProducto no tiene suficiente stock.");
    }
}


?>
