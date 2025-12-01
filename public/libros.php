<?php
/**
 * Gestión de Libros
 */
require_once __DIR__ . '/../config/auth.php';
verificarAutenticacion();
verificarRol(['Administrador', 'Bibliotecario']);

require_once __DIR__ . '/../models/Libro.php';
require_once __DIR__ . '/../models/Autor.php';

$libroModel = new Libro();
$autorModel = new Autor();

$mensaje = '';
$tipoMensaje = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['crear'])) {
        $data = [
            'titulo' => $_POST['titulo'],
            'isbn' => $_POST['isbn'] ?? null,
            'autor_id' => $_POST['autor_id'],
            'editorial' => $_POST['editorial'] ?? null,
            'año_publicacion' => $_POST['año_publicacion'] ?? null,
            'categoria' => $_POST['categoria'] ?? null,
            'descripcion' => $_POST['descripcion'] ?? null,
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
        $data = [
            'titulo' => $_POST['titulo'],
            'isbn' => $_POST['isbn'] ?? null,
            'autor_id' => $_POST['autor_id'],
            'editorial' => $_POST['editorial'] ?? null,
            'año_publicacion' => $_POST['año_publicacion'] ?? null,
            'categoria' => $_POST['categoria'] ?? null,
            'descripcion' => $_POST['descripcion'] ?? null,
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
            <form method="POST" action="">
                <?php if ($libroEditar): ?>
                    <input type="hidden" name="id" value="<?php echo $libroEditar['id']; ?>">
                <?php endif; ?>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                    <div class="form-group">
                        <label for="titulo">Título *:</label>
                        <input type="text" id="titulo" name="titulo" value="<?php echo $libroEditar ? htmlspecialchars($libroEditar['titulo']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="isbn">ISBN:</label>
                        <input type="text" id="isbn" name="isbn" value="<?php echo $libroEditar ? htmlspecialchars($libroEditar['isbn']) : ''; ?>">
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

                <button type="submit" name="<?php echo $libroEditar ? 'editar' : 'crear'; ?>" class="btn btn-primary">
                    <?php echo $libroEditar ? 'Actualizar Libro' : 'Crear Libro'; ?>
                </button>
                <?php if ($libroEditar): ?>
                    <a href="libros.php" class="btn btn-secondary">Cancelar</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Lista de Libros -->
        <div class="table-container">
            <h2>Lista de Libros (<?php echo count($libros); ?>)</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>ISBN</th>
                        <th>Editorial</th>
                        <th>Año</th>
                        <th>Disponibles</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($libros)): ?>
                        <tr>
                            <td colspan="9" style="text-align: center; color: #666;">No hay libros registrados</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($libros as $libro): ?>
                            <tr>
                                <td><?php echo $libro['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($libro['titulo']); ?></strong></td>
                                <td><?php echo htmlspecialchars($libro['autor_nombre'] . ' ' . ($libro['autor_apellido'] ?? '')); ?></td>
                                <td><?php echo htmlspecialchars($libro['isbn'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($libro['editorial'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($libro['año_publicacion'] ?? '-'); ?></td>
                                <td><?php echo $libro['ejemplares_disponibles']; ?> / <?php echo $libro['ejemplares_totales']; ?></td>
                                <td>
                                    <?php
                                    $estadoColor = [
                                        'Disponible' => '#28a745',
                                        'Prestado' => '#ffc107',
                                        'Mantenimiento' => '#17a2b8',
                                        'Perdido' => '#dc3545'
                                    ];
                                    $color = $estadoColor[$libro['estado']] ?? '#666';
                                    ?>
                                    <span style="color: <?php echo $color; ?>; font-weight: bold;"><?php echo htmlspecialchars($libro['estado']); ?></span>
                                </td>
                                <td>
                                    <a href="?editar=<?php echo $libro['id']; ?>" class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.9em;">Editar</a>
                                    <a href="?eliminar=<?php echo $libro['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.9em;" onclick="return confirm('¿Estás seguro de eliminar este libro?');">Eliminar</a>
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

