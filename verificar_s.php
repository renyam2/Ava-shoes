<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    // Si no hay un usuario en la sesión, redirigir a la página de inicio de sesión
    header("Location: login.php");
    exit;
}

// Si quieres restringir el acceso a los administradores solamente
if ($_SESSION['usuario_tipo'] !== 'administrador') {
    // Redirigir a una página de acceso denegado o inicio si no es administrador
    header("Location: acceso_denegado.php");
    exit;
}
?>
