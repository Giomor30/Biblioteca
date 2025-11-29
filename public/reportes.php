<?php
/**
 * Página de Reportes
 * Generación de reportes en PDF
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

$usuarioActual = getUsuarioActual();

// Procesar solicitud de reporte
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generar_reporte'])) {
    $tipoReporte = $_POST['tipo_reporte'] ?? 'mensual';
    $mes = $_POST['mes'] ?? date('m');
    $año = $_POST['año'] ?? date('Y');

    // Aquí iría la lógica para generar el PDF
    // Necesitarás instalar una librería como FPDF o TCPDF
    // Ejemplo con FPDF (requiere: composer require setasign/fpdf)
    
    generarReportePDF($tipoReporte, $mes, $año, $prestamoModel, $libroModel, $usuarioModel);
    exit;
}

/**
 * Función para generar reporte PDF
 * NOTA: Requiere instalar FPDF o TCPDF
 * Comando: composer require setasign/fpdf
 */
function generarReportePDF($tipo, $mes, $año, $prestamoModel, $libroModel, $usuarioModel) {
    // TODO: Implementar generación de PDF
    // Ejemplo básico (requiere FPDF):
    /*
    require_once __DIR__ . '/../vendor/autoload.php';
    
    use FPDF\FPDF;
    
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(40, 10, 'Reporte Mensual de Biblioteca');
    $pdf->Ln(20);
    
    // Agregar datos del reporte
    $prestamos = $prestamoModel->getAll();
    // ... más código para generar el PDF
    
    $pdf->Output('D', 'reporte_biblioteca_' . $mes . '_' . $año . '.pdf');
    */
    
    // Por ahora, solo mostramos un mensaje
    echo "Generación de PDF pendiente. Instala FPDF o TCPDF para habilitar esta funcionalidad.";
}

// Obtener datos para mostrar en la página
$prestamosMensuales = $prestamoModel->getAll();
$totalLibros = count($libroModel->getAll());
$totalUsuarios = count($usuarioModel->getAll());
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - Sistema de Biblioteca</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Reportes</h1>
            <div class="user-info">
                <span>Usuario: <strong><?php echo htmlspecialchars($usuarioActual['nombre']); ?></strong></span>
                <a href="dashboard.php" class="btn btn-secondary">Volver al Dashboard</a>
            </div>
        </div>

        <!-- Formulario de Generación de Reportes -->
        <div class="table-container">
            <h2>Generar Reporte Mensual</h2>
            <form method="POST" action="">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 20px;">
                    <div class="form-group">
                        <label for="tipo_reporte">Tipo de Reporte:</label>
                        <select id="tipo_reporte" name="tipo_reporte" required>
                            <option value="mensual">Mensual</option>
                            <option value="prestamos">Préstamos</option>
                            <option value="libros">Libros</option>
                            <option value="usuarios">Usuarios</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="mes">Mes:</label>
                        <select id="mes" name="mes" required>
                            <?php for ($i = 1; $i <= 12; $i++): ?>
                                <option value="<?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>" 
                                        <?php echo $i == date('m') ? 'selected' : ''; ?>>
                                    <?php echo date('F', mktime(0, 0, 0, $i, 1)); ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="año">Año:</label>
                        <input type="number" id="año" name="año" value="<?php echo date('Y'); ?>" min="2020" max="<?php echo date('Y'); ?>" required>
                    </div>
                </div>

                <button type="submit" name="generar_reporte" class="btn btn-primary">Generar Reporte PDF</button>
            </form>
        </div>

        <!-- Resumen de Datos -->
        <div class="table-container" style="margin-top: 20px;">
            <h2>Resumen de Datos</h2>
            <div class="cards-grid">
                <div class="card">
                    <h3>Total Préstamos</h3>
                    <div class="number"><?php echo count($prestamosMensuales); ?></div>
                </div>
                <div class="card">
                    <h3>Total Libros</h3>
                    <div class="number"><?php echo $totalLibros; ?></div>
                </div>
                <div class="card">
                    <h3>Total Usuarios</h3>
                    <div class="number"><?php echo $totalUsuarios; ?></div>
                </div>
            </div>
        </div>

        <!-- Tabla de Préstamos -->
        <div class="table-container" style="margin-top: 20px;">
            <h2>Préstamos Registrados</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Libro</th>
                        <th>Usuario</th>
                        <th>Fecha Préstamo</th>
                        <th>Fecha Devolución</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($prestamosMensuales)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #666;">No hay préstamos registrados</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($prestamosMensuales as $prestamo): ?>
                            <tr>
                                <td><?php echo $prestamo['id']; ?></td>
                                <td><?php echo htmlspecialchars($prestamo['libro_titulo']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['usuario_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_prestamo']); ?></td>
                                <td><?php echo htmlspecialchars($prestamo['fecha_devolucion_esperada']); ?></td>
                                <td>
                                    <?php
                                    $estado = $prestamo['estado'];
                                    $color = $estado === 'Activo' ? '#28a745' : ($estado === 'Vencido' ? '#dc3545' : '#6c757d');
                                    echo '<span style="color: ' . $color . '; font-weight: bold;">' . htmlspecialchars($estado) . '</span>';
                                    ?>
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

