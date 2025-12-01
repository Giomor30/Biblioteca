<?php
require_once __DIR__ . '/../config/auth.php';
verificarAutenticacion();

require_once __DIR__ . '/../models/Libro.php';
require_once __DIR__ . '/../models/Autor.php';
require_once __DIR__ . '/../models/Prestamo.php';

$libroModel = new Libro();
$autorModel = new Autor();
$prestamoModel = new Prestamo();

$libros = $libroModel->getDisponibles();
$usuarioActual = getUsuarioActual();

$mensaje = '';
$tipoMensaje = '';

// Procesar solicitud de préstamo (solo para Lectores)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['solicitar_prestamo']) && $usuarioActual['rol'] === 'Lector') {
    $libro_id = $_POST['libro_id'] ?? null;
    
    if ($libro_id) {
        $libro = $libroModel->getById($libro_id);
        
        if ($libro && $libro['ejemplares_disponibles'] > 0) {
            // Crear préstamo con estado "Solicitado" (el bibliotecario lo aprobará)
            $data = [
                'libro_id' => $libro_id,
                'usuario_id' => $usuarioActual['id'],
                'bibliotecario_id' => null, // Se asignará cuando el bibliotecario apruebe
                'fecha_prestamo' => date('Y-m-d'),
                'fecha_devolucion_esperada' => date('Y-m-d', strtotime('+15 days')), // 15 días por defecto
                'estado' => 'Solicitado',
                'observaciones' => 'Solicitud realizada por el usuario desde el catálogo'
            ];
            
            if ($prestamoModel->createSolicitud($data)) {
                $mensaje = 'Solicitud de préstamo enviada. El bibliotecario la revisará pronto.';
                $tipoMensaje = 'success';
            } else {
                $mensaje = 'Error al solicitar el préstamo';
                $tipoMensaje = 'error';
            }
        } else {
            $mensaje = 'El libro no está disponible';
            $tipoMensaje = 'error';
        }
    }
}

$busqueda = $_GET['busqueda'] ?? '';
$categoria = $_GET['categoria'] ?? '';

if ($busqueda || $categoria) {
    $libros = array_filter($libros, function($libro) use ($busqueda, $categoria) {
        $coincideBusqueda = empty($busqueda) || 
            stripos($libro['titulo'], $busqueda) !== false || 
            stripos($libro['autor_nombre'] . ' ' . ($libro['autor_apellido'] ?? ''), $busqueda) !== false;
        $coincideCategoria = empty($categoria) || $libro['categoria'] == $categoria;
        return $coincideBusqueda && $coincideCategoria;
    });
}

$categorias = array_unique(array_column($libroModel->getAll(), 'categoria'));
$categorias = array_filter($categorias);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Libros - Sistema de Biblioteca</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Catálogo de Libros</h1>
            <div class="user-info">
                <span>Usuario: <strong><?php echo htmlspecialchars($usuarioActual['nombre']); ?></strong></span>
                <span>(<?php echo htmlspecialchars($usuarioActual['rol']); ?>)</span>
                <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
                <a href="mis-prestamos.php" class="btn btn-primary">Mis Préstamos</a>
                <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>

        <?php if ($mensaje): ?>
            <div class="alert alert-<?php echo $tipoMensaje; ?>" style="margin-bottom: 20px;">
                <?php echo htmlspecialchars($mensaje); ?>
            </div>
        <?php endif; ?>

        <!-- Búsqueda y Filtros -->
        <div class="table-container" style="margin-bottom: 20px;">
            <form method="GET" action="" style="display: grid; grid-template-columns: 2fr 1fr auto; gap: 15px; align-items: end;">
                <div class="form-group">
                    <label for="busqueda">Buscar libro o autor:</label>
                    <input type="text" id="busqueda" name="busqueda" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Título, autor...">
                </div>
                <div class="form-group">
                    <label for="categoria">Categoría:</label>
                    <select id="categoria" name="categoria">
                        <option value="">Todas</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $categoria == $cat ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">Buscar</button>
                    <a href="catalogo.php" class="btn btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        <!-- Catálogo de Libros -->
        <div class="table-container">
            <h2>Libros Disponibles (<?php echo count($libros); ?>)</h2>
            
            <?php if (empty($libros)): ?>
                <div style="text-align: center; padding: 40px; color: #666;">
                    <p>No se encontraron libros disponibles</p>
                </div>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-top: 20px;">
                    <?php foreach ($libros as $libro): ?>
                        <div class="libro-card" style="background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; transition: transform 0.3s;">
                            <div style="height: 300px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">
                                <?php if ($libro['imagen_url']): ?>
                                    <img src="../<?php echo htmlspecialchars($libro['imagen_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($libro['titulo']); ?>" 
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <div style="text-align: center; color: white; padding: 20px;">
                                        <div style="font-size: 60px; margin-bottom: 10px;">📚</div>
                                        <div style="font-size: 0.9em; opacity: 0.9;">Sin portada</div>
                                    </div>
                                <?php endif; ?>
                                <div style="position: absolute; top: 10px; right: 10px; background: rgba(40, 167, 69, 0.9); color: white; padding: 5px 10px; border-radius: 15px; font-size: 0.8em; font-weight: bold;">
                                    ✅ Disponible
                                </div>
                            </div>
                            
                            <div style="padding: 20px;">
                                <h3 style="margin: 0 0 10px 0; font-size: 1.2em; color: #333; line-height: 1.4;">
                                    <?php echo htmlspecialchars($libro['titulo']); ?>
                                </h3>
                                
                                <p style="margin: 0 0 10px 0; color: #666; font-size: 0.9em;">
                                    <strong>Autor:</strong> <?php echo htmlspecialchars($libro['autor_nombre'] . ' ' . ($libro['autor_apellido'] ?? '')); ?>
                                </p>
                                
                                <?php if ($libro['editorial']): ?>
                                    <p style="margin: 0 0 10px 0; color: #666; font-size: 0.85em;">
                                        <strong>Editorial:</strong> <?php echo htmlspecialchars($libro['editorial']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if ($libro['año_publicacion']): ?>
                                    <p style="margin: 0 0 10px 0; color: #666; font-size: 0.85em;">
                                        <strong>Año:</strong> <?php echo htmlspecialchars($libro['año_publicacion']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if ($libro['categoria']): ?>
                                    <p style="margin: 0 0 10px 0; color: #666; font-size: 0.85em;">
                                        <strong>Categoría:</strong> <?php echo htmlspecialchars($libro['categoria']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <div>
                                            <span style="font-size: 0.9em; color: #666;">Disponibles: </span>
                                            <strong style="color: #667eea;"><?php echo $libro['ejemplares_disponibles']; ?>/<?php echo $libro['ejemplares_totales']; ?></strong>
                                        </div>
                                        <?php if ($usuarioActual['rol'] === 'Lector'): ?>
                                            <?php if ($libro['ejemplares_disponibles'] > 0): ?>
                                                <form method="POST" action="" style="display: inline;">
                                                    <input type="hidden" name="libro_id" value="<?php echo $libro['id']; ?>">
                                                    <button type="submit" name="solicitar_prestamo" class="btn btn-primary" style="padding: 5px 12px; font-size: 0.85em;">Solicitar Préstamo</button>
                                                </form>
                                            <?php else: ?>
                                                <span style="font-size: 0.85em; color: #dc3545;">No disponible</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <a href="prestamos.php?nuevo=<?php echo $libro['id']; ?>" class="btn btn-primary" style="padding: 5px 12px; font-size: 0.85em;">Prestar</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

