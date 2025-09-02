<?php
require_once 'cone.php'; // Asegúrate de incluir el archivo de configuración

function iniciarSesionSiNoEstaIniciada() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function obtenerConexion() {
    global $conn; // Accede a la variable $conn definida en cone.php
    return $conn;
}

function obtenerProductosEnCarrito() {
    $bd = obtenerConexion();
    iniciarSesionSiNoEstaIniciada();

    if (!isset($_SESSION['id_usuario'])) {
        throw new Exception("ID de usuario no está definido en la sesión.");
    }

    $idUsuario = $_SESSION['id_usuario'];

    // Preparar la consulta SQL para obtener los productos del carrito desde la base de datos
    $sentencia = $bd->prepare("SELECT producto.id_producto, producto.nombre, producto.descripcion, producto.precio, producto.foto,
                                  inventario.id_sucursal, sucursal.descripcion AS sucursal_descripcion, carrito.cantidad
                           FROM carrito
                           INNER JOIN inventario ON carrito.id_inventario = inventario.id_inventario
                           INNER JOIN producto ON inventario.id_producto = producto.id_producto
                           INNER JOIN sucursal ON inventario.id_sucursal = sucursal.id_sucursal
                           WHERE carrito.id_sesion = ?"); // Cambié id_sesion a id_usuario para la consulta

    if (!$sentencia) {
        throw new Exception("Error al preparar la consulta: " . $bd->error);
    }

    $sentencia->bind_param('i', $idUsuario);
    $sentencia->execute();
    $resultado = $sentencia->get_result();

    // Retorna los resultados
    if ($resultado->num_rows > 0) {
        return $resultado->fetch_all(MYSQLI_ASSOC);
    } else {
        return [];
    }
}





function obtenerIdsDeProductosEnCarrito() {
    $bd = obtenerConexion();
    iniciarSesionSiNoEstaIniciada();
    $idUsuario = $_SESSION['id_usuario']; // Obtener id_usuario de la sesión
    $sentencia = $bd->prepare("SELECT id_inventario FROM carrito WHERE id_sesion = ?");
    $sentencia->bind_param('i', $idUsuario);
    $sentencia->execute();
    $resultado = $sentencia->get_result();
    return $resultado->fetch_all(MYSQLI_ASSOC);
}

function quitarProductoDelCarrito($idProducto, $idUsuario, $idSucursal) {
    $bd = obtenerConexion();
    iniciarSesionSiNoEstaIniciada();
    $bd->begin_transaction();

    try {
        $sentencia = $bd->prepare("SELECT id_inventario, stock FROM inventario WHERE id_producto = ? AND id_sucursal = ?");
        $sentencia->bind_param('ii', $idProducto, $idSucursal);
        $sentencia->execute();
        $sentencia->bind_result($idInventario, $stockProducto);
        $productoEncontrado = $sentencia->fetch();
        $sentencia->close();

        if ($productoEncontrado) {
            $sentencia = $bd->prepare("SELECT cantidad FROM carrito WHERE id_sesion = ? AND id_inventario = ?");
            $sentencia->bind_param('ii', $idUsuario, $idInventario);
            $sentencia->execute();
            $sentencia->bind_result($cantidadCarrito);
            $productoEnCarrito = $sentencia->fetch();
            $sentencia->close();

            if ($productoEnCarrito) {
                $sentencia = $bd->prepare("DELETE FROM carrito WHERE id_sesion = ? AND id_inventario = ?");
                $sentencia->bind_param('ii', $idUsuario, $idInventario);
                if ($sentencia->execute()) {
                    $nuevoStock = $stockProducto + $cantidadCarrito;
                    $sentencia = $bd->prepare("UPDATE inventario SET stock = ? WHERE id_inventario = ?");
                    $sentencia->bind_param('ii', $nuevoStock, $idInventario);
                    $sentencia->execute();
                    $bd->commit();
                    return true;
                } else {
                    $bd->rollback();
                    throw new Exception("Error al quitar el producto del carrito: " . $sentencia->error);
                }
            } else {
                throw new Exception("El producto no está en el carrito.");
            }
        } else {
            throw new Exception("El producto con ID $idProducto no existe en la sucursal seleccionada.");
        }
    } catch (Exception $e) {
        $bd->rollback();
        throw $e;
    }
}

function agregarProductoAlCarrito($idProducto, $idUsuario, $idSucursal) {
    $bd = obtenerConexion();
    iniciarSesionSiNoEstaIniciada();

    // Log de depuración inicial
    error_log("ID Producto: $idProducto, ID Usuario: $idUsuario, ID Sucursal: $idSucursal");

    // Obtener el ID del inventario y el stock disponible
    $sentencia = $bd->prepare("SELECT id_inventario, stock FROM inventario WHERE id_producto = ? AND id_sucursal = ?");
    $sentencia->bind_param('ii', $idProducto, $idSucursal);
    if ($sentencia->execute()) {
        $sentencia->bind_result($idInventario, $stockProducto);
        $productoEncontrado = $sentencia->fetch();
        $sentencia->close();
    } else {
        error_log("Error en la consulta SELECT: " . $sentencia->error);
        return false;
    }

    if ($productoEncontrado && $stockProducto > 0) {
        // Verificar si el producto ya está en el carrito
        $sentencia = $bd->prepare("SELECT cantidad FROM carrito WHERE id_sesion = ? AND id_inventario = ?");
        $sentencia->bind_param('ii', $idUsuario, $idInventario);
        if ($sentencia->execute()) {
            $sentencia->bind_result($cantidadCarrito);
            $productoEnCarrito = $sentencia->fetch();
            $sentencia->close();
        } else {
            error_log("Error en la consulta SELECT carrito: " . $sentencia->error);
            return false;
        }

        if ($productoEnCarrito) {
            // Actualizar la cantidad del producto en el carrito
            $nuevaCantidad = $cantidadCarrito + 1;
            $sentencia = $bd->prepare("UPDATE carrito SET cantidad = ?, subtotal = precio * ?, total = precio * ? WHERE id_sesion = ? AND id_inventario = ?");
            $sentencia->bind_param('iiidd', $nuevaCantidad, $nuevaCantidad, $nuevaCantidad, $idUsuario, $idInventario);
        } else {
            // Obtener el precio del producto
            $sentencia = $bd->prepare("SELECT precio FROM producto WHERE id_producto = ?");
            $sentencia->bind_param('i', $idProducto);
            if ($sentencia->execute()) {
                $sentencia->bind_result($precio);
                $sentencia->fetch();
                $sentencia->close();
            } else {
                error_log("Error en la consulta SELECT precio: " . $sentencia->error);
                return false;
            }

            $subtotal = $precio;
            $total = $precio;

            // Insertar el producto en el carrito
            $sentencia = $bd->prepare("INSERT INTO carrito(id_sesion, id_inventario, cantidad, precio, subtotal, total) VALUES (?, ?, 1, ?, ?, ?)");
            $sentencia->bind_param('iiidd', $idUsuario, $idInventario, $precio, $subtotal, $total);
        }

        if ($sentencia->execute()) {
            // Actualizar el stock del producto
            $nuevoStock = $stockProducto - 1;
            $sentencia = $bd->prepare("UPDATE inventario SET stock = ? WHERE id_inventario = ?");
            $sentencia->bind_param('ii', $nuevoStock, $idInventario);
            if ($sentencia->execute()) {
                error_log("Producto agregado al carrito correctamente.");
                return true;
            } else {
                error_log("Error al actualizar el stock: " . $sentencia->error);
                return false;
            }
        } else {
            error_log("Error al agregar el producto al carrito: " . $sentencia->error);
            return false;
        }
    } else {
        error_log("El producto con ID $idProducto no tiene suficiente stock o no existe en la sucursal seleccionada.");
        return false;
    }
}






function obtenerSucursales() {
    $bd = obtenerConexion();
    $sql = "SELECT id_sucursal, descripcion FROM sucursal";
    $resultado = $bd->query($sql);
    $sucursales = [];
    if ($resultado->num_rows > 0) {
        while ($fila = $resultado->fetch_assoc()) {
            $sucursales[] = $fila;
        }
    }
    return $sucursales;
}

function productoYaEnCarrito($idInventario, $idVenta) {
    $conexion = obtenerConexion();
    $query = "SELECT COUNT(*) FROM carrito WHERE id_inventario = ? AND id_venta = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param('ii', $idInventario, $idVenta);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();
    return $count > 0;
}

function actualizarCantidadProductoEnCarrito($id_producto, $cantidad) {
    foreach ($_SESSION['carrito'] as &$producto) {
        if ($producto['id_producto'] == $id_producto) {
            $producto['cantidad'] = $cantidad;
            break;
        }
    }
}

function obtenerStockDisponible($idProducto) {
    global $conn;
    $stmt = $conn->prepare("SELECT SUM(stock) as stock FROM inventario WHERE id_producto = ?");
    $stmt->bind_param("i", $idProducto);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['stock'];
}


?>
