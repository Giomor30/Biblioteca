<?php
/**
 * Gestión de Préstamos
 */
require_once __DIR__ . '/../config/auth.php';
verificarAutenticacion();
verificarRol(['Administrador', 'Bibliotecario']);

require_once __DIR__ . '/../models/Prestamo.php';
require_once __DIR__ . '/../models/Libro.php';
require_once __DIR__ . '/../models/Usuario.php';

$prestamoModel = new Prestamo();
$libroModel = new Libro();
$usuarioModel = new Usuario();

$mensaje = '';
$tipoMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['crear'])) {
        $data = [
            'libro_id' => $_POST['libro_id'],
            'usuario_id' => $_POST['usuario_id'],
            'bibliotecario_id' => getUsuarioActual()['id'],
            'fecha_prestamo' => $_POST['fecha_prestamo'],
            'fecha_devolucion_esperada' => $_POST['fecha_devolucion_esperada'],
            'observaciones' => $_POST['observaciones'] ?? null
        ];
        
        if ($prestamoModel->create($data)) {
            $mensaje = 'Préstamo creado exitosamente';
            $tipoMensaje = 'success';
        } else {
            $mensaje = 'Error al crear el préstamo';
            $tipoMensaje = 'error';
        }
    } elseif (isset($_POST['aprobar_solicitud'])) {
        $id = $_POST['id'];
        if ($prestamoModel->aprobarSolicitud($id, getUsuarioActual()['id'])) {
            $mensaje = 'Solicitud aprobada exitosamente';
            $tipoMensaje = 'success';
        } else {
            $mensaje = 'Error al aprobar la solicitud';
            $tipoMensaje = 'error';
        }
    } elseif (isset($_POST['rechazar_solicitud'])) {
        $id = $_POST['id'];
        $observaciones = $_POST['observaciones_rechazo'] ?? null;
        if ($prestamoModel->rechazarSolicitud($id, $observaciones)) {
            $mensaje = 'Solicitud rechazada';
            $tipoMensaje = 'success';
        } else {
            $mensaje = 'Error al rechazar la solicitud';
            $tipoMensaje = 'error';
        }
    } elseif (isset($_POST['devolver'])) {
        $id = $_POST['id'];
        $observaciones = $_POST['observaciones_devolucion'] ?? null;
        
        if ($prestamoModel->devolver($id, $observaciones)) {
            $mensaje = 'Préstamo devuelto exitosamente';
            $tipoMensaje = 'success';
        } else {
            $mensaje = 'Error al devolver el préstamo';
            $tipoMensaje = 'error';
        }
    }
}

$prestamos = $prestamoModel->getAll();
$prestamosActivos = $prestamoModel->getActivos();
$solicitudesPendientes = $prestamoModel->getSolicitados();
$librosDisponibles = $libroModel->getDisponibles();
$usuarios = $usuarioModel->getAll();
$usuarioActual = getUsuarioActual();

// Calcular días de préstamo por defecto (15 días)
$fechaPrestamo = date('Y-m-d');
$fechaDevolucion = date('Y-m-d', strtotime('+15 days'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Préstamos - Sistema de Biblioteca</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 Gestión de Préstamos</h1>
            <div class="user-info">
                <span>Usuario: <strong><?php echo htmlspecialchars($usuarioActual['nombre']); ?></strong></span>
                <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
                <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>

        <?php if ($mensaje): ?>
            <div class="alert alert-<?php echo $tipoMensaje; ?>"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>

        <!-- Solicitudes Pendientes -->
        <?php if (!empty($solicitudesPendientes)): ?>
            <div class="table-container" style="margin-bottom: 20px; border-left: 4px solid #ffc107;">
                <h2>⏳ Solicitudes Pendientes (<?php echo count($solicitudesPendientes); ?>)</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Libro</th>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Fecha Solicitud</th>
                            <th>Devolución Esperada</th>
                            <th>Observaciones</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($solicitudesPendientes as $solicitud): ?>
                            <tr>
                                <td><?php echo $solicitud['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($solicitud['libro_titulo']); ?></strong></td>
                                <td><?php echo htmlspecialchars($solicitud['usuario_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($solicitud['usuario_email']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($solicitud['fecha_prestamo'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($solicitud['fecha_devolucion_esperada'])); ?></td>
                                <td style="max-width: 200px; font-size: 0.85em; color: #666;">
                                    <?php echo htmlspecialchars($solicitud['observaciones'] ?? '-'); ?>
                                </td>
                                <td>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="id" value="<?php echo $solicitud['id']; ?>">
                                        <button type="submit" name="aprobar_solicitud" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.85em;">✅ Aprobar</button>
                                    </form>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="id" value="<?php echo $solicitud['id']; ?>">
                                        <input type="text" name="observaciones_rechazo" placeholder="Motivo del rechazo" style="padding: 3px; font-size: 0.85em; width: 150px; margin-right: 5px;">
                                        <button type="submit" name="rechazar_solicitud" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.85em;" onclick="return confirm('¿Rechazar esta solicitud?');">❌ Rechazar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <!-- Formulario de Nuevo Préstamo -->
        <div class="table-container" style="margin-bottom: 20px;">
            <h2>Nuevo Préstamo</h2>
            <form method="POST" action="">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                    <div class="form-group">
                        <label for="libro_id">Libro *:</label>
                        <select id="libro_id" name="libro_id" required>
                            <option value="">Seleccione un libro</option>
                            <?php foreach ($librosDisponibles as $libro): ?>
                                <option value="<?php echo $libro['id']; ?>">
                                    <?php echo htmlspecialchars($libro['titulo'] . ' - ' . $libro['autor_nombre'] . ' ' . ($libro['autor_apellido'] ?? '')); ?>
                                    (Disponibles: <?php echo $libro['ejemplares_disponibles']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="usuario_id">Usuario *:</label>
                        <select id="usuario_id" name="usuario_id" required>
                            <option value="">Seleccione un usuario</option>
                            <?php foreach ($usuarios as $usuario): ?>
                                <?php if ($usuario['activo'] == 1): ?>
                                    <option value="<?php echo $usuario['id']; ?>">
                                        <?php echo htmlspecialchars($usuario['nombre'] . ' (' . $usuario['email'] . ')'); ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="fecha_prestamo">Fecha de Préstamo *:</label>
                        <input type="date" id="fecha_prestamo" name="fecha_prestamo" value="<?php echo $fechaPrestamo; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="fecha_devolucion_esperada">Fecha de Devolución Esperada *:</label>
                        <input type="date" id="fecha_devolucion_esperada" name="fecha_devolucion_esperada" value="<?php echo $fechaDevolucion; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="observaciones">Observaciones:</label>
                    <textarea id="observaciones" name="observaciones" rows="2"></textarea>
                </div>

                <button type="submit" name="crear" class="btn btn-primary">Crear Préstamo</button>
            </form>
        </div>

        <!-- Préstamos Activos -->
        <div class="table-container" style="margin-bottom: 20px;">
            <h2>Préstamos Activos (<?php echo count($prestamosActivos); ?>)</h2>
            <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Libro</th>
                            <th>Usuario</th>
                            <th>Fecha Préstamo</th>
                            <th>Fecha Devolución</th>
                            <th>Observaciones</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                <tbody>
                    <?php if (empty($prestamosActivos)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; color: #666;">No hay préstamos activos</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($prestamosActivos as $prestamo): ?>
                            <tr>
                                <td><?php echo $prestamo['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($prestamo['libro_titulo']); ?></strong></td>
                                <td><?php echo htmlspecialchars($prestamo['usuario_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_prestamo']); ?></td>
                                <td>
                                    <?php
                                    $fechaVencimiento = strtotime($prestamo['fecha_devolucion_esperada']);
                                    $hoy = strtotime('today');
                                    $color = ($fechaVencimiento < $hoy) ? '#dc3545' : '#333';
                                    ?>
                                    <span style="color: <?php echo $color; ?>; font-weight: bold;">
                                        <?php echo htmlspecialchars($prestamo['fecha_devolucion_esperada']); ?>
                                    </span>
                                </td>
                                <td style="max-width: 200px; font-size: 0.85em; color: #666;">
                                    <?php echo htmlspecialchars($prestamo['observaciones'] ?? '-'); ?>
                                </td>
                                <td>
                                    <?php
                                    $fechaVencimiento = strtotime($prestamo['fecha_devolucion_esperada']);
                                    $hoy = strtotime('today');
                                    if ($fechaVencimiento < $hoy) {
                                        echo '<span style="color: #dc3545; font-weight: bold;">Vencido</span>';
                                    } else {
                                        echo '<span style="color: #28a745; font-weight: bold;">Activo</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="id" value="<?php echo $prestamo['id']; ?>">
                                        <textarea name="observaciones_devolucion" placeholder="Observaciones" rows="1" style="width: 150px; margin-right: 5px;"></textarea>
                                        <button type="submit" name="devolver" class="btn btn-success" style="padding: 5px 10px; font-size: 0.9em;">Devolver</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Historial de Préstamos -->
        <div class="table-container">
            <h2>Historial de Préstamos (<?php echo count($prestamos); ?>)</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Libro</th>
                        <th>Usuario</th>
                        <th>Fecha Préstamo</th>
                        <th>Fecha Devolución Esperada</th>
                        <th>Fecha Devolución Real</th>
                        <th>Observaciones</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($prestamos)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; color: #666;">No hay préstamos registrados</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($prestamos as $prestamo): ?>
                            <tr>
                                <td><?php echo $prestamo['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($prestamo['libro_titulo']); ?></strong></td>
                                <td><?php echo htmlspecialchars($prestamo['usuario_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_prestamo']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_devolucion_esperada']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_devolucion_real'] ?? '-'); ?></td>
                                <td style="max-width: 200px; font-size: 0.85em; color: #666;">
                                    <?php echo htmlspecialchars($prestamo['observaciones'] ?? '-'); ?>
                                </td>
                                <td>
                                    <?php
                                    $estadoColor = [
                                        'Activo' => '#28a745',
                                        'Devuelto' => '#6c757d',
                                        'Vencido' => '#dc3545',
                                        'Perdido' => '#dc3545'
                                    ];
                                    $color = $estadoColor[$prestamo['estado']] ?? '#666';
                                    ?>
                                    <span style="color: <?php echo $color; ?>; font-weight: bold;"><?php echo htmlspecialchars($prestamo['estado']); ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

