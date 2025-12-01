<?php
require_once __DIR__ . '/../config/auth.php';
verificarAutenticacion();

require_once __DIR__ . '/../models/Prestamo.php';
require_once __DIR__ . '/../models/Libro.php';

$prestamoModel = new Prestamo();
$libroModel = new Libro();
$usuarioActual = getUsuarioActual();

$prestamosUsuario = $prestamoModel->getByUsuario($usuarioActual['id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Préstamos - Sistema de Biblioteca</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 Mis Préstamos</h1>
            <div class="user-info">
                <span>Usuario: <strong><?php echo htmlspecialchars($usuarioActual['nombre']); ?></strong></span>
                <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
                <a href="catalogo.php" class="btn btn-primary">Catálogo</a>
                <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>

        <div class="table-container">
            <h2>Mis Préstamos (<?php echo count($prestamosUsuario); ?>)</h2>
            
            <?php if (empty($prestamosUsuario)): ?>
                <div style="text-align: center; padding: 40px; color: #666;">
                    <p>No tienes préstamos registrados</p>
                    <a href="catalogo.php" class="btn btn-primary" style="margin-top: 20px;">Ver Catálogo de Libros</a>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Libro</th>
                            <th>Fecha Préstamo</th>
                            <th>Fecha Devolución</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prestamosUsuario as $prestamo): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($prestamo['libro_titulo']); ?></strong></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_prestamo']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_devolucion_esperada']); ?></td>
                                <td>
                                    <?php
                                    $fechaVencimiento = strtotime($prestamo['fecha_devolucion_esperada']);
                                    $hoy = strtotime('today');
                                    if ($prestamo['estado'] == 'Devuelto') {
                                        echo '<span style="color: #28a745; font-weight: bold;">✅ Devuelto</span>';
                                    } elseif ($prestamo['estado'] == 'Vencido' || $fechaVencimiento < $hoy) {
                                        echo '<span style="color: #dc3545; font-weight: bold;">⚠️ Vencido</span>';
                                    } else {
                                        $diasRestantes = ($fechaVencimiento - $hoy) / 86400;
                                        if ($diasRestantes <= 3) {
                                            echo '<span style="color: #ffc107; font-weight: bold;">⏰ Por vencer (' . (int)$diasRestantes . ' días)</span>';
                                        } else {
                                            echo '<span style="color: #17a2b8; font-weight: bold;">📖 Activo</span>';
                                        }
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

