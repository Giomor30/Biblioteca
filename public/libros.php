<?php
/**
 * Gestión de Libros
 */
require_once __DIR__ . '/../config/auth.php';
verificarAutenticacion();
verificarRol(['Administrador', 'Bibliotecario']);

require_once __DIR__ . '/../models/Libro.php';
require_once __DIR__ . '/../models/Autor.php';
require_once __DIR__ . '/../config/upload.php';

$libroModel = new Libro();
$autorModel = new Autor();

$mensaje = '';
$tipoMensaje = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['crear'])) {
        $imagenUrl = null;
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $imagenUrl = subirImagenLibro($_FILES['imagen']);
        }
        
        $data = [
            'titulo' => $_POST['titulo'],
            'autor_id' => $_POST['autor_id'],
            'editorial' => $_POST['editorial'] ?? null,
            'año_publicacion' => $_POST['año_publicacion'] ?? null,
            'categoria' => $_POST['categoria'] ?? null,
            'descripcion' => $_POST['descripcion'] ?? null,
            'imagen_url' => $imagenUrl,
            'ejemplares_totales' => $_POST['ejemplares_totales'] ?? 1,
            'ejemplares_disponibles' => $_POST['ejemplares_totales'] ?? 1,
            'ubicacion' => $_POST['ubicacion'] ?? null,
            'estado' => $_POST['estado'] ?? 'Disponible'
        ];
        
        if ($libroModel->create($data)) {
            $mensaje = 'Libro creado exitosamente';
            $tipoMensaje = 'success';
        } else {
            $mensaje = 'Error al crear el libro';
            $tipoMensaje = 'error';
        }
    } elseif (isset($_POST['editar'])) {
        $id = $_POST['id'];
        $libroActual = $libroModel->getById($id);
        
        $imagenUrl = $libroActual['imagen_url'] ?? null;
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            if ($imagenUrl) {
                eliminarImagenLibro($imagenUrl);
            }
            $imagenUrl = subirImagenLibro($_FILES['imagen'], $id);
        }
        
        $data = [
            'titulo' => $_POST['titulo'],
            'autor_id' => $_POST['autor_id'],
            'editorial' => $_POST['editorial'] ?? null,
            'año_publicacion' => $_POST['año_publicacion'] ?? null,
            'categoria' => $_POST['categoria'] ?? null,
            'descripcion' => $_POST['descripcion'] ?? null,
            'imagen_url' => $imagenUrl,
            'ejemplares_totales' => $_POST['ejemplares_totales'],
            'ejemplares_disponibles' => $_POST['ejemplares_disponibles'],
            'ubicacion' => $_POST['ubicacion'] ?? null,
            'estado' => $_POST['estado']
        ];
        
        if ($libroModel->update($id, $data)) {
            $mensaje = 'Libro actualizado exitosamente';
            $tipoMensaje = 'success';
        } else {
            $mensaje = 'Error al actualizar el libro';
            $tipoMensaje = 'error';
        }
    }
}

if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    if ($libroModel->delete($id)) {
        $mensaje = 'Libro eliminado exitosamente';
        $tipoMensaje = 'success';
    } else {
        $mensaje = 'Error al eliminar el libro';
        $tipoMensaje = 'error';
    }
}

$libros = $libroModel->getAll();
$autores = $autorModel->getAll();
$libroEditar = null;

if (isset($_GET['editar'])) {
    $libroEditar = $libroModel->getById($_GET['editar']);
}

$usuarioActual = getUsuarioActual();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Libros - Sistema de Biblioteca</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Gestión de Libros</h1>
            <div class="user-info">
                <span>Usuario: <strong><?php echo htmlspecialchars($usuarioActual['nombre']); ?></strong></span>
                <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
                <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>

        <?php if ($mensaje): ?>
            <div class="alert alert-<?php echo $tipoMensaje; ?>"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>

        <!-- Formulario de Crear/Editar -->
        <div class="table-container" style="margin-bottom: 20px;">
            <h2><?php echo $libroEditar ? 'Editar Libro' : 'Nuevo Libro'; ?></h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <?php if ($libroEditar): ?>
                    <input type="hidden" name="id" value="<?php echo $libroEditar['id']; ?>">
                <?php endif; ?>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                    <div class="form-group">
                        <label for="titulo">Título *:</label>
                        <input type="text" id="titulo" name="titulo" value="<?php echo $libroEditar ? htmlspecialchars($libroEditar['titulo']) : ''; ?>" required>
                    </div>


                    <div class="form-group">
                        <label for="autor_id">Autor *:</label>
                        <select id="autor_id" name="autor_id" required>
                            <option value="">Seleccione un autor</option>
                            <?php foreach ($autores as $autor): ?>
                                <option value="<?php echo $autor['id']; ?>" 
                                        <?php echo ($libroEditar && $libroEditar['autor_id'] == $autor['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($autor['nombre'] . ' ' . ($autor['apellido'] ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="editorial">Editorial:</label>
                        <input type="text" id="editorial" name="editorial" value="<?php echo $libroEditar ? htmlspecialchars($libroEditar['editorial']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="año_publicacion">Año de Publicación:</label>
                        <input type="number" id="año_publicacion" name="año_publicacion" min="1000" max="<?php echo date('Y'); ?>" value="<?php echo $libroEditar ? htmlspecialchars($libroEditar['año_publicacion']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="categoria">Categoría:</label>
                        <input type="text" id="categoria" name="categoria" value="<?php echo $libroEditar ? htmlspecialchars($libroEditar['categoria']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="ejemplares_totales">Ejemplares Totales:</label>
                        <input type="number" id="ejemplares_totales" name="ejemplares_totales" min="1" value="<?php echo $libroEditar ? $libroEditar['ejemplares_totales'] : 1; ?>" required>
                    </div>

                    <?php if ($libroEditar): ?>
                    <div class="form-group">
                        <label for="ejemplares_disponibles">Ejemplares Disponibles:</label>
                        <input type="number" id="ejemplares_disponibles" name="ejemplares_disponibles" min="0" value="<?php echo $libroEditar['ejemplares_disponibles']; ?>" required>
                    </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="ubicacion">Ubicación:</label>
                        <input type="text" id="ubicacion" name="ubicacion" value="<?php echo $libroEditar ? htmlspecialchars($libroEditar['ubicacion']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="estado">Estado:</label>
                        <select id="estado" name="estado" required>
                            <option value="Disponible" <?php echo ($libroEditar && $libroEditar['estado'] == 'Disponible') ? 'selected' : ''; ?>>Disponible</option>
                            <option value="Prestado" <?php echo ($libroEditar && $libroEditar['estado'] == 'Prestado') ? 'selected' : ''; ?>>Prestado</option>
                            <option value="Mantenimiento" <?php echo ($libroEditar && $libroEditar['estado'] == 'Mantenimiento') ? 'selected' : ''; ?>>Mantenimiento</option>
                            <option value="Perdido" <?php echo ($libroEditar && $libroEditar['estado'] == 'Perdido') ? 'selected' : ''; ?>>Perdido</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <textarea id="descripcion" name="descripcion" rows="3"><?php echo $libroEditar ? htmlspecialchars($libroEditar['descripcion']) : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="imagen">Portada del Libro:</label>
                    <input type="file" id="imagen" name="imagen" accept="image/*">
                    <?php if ($libroEditar && $libroEditar['imagen_url']): ?>
                        <div style="margin-top: 10px;">
                            <img src="../<?php echo htmlspecialchars($libroEditar['imagen_url']); ?>" alt="Portada actual" style="max-width: 200px; max-height: 300px; border: 1px solid #ddd; border-radius: 5px;">
                            <p style="font-size: 0.9em; color: #666;">Imagen actual</p>
                        </div>
                    <?php endif; ?>
                    <small style="color: #666;">Formatos permitidos: JPG, PNG, GIF, WEBP (máx. 5MB)</small>
                </div>

                <button type="submit" name="<?php echo $libroEditar ? 'editar' : 'crear'; ?>" class="btn btn-primary">
                    <?php echo $libroEditar ? 'Actualizar Libro' : 'Crear Libro'; ?>
                </button>
                <?php if ($libroEditar): ?>
                    <a href="libros.php" class="btn btn-secondary">Cancelar</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Lista de Libros en Tarjetas -->
        <div class="table-container">
            <h2>Catálogo de Libros (<?php echo count($libros); ?>)</h2>
            
            <?php if (empty($libros)): ?>
                <div style="text-align: center; padding: 40px; color: #666;">
                    <p>No hay libros registrados</p>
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
                                <div style="position: absolute; top: 10px; right: 10px; background: rgba(0,0,0,0.6); color: white; padding: 5px 10px; border-radius: 15px; font-size: 0.8em;">
                                    <?php
                                    $estadoColor = [
                                        'Disponible' => '#28a745',
                                        'Prestado' => '#ffc107',
                                        'Mantenimiento' => '#17a2b8',
                                        'Perdido' => '#dc3545'
                                    ];
                                    $color = $estadoColor[$libro['estado']] ?? '#666';
                                    ?>
                                    <span style="color: <?php echo $color; ?>; font-weight: bold;">●</span> <?php echo htmlspecialchars($libro['estado']); ?>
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
                                
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee;">
                                    <div>
                                        <span style="font-size: 0.9em; color: #666;">Disponibles: </span>
                                        <strong style="color: #667eea;"><?php echo $libro['ejemplares_disponibles']; ?>/<?php echo $libro['ejemplares_totales']; ?></strong>
                                    </div>
                                    <div style="display: flex; gap: 5px;">
                                        <a href="?editar=<?php echo $libro['id']; ?>" class="btn btn-secondary" style="padding: 5px 12px; font-size: 0.85em;">Editar</a>
                                        <a href="?eliminar=<?php echo $libro['id']; ?>" class="btn btn-danger" style="padding: 5px 12px; font-size: 0.85em;" onclick="return confirm('¿Estás seguro de eliminar este libro?');">Eliminar</a>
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

