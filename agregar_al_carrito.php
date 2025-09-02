<?php
session_start();
require_once 'funciones.php';

// Asegúrate de que la sesión esté iniciada
iniciarSesionSiNoEstaIniciada();

$idUsuario = $_SESSION['id_usuario'];
$idProducto = isset($_GET['id']) ? intval($_GET['id']) : 0;
$idSucursal = isset($_GET['sucursal']) ? intval($_GET['sucursal']) : 0;

// Verificar si los parámetros se recibieron correctamente
if ($idProducto == 0 || $idSucursal == 0) {
    die("Producto o sucursal no definidos correctamente.");
}

// Obtener la conexión a la base de datos
$bd = obtenerConexion();

// Obtener el id_inventario asociado con el id_producto y id_sucursal
$idInventarioStmt = $bd->prepare("SELECT id_inventario FROM inventario WHERE id_producto = ? AND id_sucursal = ?");
$idInventarioStmt->bind_param("ii", $idProducto, $idSucursal);
$idInventarioStmt->execute();
$idInventarioResult = $idInventarioStmt->get_result();

if ($idInventarioResult->num_rows > 0) {
    $idInventario = $idInventarioResult->fetch_assoc()['id_inventario'];
    $idInventarioStmt->close();
    
    // Verificar stock
    $stockStmt = $bd->prepare("SELECT stock FROM inventario WHERE id_inventario = ?");
    $stockStmt->bind_param("i", $idInventario);
    $stockStmt->execute();
    $stockResult = $stockStmt->get_result();
    $stock = $stockResult->fetch_assoc()['stock'];
    $stockStmt->close();
    
    if ($stock > 0) {
        // Verificar si el producto ya está en el carrito
        $checkStmt = $bd->prepare("SELECT cantidad FROM carrito WHERE id_sesion = ? AND id_inventario = ?");
        $checkStmt->bind_param('ii', $idUsuario, $idInventario);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        $productoEnCarrito = $checkResult->fetch_assoc();
        $checkStmt->close();
        
        if ($productoEnCarrito) {
            // Actualizar la cantidad del producto en el carrito
            $nuevaCantidad = $productoEnCarrito['cantidad'] + 1;
            $updateStmt = $bd->prepare("UPDATE carrito SET cantidad = ?, subtotal = precio * ?, total = precio * ? WHERE id_sesion = ? AND id_inventario = ?");
            $updateStmt->bind_param('iidii', $nuevaCantidad, $nuevaCantidad, $nuevaCantidad, $idUsuario, $idInventario);
            $updateStmt->execute();
            $updateStmt->close();
        } else {
            // Obtener el precio del producto desde la base de datos
            $precioStmt = $bd->prepare("SELECT precio FROM producto WHERE id_producto = ?");
            $precioStmt->bind_param("i", $idProducto);
            $precioStmt->execute();
            $precioResult = $precioStmt->get_result();
            $precio = $precioResult->fetch_assoc()['precio'];
            $precioStmt->close();
            
            // Cálculo de subtotal y total
            $cantidad = 1; // Cantidad inicial es 1
            $subtotal = $precio * $cantidad;
            $total = $subtotal; // Puede ser más complejo dependiendo de la lógica del carrito
            
            // Insertar el producto en el carrito
            $insertStmt = $bd->prepare("INSERT INTO carrito (cantidad, precio, subtotal, total, id_inventario, id_sesion) VALUES (?, ?, ?, ?, ?, ?)");
            $insertStmt->bind_param('iddiii', $cantidad, $precio, $subtotal, $total, $idInventario, $idUsuario);
            $insertStmt->execute();
            $insertStmt->close();
        }
        
        // Actualizar el stock del producto
        $nuevoStock = $stock - 1;
        $updateStockStmt = $bd->prepare("UPDATE inventario SET stock = ? WHERE id_inventario = ?");
        $updateStockStmt->bind_param('ii', $nuevoStock, $idInventario);
        $updateStockStmt->execute();
        $updateStockStmt->close();
        
        // Redirigir al carrito de compras
        header('Location: carrito_de_compras.php');
        exit();
    } else {
        // Stock insuficiente
        header('Location: carrito_de_compras.php?error=StockInsuficiente');
        exit();
    }
} else {
    // id_inventario no encontrado
    header('Location: carrito_de_compras.php?error=ProductoNoEncontrado');
    exit();
}

// Cerrar la conexión
$bd->close();
?>
