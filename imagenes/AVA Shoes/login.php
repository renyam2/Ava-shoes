<?php
// Configuración del tiempo de vida de la sesión en segundos
$lifetime = 3600; // 1 hora

// Establecer el tiempo de vida de la sesión
ini_set('session.gc_maxlifetime', $lifetime);

// Inicia la sesión con una cookie de duración personalizada
session_set_cookie_params($lifetime);
session_start();

// Incluye el archivo de conexión
require 'cone.php';

// Mensaje de error por defecto
$error_message = "";

// Verifica si hay cookies presentes y establece la sesión automáticamente
if (isset($_COOKIE['email']) && isset($_COOKIE['password'])) {
    $email = $_COOKIE['email'];
    $password = $_COOKIE['password'];

    // Escapa los caracteres especiales en una cadena
    $email = $conn->real_escape_string($email);
    $password = $conn->real_escape_string($password);

    // Llama al procedimiento almacenado
    $sql = "CALL login(?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['id_usuario'] = $row['id_usuario'];
        $_SESSION['email'] = $email;
        $_SESSION['usuario_tipo'] = $row['usuario_tipo'];

        if ($row['usuario_tipo'] == 'administrador') {
            header("Location: index_admin.php");
        } elseif ($row['usuario_tipo'] == 'cliente') {
            header("Location: index_cliente.php");
        } else {
            $error_message = "Tipo de usuario desconocido";
        }
        exit();
    }
}

// Verifica si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $remember_me = isset($_POST['remember_me']);

    // Escapa los caracteres especiales en una cadena
    $email = $conn->real_escape_string($email);
    $password = $conn->real_escape_string($password);

    // Llama al procedimiento almacenado
    $sql = "CALL login(?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result) {
        // Verifica si se encontró el usuario
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Guarda la información del usuario en la sesión
            $_SESSION['id_usuario'] = $row['id_usuario'];
            $_SESSION['email'] = $email;
            $_SESSION['usuario_tipo'] = $row['usuario_tipo'];

            // Configura cookies si se seleccionó "Recordarme"
            if ($remember_me) {
                setcookie('email', $email, time() + (1500 * 30), "/", "", true, true); // 30 días
                setcookie('password', $password, time() + (1500 * 30), "/", "", true, true); // 30 días
            } else {
                // Si no se seleccionó "Recordarme", eliminar cookies si existen
                if (isset($_COOKIE['email'])) {
                    setcookie('email', '', time() - 3600, '/');
                }
                if (isset($_COOKIE['password'])) {
                    setcookie('password', '', time() - 3600, '/');
                }
            }

            // Verifica el tipo de usuario y redirige a la página correspondiente
            if ($row['usuario_tipo'] == 'administrador') {
                header("Location: index_admin.php");
            } elseif ($row['usuario_tipo'] == 'cliente') {
                header("Location: index_cliente.php");
            } else {
                $error_message = "Tipo de usuario desconocido";
            }
            exit();
        } else {
            // Usuario no encontrado
            $error_message = "Correo electrónico o contraseña incorrectos";
        }
    } else {
        // Error en la llamada al procedimiento almacenado
        $error_message = "Error al ejecutar el procedimiento almacenado: " . $conn->error;
    }

    // Cierra la conexión
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Ava Shoes - Login</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" href="assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <style>
        html, body {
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
    </style>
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
                <div class="align-self-center collapse navbar-collapse flex-fill  d-lg-flex justify-content-lg-between" id="templatemo_main_nav">
                    <div class="flex-fill">
                        <ul class="nav navbar-nav d-flex justify-content-between mx-lg-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="index.html">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="about_SinCuenta.html">Acerca de nosotros</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="shop_SinCuenta.php">Catálogo</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="contact_sinCuenta.html">Contacto</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        <!-- Close Header -->

        <!-- Start Login Form -->
        <div class="content">
            <div class="container py-5">
                <div class="row py-5">
                    <form class="col-md-6 offset-md-3" method="post" action="login.php">
                        <h2 class="text-center">Iniciar sesión</h2>
                        <?php if ($error_message) : ?>
                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($error_message); ?>
                            </div>
                        <?php endif; ?>
                        <div class="form-group mb-3">
                            <label for="email">Correo electrónico</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="password">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="remember_me" name="remember_me">
                            <label class="form-check-label" for="remember_me">Recuérdame</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Iniciar sesión</button>
                        <br>
                        <br>
                        <a href="Registro.php" class="btn btn-secondary w-100">¿No Tienes Cuenta? Registrate</a>
                    </form>
                </div>
            </div>
        </div>
        <!-- Close Login Form -->

        <!-- Start Footer -->
        <footer class="bg-dark text-light py-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <h3 class="h4">Ava Shoes</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis ut velit nulla.</p>
                        <ul class="list-unstyled d-flex mb-0">
                            <li class="me-3"><a class="text-light" href="#">Política de privacidad</a></li>
                            <li><a class="text-light" href="#">Términos de uso</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-6">
                        <h3 class="h4">Síguenos</h3>
                        <ul class="list-unstyled d-flex mb-0">
                            <li class="me-3"><a class="text-light" href="https://facebook.com/templatemo" target="_blank" rel="sponsored"><i class="fab fa-facebook-f fa-sm fa-fw"></i></a></li>
                            <li class="me-3"><a class="text-light" href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram fa-sm fa-fw"></i></a></li>
                            <li class="me-3"><a class="text-light" href="https://twitter.com/" target="_blank"><i class="fab fa-twitter fa-sm fa-fw"></i></a></li>
                            <li><a class="text-light" href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin fa-sm fa-fw"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
        <!-- Close Footer -->
    </div>

    <!-- JS Files -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js"></script>
    <script src="assets/js/fontawesome.min.js"></script>
</body>
</html>
