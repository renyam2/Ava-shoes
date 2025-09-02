<?php
require_once 'verificar_s.php';
require_once('cone.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reportType = $_POST['reportType'];
    $reportPeriod = $_POST['reportPeriod'];

    $query = "";

    switch ($reportType) {
        case 'sales':
            switch ($reportPeriod) {
                case 'daily':
                    $query = "SELECT v.*, u.correo
                              FROM venta v
                              JOIN usuario u ON v.id_usuario = u.id_usuario
                              WHERE v.fecha >= CURDATE()";
                    break;
                case 'weekly':
                    $query = "SELECT v.*, u.correo
                              FROM venta v
                              JOIN usuario u ON v.id_usuario = u.id_usuario
                              WHERE v.fecha >= CURDATE() - INTERVAL 1 WEEK";
                    break;
                case 'monthly':
                    $query = "SELECT v.*, u.correo
                              FROM venta v
                              JOIN usuario u ON v.id_usuario = u.id_usuario
                              WHERE v.fecha >= CURDATE() - INTERVAL 1 MONTH";
                    break;
                case 'yearly':
                    $query = "SELECT v.*, u.correo
                              FROM venta v
                              JOIN usuario u ON v.id_usuario = u.id_usuario
                              WHERE v.fecha >= CURDATE() - INTERVAL 1 YEAR";
                    break;
            }
            break;
    }

    if ($query) {
        $result = $conn->query($query);
        if ($result === FALSE) {
            echo "Error en la consulta: " . $conn->error;
        } else {
            $data = [];
            $totalMonto = 0;
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
                $totalMonto += $row['monto']; // Calcular la suma total del monto
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Ava Shoes - Reportes</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" href="assets/img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/templatemo.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Reutilizar el header de admin_dashboard.html -->
<header>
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

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-light shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand text-success logo h1 align-self-center" href="admin_dashboard.html">Ava Shoes</a>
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
</header>
    <!-- End Header -->

    <!-- Reportes -->
    <div class="container my-5">
        <h2>Reportes</h2>
        <form class="mb-4" method="post" action="reportes.php">
            <div class="row">
                <div class="col-md-6">
                    <label for="reportType" class="form-label">Tipo de Reporte</label>
                    <select class="form-select" id="reportType" name="reportType">
                        <option selected>Selecciona el tipo de reporte</option>
                        <option value="sales">Ventas</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="reportPeriod" class="form-label">Periodo del Reporte</label>
                    <select class="form-select" id="reportPeriod" name="reportPeriod">
                        <option selected>Selecciona el periodo</option>
                        <option value="daily">Diario</option>
                        <option value="weekly">Semanal</option>
                        <option value="monthly">Mensual</option>
                        <option value="yearly">Anual</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Generar Reporte</button>
        </form>

        <div id="reportResults">
            <?php if (isset($result) && $result->num_rows > 0): ?>
                <h3>Total de Monto: <?php echo number_format($totalMonto, 2); ?></h3>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Monto</th>
                            <th>Folio Factura</th>
                            <th>Correo Electrónico</th>
                            <th>Sucursal de Entrega</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['fecha']); ?></td>
                                <td><?php echo htmlspecialchars($row['monto']); ?></td>
                                <td><?php echo htmlspecialchars($row['folio_factura']); ?></td>
                                <td><?php echo htmlspecialchars($row['correo']); ?></td>
                                <td><?php echo htmlspecialchars($row['id_sucursal']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <br>
                <br>

                <!-- Contenedor para el gráfico -->
                <canvas id="reportChart" width="400" height="200"></canvas>

                <script>
                    // Procesar datos para el gráfico
                    const data = <?php echo json_encode($data); ?>;
                    const labels = data.map(item => item.fecha);
                    const values = data.map(item => item.monto);

                    // Crear gráfico utilizando Chart.js
                    const ctx = document.getElementById('reportChart').getContext('2d');
                    const reportChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Monto',
                                data: values,
                                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                borderColor: 'rgba(75, 192, 192, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                </script>

            <?php elseif (isset($result)): ?>
                <p>No se encontraron resultados.</p>
            <?php endif; ?>
        </div>
    </div>
    <!-- Fin Reportes -->

    <!-- Footer -->
    <footer class="bg-dark text-light py-4">
        <div class="container text-center">
            <p class="mb-0">© 2024 Ava Shoes. Todos los derechos reservados.</p>
        </div>
    </footer>
    <!-- Fin Footer -->

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
