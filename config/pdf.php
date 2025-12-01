<?php
if (!ini_get('date.timezone')) {
    date_default_timezone_set('America/Mexico_City');
}
function cargarFPDF() {
    if (file_exists(__DIR__ . '/../libs/fpdf/fpdf.php')) {
        require_once __DIR__ . '/../libs/fpdf/fpdf.php';
        return true;
    }
    return false;
}

function utf8ToFPDF($text) {
    return iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $text);
}

function generarReporteMensualPDF($mes, $año, $prestamoModel, $libroModel, $usuarioModel) {
    if (!cargarFPDF()) {
        throw new Exception("No se pudo cargar FPDF.");
    }
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, utf8ToFPDF('REPORTE MENSUAL DE BIBLIOTECA'), 0, 1, 'C');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, utf8ToFPDF('Mes: ' . obtenerNombreMes($mes) . ' ' . $año), 0, 1, 'C');
    $pdf->Ln(10);
    $prestamos = $prestamoModel->getAll();
    $prestamosMes = array_filter($prestamos, function($p) use ($mes, $año) {
        $fecha = strtotime($p['fecha_prestamo']);
        return date('m', $fecha) == $mes && date('Y', $fecha) == $año;
    });
    
    $libros = $libroModel->getAll();
    $usuarios = $usuarioModel->getAll();
    
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, utf8ToFPDF('ESTADÍSTICAS GENERALES'), 0, 1);
    $pdf->SetFont('Arial', '', 10);
    
    $pdf->Cell(0, 8, utf8ToFPDF('Total de Libros: ' . count($libros)), 0, 1);
    $pdf->Cell(0, 8, utf8ToFPDF('Total de Usuarios: ' . count($usuarios)), 0, 1);
    $pdf->Cell(0, 8, utf8ToFPDF('Total de Préstamos del Mes: ' . count($prestamosMes)), 0, 1);
    $pdf->Ln(5);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, utf8ToFPDF('PRÉSTAMOS DEL MES'), 0, 1);
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(15, 7, 'ID', 1, 0, 'C');
    $pdf->Cell(60, 7, utf8ToFPDF('Libro'), 1, 0, 'C');
    $pdf->Cell(50, 7, utf8ToFPDF('Usuario'), 1, 0, 'C');
    $pdf->Cell(30, 7, utf8ToFPDF('Fecha Préstamo'), 1, 0, 'C');
    $pdf->Cell(30, 7, utf8ToFPDF('Estado'), 1, 1, 'C');
    
    $pdf->SetFont('Arial', '', 8);
    foreach ($prestamosMes as $prestamo) {
        $pdf->Cell(15, 6, $prestamo['id'], 1, 0, 'C');
        $pdf->Cell(60, 6, utf8ToFPDF(substr($prestamo['libro_titulo'], 0, 30)), 1, 0);
        $pdf->Cell(50, 6, utf8ToFPDF(substr($prestamo['usuario_nombre'], 0, 25)), 1, 0);
        $pdf->Cell(30, 6, $prestamo['fecha_prestamo'], 1, 0, 'C');
        $pdf->Cell(30, 6, utf8ToFPDF($prestamo['estado']), 1, 1, 'C');
    }
    
    $nombreArchivo = 'reporte_mensual_' . $mes . '_' . $año . '.pdf';
    $pdf->Output('D', $nombreArchivo);
}

function generarReportePrestamosPDF($prestamoModel) {
    if (!cargarFPDF()) {
        throw new Exception("No se pudo cargar FPDF.");
    }
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, utf8ToFPDF('REPORTE DE PRÉSTAMOS'), 0, 1, 'C');
    $pdf->Ln(10);
    
    $prestamos = $prestamoModel->getAll();
    
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(15, 7, 'ID', 1, 0, 'C');
    $pdf->Cell(60, 7, utf8ToFPDF('Libro'), 1, 0, 'C');
    $pdf->Cell(50, 7, utf8ToFPDF('Usuario'), 1, 0, 'C');
    $pdf->Cell(30, 7, utf8ToFPDF('Fecha Préstamo'), 1, 0, 'C');
    $pdf->Cell(30, 7, utf8ToFPDF('Estado'), 1, 1, 'C');
    
    $pdf->SetFont('Arial', '', 8);
    foreach ($prestamos as $prestamo) {
        $pdf->Cell(15, 6, $prestamo['id'], 1, 0, 'C');
        $pdf->Cell(60, 6, utf8ToFPDF(substr($prestamo['libro_titulo'], 0, 30)), 1, 0);
        $pdf->Cell(50, 6, utf8ToFPDF(substr($prestamo['usuario_nombre'], 0, 25)), 1, 0);
        $pdf->Cell(30, 6, $prestamo['fecha_prestamo'], 1, 0, 'C');
        $pdf->Cell(30, 6, utf8ToFPDF($prestamo['estado']), 1, 1, 'C');
    }
    
    $pdf->Output('D', 'reporte_prestamos_' . date('Y-m-d') . '.pdf');
}

function generarReporteLibrosPDF($libroModel) {
    if (!cargarFPDF()) {
        throw new Exception("No se pudo cargar FPDF.");
    }
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, utf8ToFPDF('REPORTE DE LIBROS'), 0, 1, 'C');
    $pdf->Ln(10);
    
    $libros = $libroModel->getAll();
    
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(15, 7, 'ID', 1, 0, 'C');
    $pdf->Cell(80, 7, utf8ToFPDF('Título'), 1, 0, 'C');
    $pdf->Cell(50, 7, utf8ToFPDF('Autor'), 1, 0, 'C');
    $pdf->Cell(20, 7, utf8ToFPDF('Estado'), 1, 0, 'C');
    $pdf->Cell(20, 7, utf8ToFPDF('Disponibles'), 1, 1, 'C');
    
    $pdf->SetFont('Arial', '', 8);
    foreach ($libros as $libro) {
        $pdf->Cell(15, 6, $libro['id'], 1, 0, 'C');
        $pdf->Cell(80, 6, utf8ToFPDF(substr($libro['titulo'], 0, 40)), 1, 0);
        $pdf->Cell(50, 6, utf8ToFPDF(substr($libro['autor_nombre'] . ' ' . ($libro['autor_apellido'] ?? ''), 0, 30)), 1, 0);
        $pdf->Cell(20, 6, utf8ToFPDF($libro['estado']), 1, 0, 'C');
        $pdf->Cell(20, 6, $libro['ejemplares_disponibles'] . '/' . $libro['ejemplares_totales'], 1, 1, 'C');
    }
    
    $pdf->Output('D', 'reporte_libros_' . date('Y-m-d') . '.pdf');
}

function generarReporteUsuariosPDF($usuarioModel) {
    if (!cargarFPDF()) {
        throw new Exception("No se pudo cargar FPDF.");
    }
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, utf8ToFPDF('REPORTE DE USUARIOS'), 0, 1, 'C');
    $pdf->Ln(10);
    
    $usuarios = $usuarioModel->getAll();
    
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(15, 7, 'ID', 1, 0, 'C');
    $pdf->Cell(60, 7, utf8ToFPDF('Nombre'), 1, 0, 'C');
    $pdf->Cell(70, 7, utf8ToFPDF('Email'), 1, 0, 'C');
    $pdf->Cell(40, 7, utf8ToFPDF('Rol'), 1, 1, 'C');
    
    $pdf->SetFont('Arial', '', 8);
    foreach ($usuarios as $usuario) {
        $pdf->Cell(15, 6, $usuario['id'], 1, 0, 'C');
        $pdf->Cell(60, 6, utf8ToFPDF(substr($usuario['nombre'], 0, 35)), 1, 0);
        $pdf->Cell(70, 6, substr($usuario['email'], 0, 40), 1, 0);
        $pdf->Cell(40, 6, utf8ToFPDF($usuario['rol']), 1, 1, 'C');
    }
    
    $pdf->Output('D', 'reporte_usuarios_' . date('Y-m-d') . '.pdf');
}

function obtenerNombreMes($numeroMes) {
    $meses = [
        '01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo', '04' => 'Abril',
        '05' => 'Mayo', '06' => 'Junio', '07' => 'Julio', '08' => 'Agosto',
        '09' => 'Septiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre'
    ];
    return $meses[$numeroMes] ?? $numeroMes;
}

