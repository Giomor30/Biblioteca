<?php
/**
 * Dashboard Principal
 */
require_once __DIR__ . '/../config/auth.php';
verificarAutenticacion();

require_once __DIR__ . '/../models/Libro.php';
require_once __DIR__ . '/../models/Prestamo.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Autor.php';

$libroModel = new Libro();
$prestamoModel = new Prestamo();
$usuarioModel = new Usuario();
$autorModel = new Autor();

// Estadísticas
$totalLibros = count($libroModel->getAll());
$totalPrestamos = count($prestamoModel->getAll());
$prestamosActivos = count($prestamoModel->getActivos());
$prestamosVencidos = count($prestamoModel->getVencidos());
$totalUsuarios = count($usuarioModel->getAll());
$totalAutores = count($autorModel->getAll());

$usuarioActual = getUsuarioActual();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Biblioteca</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Dashboard - Sistema de Biblioteca</h1>
            <div class="user-info">
                <span>Bienvenido, <strong><?php echo htmlspecialchars($usuarioActual['nombre']); ?></strong></span>
                <span>(<?php echo htmlspecialchars($usuarioActual['rol']); ?>)</span>
                <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>

        <!-- Menú de Navegación -->
        <div class="table-container" style="margin-bottom: 20px;">
            <h2>Menú de Gestión</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <a href="libros.php" class="btn btn-primary" style="text-align: center; padding: 20px;">
                    <strong>📖 Libros</strong><br>
                    <small>Gestionar libros</small>
                </a>
                <a href="autores.php" class="btn btn-primary" style="text-align: center; padding: 20px;">
                    <strong>✍️ Autores</strong><br>
                    <small>Gestionar autores</small>
                </a>
                <a href="usuarios.php" class="btn btn-primary" style="text-align: center; padding: 20px;">
                    <strong>👥 Usuarios</strong><br>
                    <small>Gestionar usuarios</small>
                </a>
                <a href="prestamos.php" class="btn btn-primary" style="text-align: center; padding: 20px;">
                    <strong>📝 Préstamos</strong><br>
                    <small>Gestionar préstamos</small>
                </a>
                <a href="reportes.php" class="btn btn-primary" style="text-align: center; padding: 20px;">
                    <strong>📊 Reportes</strong><br>
                    <small>Generar reportes PDF</small>
                </a>
                <a href="enviar-recordatorios.php" class="btn btn-primary" style="text-align: center; padding: 20px;">
                    <strong>📧 Recordatorios</strong><br>
                    <small>Enviar correos recordatorios</small>
                </a>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="cards-grid">
            <div class="card">
                <h3>📖 Total Libros</h3>
                <div class="number"><?php echo $totalLibros; ?></div>
            </div>
            <div class="card">
                <h3>👥 Total Usuarios</h3>
                <div class="number"><?php echo $totalUsuarios; ?></div>
            </div>
            <div class="card">
                <h3>📝 Total Préstamos</h3>
                <div class="number"><?php echo $totalPrestamos; ?></div>
            </div>
            <div class="card">
                <h3>✅ Préstamos Activos</h3>
                <div class="number"><?php echo $prestamosActivos; ?></div>
            </div>
            <div class="card">
                <h3>⚠️ Préstamos Vencidos</h3>
                <div class="number" style="color: #dc3545;"><?php echo $prestamosVencidos; ?></div>
            </div>
            <div class="card">
                <h3>✍️ Total Autores</h3>
                <div class="number"><?php echo $totalAutores; ?></div>
            </div>
        </div>

        <!-- Gráficas -->
        <div class="table-container" style="margin-top: 20px;">
            <h2 style="margin-bottom: 20px;">Gráficas de Uso</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px;">
                <div>
                    <canvas id="prestamosChart"></canvas>
                </div>
                <div>
                    <canvas id="estadoLibrosChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Préstamos Recientes -->
        <div class="table-container" style="margin-top: 20px;">
            <h2 style="margin-bottom: 20px;">Préstamos Activos Recientes</h2>
            <table>
                <thead>
                    <tr>
                        <th>Libro</th>
                        <th>Usuario</th>
                        <th>Fecha Préstamo</th>
                        <th>Fecha Devolución</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $prestamosActivosList = $prestamoModel->getActivos();
                    if (empty($prestamosActivosList)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #666;">No hay préstamos activos</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach (array_slice($prestamosActivosList, 0, 10) as $prestamo): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($prestamo['libro_titulo']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['usuario_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_prestamo']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_devolucion_esperada']); ?></td>
                                <td>
                                    <?php 
                                    $fechaVencimiento = strtotime($prestamo['fecha_devolucion_esperada']);
                                    $hoy = strtotime('today');
                                    if ($fechaVencimiento < $hoy) {
                                        echo '<span style="color: #dc3545; font-weight: bold;">Vencido</span>';
                                    } else {
                                        echo '<span style="color: #28a745;">Activo</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        window.dashboardData = {
            prestamosActivos: <?php echo $prestamosActivos; ?>,
            totalPrestamos: <?php echo $totalPrestamos; ?>,
            prestamosVencidos: <?php echo $prestamosVencidos; ?>,
            totalLibros: <?php echo $totalLibros; ?>
        };
    </script>
    <script src="../assets/js/dashboard.js"></script>
</body>
</html>

