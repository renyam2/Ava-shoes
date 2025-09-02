<?php
session_start();
require 'cone.php'; // Conectar a la base de datos

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    // Si no hay un usuario en la sesión, redirigir a la página de inicio de sesión
    header("Location: login.php");
    exit;
}

// Obtener el id del usuario desde la sesión
$usuario_id = $_SESSION['id_usuario'];

// Consultar el tipo de usuario desde la base de datos
$sql = "SELECT usuario_tipo FROM usuario WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $usuario_tipo = $row['usuario_tipo'];
} else {
    // Si no se encuentra el usuario en la base de datos, redirigir a la página de inicio de sesión
    header("Location: login.php");
    exit;
}

// Verificar el tipo de usuario
if ($usuario_tipo === 'administrador') {
    // Destruir todas las variables de sesión
    $_SESSION = array();

    // Si se desea destruir la sesión completamente, también se debe destruir la cookie de sesión.
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
    }

    // Destruir la sesión completamente
    session_destroy();
} else {
    // Destruir solo las variables de sesión del cliente
    unset($_SESSION['id_usuario']);
    unset($_SESSION['email']);
    unset($_SESSION['usuario_tipo']);
}

// Eliminar cookies de "Recordarme" si están presentes
if (isset($_COOKIE['email'])) {
    setcookie('email', '', time() - 3600, '/');
}
if (isset($_COOKIE['password'])) {
    setcookie('password', '', time() - 3600, '/');
}

// Redirigir al formulario de inicio de sesión
header("Location: login.php");
exit();
?>
