<?php
/**
 * Página para enviar recordatorios de préstamos
 */
require_once __DIR__ . '/../config/auth.php';
verificarAutenticacion();
verificarRol(['Administrador', 'Bibliotecario']);

require_once __DIR__ . '/../models/Prestamo.php';
require_once __DIR__ . '/../config/mailer.php';

$prestamoModel = new Prestamo();
$mensaje = '';
$tipoMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_recordatorios'])) {
    $resultado = enviarRecordatoriosAutomaticos($prestamoModel);
    
    if ($resultado['enviados'] > 0) {
        $mensaje = "Se enviaron {$resultado['enviados']} correos exitosamente.";
        $tipoMensaje = 'success';
        if ($resultado['errores'] > 0) {
            $mensaje .= " Hubo {$resultado['errores']} errores.";
            $tipoMensaje = 'info';
        }
    } else {
        $mensaje = "No se enviaron correos. Verifica la configuración de PHPMailer.";
        $tipoMensaje = 'error';
    }
}

$prestamosVencidos = $prestamoModel->getVencidos();
$prestamosActivos = $prestamoModel->getActivos();

// Préstamos que vencen en 3 días
$prestamosPorVencer = [];
foreach ($prestamosActivos as $prestamo) {
    $fechaVencimiento = strtotime($prestamo['fecha_devolucion_esperada']);
    $hoy = strtotime('today');
    $diasRestantes = ($fechaVencimiento - $hoy) / 86400;
    
    if ($diasRestantes <= 3 && $diasRestantes >= 0) {
        $prestamosPorVencer[] = $prestamo;
    }
}

$usuarioActual = getUsuarioActual();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar Recordatorios - Sistema de Biblioteca</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📧 Enviar Recordatorios de Préstamos</h1>
            <div class="user-info">
                <span>Usuario: <strong><?php echo htmlspecialchars($usuarioActual['nombre']); ?></strong></span>
                <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
                <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>

        <?php if ($mensaje): ?>
            <div class="alert alert-<?php echo $tipoMensaje; ?>"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>

        <!-- Información -->
        <div class="table-container" style="margin-bottom: 20px;">
            <h2>Préstamos que Requieren Recordatorio</h2>
            <div class="cards-grid">
                <div class="card">
                    <h3>⚠️ Préstamos Vencidos</h3>
                    <div class="number" style="color: #dc3545;"><?php echo count($prestamosVencidos); ?></div>
                </div>
                <div class="card">
                    <h3>📅 Por Vencer (3 días)</h3>
                    <div class="number" style="color: #ffc107;"><?php echo count($prestamosPorVencer); ?></div>
                </div>
                <div class="card">
                    <h3>📧 Total a Notificar</h3>
                    <div class="number"><?php echo count($prestamosVencidos) + count($prestamosPorVencer); ?></div>
                </div>
            </div>
        </div>

        <!-- Formulario para enviar -->
        <?php if (count($prestamosVencidos) > 0 || count($prestamosPorVencer) > 0): ?>
            <div class="table-container" style="margin-bottom: 20px;">
                <h2>Enviar Recordatorios</h2>
                <p>Se enviarán correos a los usuarios con préstamos vencidos o por vencer.</p>
                <form method="POST" action="">
                    <button type="submit" name="enviar_recordatorios" class="btn btn-primary">
                        Enviar <?php echo count($prestamosVencidos) + count($prestamosPorVencer); ?> Recordatorios
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="table-container">
                <p>No hay préstamos que requieran recordatorio en este momento.</p>
            </div>
        <?php endif; ?>

        <!-- Lista de préstamos vencidos -->
        <?php if (count($prestamosVencidos) > 0): ?>
            <div class="table-container" style="margin-top: 20px;">
                <h2>Préstamos Vencidos</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Libro</th>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Fecha Devolución</th>
                            <th>Días Vencido</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prestamosVencidos as $prestamo): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($prestamo['libro_titulo']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['usuario_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['usuario_email']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_devolucion_esperada']); ?></td>
                                <td>
                                    <?php
                                    $diasVencido = (strtotime('today') - strtotime($prestamo['fecha_devolucion_esperada'])) / 86400;
                                    echo '<span style="color: #dc3545; font-weight: bold;">' . $diasVencido . ' días</span>';
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <!-- Lista de préstamos por vencer -->
        <?php if (count($prestamosPorVencer) > 0): ?>
            <div class="table-container" style="margin-top: 20px;">
                <h2>Préstamos por Vencer (Próximos 3 días)</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Libro</th>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Fecha Devolución</th>
                            <th>Días Restantes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prestamosPorVencer as $prestamo): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($prestamo['libro_titulo']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['usuario_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['usuario_email']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_devolucion_esperada']); ?></td>
                                <td>
                                    <?php
                                    $diasRestantes = (strtotime($prestamo['fecha_devolucion_esperada']) - strtotime('today')) / 86400;
                                    echo '<span style="color: #ffc107; font-weight: bold;">' . $diasRestantes . ' días</span>';
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

