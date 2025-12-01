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

$usuarioActual = getUsuarioActual();

// Estadísticas (solo para Admin y Bibliotecario)
if (in_array($usuarioActual['rol'], ['Administrador', 'Bibliotecario'])) {
    $totalLibros = count($libroModel->getAll());
    $totalPrestamos = count($prestamoModel->getAll());
    $prestamosActivos = count($prestamoModel->getActivos());
    $prestamosVencidos = count($prestamoModel->getVencidos());
    $totalUsuarios = count($usuarioModel->getAll());
    $totalAutores = count($autorModel->getAll());
} else {
    // Para lectores, solo sus propios préstamos
    $misPrestamos = $prestamoModel->getByUsuario($usuarioActual['id']);
    $misPrestamosActivos = array_filter($misPrestamos, function($p) {
        return $p['estado'] == 'Activo' || $p['estado'] == 'Solicitado';
    });
    $misPrestamosVencidos = array_filter($misPrestamos, function($p) {
        return $p['estado'] == 'Activo' && strtotime($p['fecha_devolucion_esperada']) < strtotime('today');
    });
}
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
                <?php if (in_array($usuarioActual['rol'], ['Administrador', 'Bibliotecario'])): ?>
                    <a href="libros.php" class="btn btn-primary" style="text-align: center; padding: 20px;">
                        <strong>📖 Libros</strong><br>
                        <small>Gestionar libros</small>
                    </a>
                    <a href="autores.php" class="btn btn-primary" style="text-align: center; padding: 20px;">
                        <strong>✍️ Autores</strong><br>
                        <small>Gestionar autores</small>
                    </a>
                    <?php if ($usuarioActual['rol'] === 'Administrador'): ?>
                        <a href="usuarios.php" class="btn btn-primary" style="text-align: center; padding: 20px;">
                            <strong>👥 Usuarios</strong><br>
                            <small>Gestionar usuarios</small>
                        </a>
                    <?php else: ?>
                        <a href="usuarios.php" class="btn btn-primary" style="text-align: center; padding: 20px;">
                            <strong>👥 Usuarios</strong><br>
                            <small>Registrar nuevos lectores</small>
                        </a>
                    <?php endif; ?>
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
                <?php else: ?>
                    <a href="catalogo.php" class="btn btn-primary" style="text-align: center; padding: 20px;">
                        <strong>📚 Catálogo</strong><br>
                        <small>Ver libros disponibles</small>
                    </a>
                    <a href="mis-prestamos.php" class="btn btn-primary" style="text-align: center; padding: 20px;">
                        <strong>📝 Mis Préstamos</strong><br>
                        <small>Ver mis préstamos activos</small>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Estadísticas -->
        <?php if (in_array($usuarioActual['rol'], ['Administrador', 'Bibliotecario'])): ?>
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
        <?php else: ?>
            <!-- Estadísticas para Lectores -->
            <div class="cards-grid">
                <div class="card">
                    <h3>📚 Mis Préstamos Activos</h3>
                    <div class="number"><?php echo count($misPrestamosActivos); ?></div>
                </div>
                <div class="card">
                    <h3>⚠️ Préstamos por Vencer</h3>
                    <div class="number" style="color: <?php echo count($misPrestamosVencidos) > 0 ? '#dc3545' : '#28a745'; ?>;">
                        <?php echo count($misPrestamosVencidos); ?>
                    </div>
                </div>
                <div class="card">
                    <h3>📖 Total de Préstamos</h3>
                    <div class="number"><?php echo count($misPrestamos); ?></div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Gráficas (solo para Admin y Bibliotecario) -->
        <?php if (in_array($usuarioActual['rol'], ['Administrador', 'Bibliotecario'])): ?>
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
        <?php endif; ?>

        <!-- Préstamos Recientes -->
        <?php if (in_array($usuarioActual['rol'], ['Administrador', 'Bibliotecario'])): ?>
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
        <?php else: ?>
            <!-- Mis Préstamos para Lectores -->
            <div class="table-container" style="margin-top: 20px;">
                <h2 style="margin-bottom: 20px;">Mis Préstamos</h2>
                <?php if (empty($misPrestamos)): ?>
                    <div style="text-align: center; padding: 40px; color: #666;">
                        <p>No tienes préstamos registrados</p>
                        <a href="catalogo.php" class="btn btn-primary" style="margin-top: 15px;">Ver Catálogo</a>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Libro</th>
                                <th>Fecha Préstamo</th>
                                <th>Fecha Devolución</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($misPrestamos, 0, 10) as $prestamo): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($prestamo['libro_titulo']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($prestamo['fecha_prestamo'])); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($prestamo['fecha_devolucion_esperada'])); ?></td>
                                    <td>
                                        <?php 
                                        if ($prestamo['estado'] == 'Solicitado') {
                                            echo '<span style="color: #ffc107; font-weight: bold;">⏳ Solicitado</span>';
                                        } elseif ($prestamo['estado'] == 'Activo') {
                                            $fechaVencimiento = strtotime($prestamo['fecha_devolucion_esperada']);
                                            $hoy = strtotime('today');
                                            if ($fechaVencimiento < $hoy) {
                                                echo '<span style="color: #dc3545; font-weight: bold;">⚠️ Vencido</span>';
                                            } else {
                                                echo '<span style="color: #28a745;">✅ Activo</span>';
                                            }
                                        } else {
                                            echo '<span>' . htmlspecialchars($prestamo['estado']) . '</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="mis-prestamos.php" class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.85em;">Ver Detalles</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div style="margin-top: 15px; text-align: center;">
                        <a href="mis-prestamos.php" class="btn btn-primary">Ver Todos Mis Préstamos</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if (in_array($usuarioActual['rol'], ['Administrador', 'Bibliotecario'])): ?>
        <script>
            window.dashboardData = {
                prestamosActivos: <?php echo $prestamosActivos; ?>,
                totalPrestamos: <?php echo $totalPrestamos; ?>,
                prestamosVencidos: <?php echo $prestamosVencidos; ?>,
                totalLibros: <?php echo $totalLibros; ?>
            };
        </script>
        <script src="../assets/js/dashboard.js"></script>
    <?php endif; ?>
</body>
</html>

