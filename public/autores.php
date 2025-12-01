<?php
/**
 * Gestión de Autores
 */
require_once __DIR__ . '/../config/auth.php';
verificarAutenticacion();
verificarRol(['Administrador', 'Bibliotecario']);

require_once __DIR__ . '/../models/Autor.php';

$autorModel = new Autor();

$mensaje = '';
$tipoMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['crear'])) {
        $data = [
            'nombre' => $_POST['nombre'],
            'apellido' => $_POST['apellido'] ?? null,
            'nacionalidad' => $_POST['nacionalidad'] ?? null,
            'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? null,
            'biografia' => $_POST['biografia'] ?? null
        ];
        
        if ($autorModel->create($data)) {
            $mensaje = 'Autor creado exitosamente';
            $tipoMensaje = 'success';
        } else {
            $mensaje = 'Error al crear el autor';
            $tipoMensaje = 'error';
        }
    } elseif (isset($_POST['editar'])) {
        $id = $_POST['id'];
        $data = [
            'nombre' => $_POST['nombre'],
            'apellido' => $_POST['apellido'] ?? null,
            'nacionalidad' => $_POST['nacionalidad'] ?? null,
            'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? null,
            'biografia' => $_POST['biografia'] ?? null
        ];
        
        if ($autorModel->update($id, $data)) {
            $mensaje = 'Autor actualizado exitosamente';
            $tipoMensaje = 'success';
        } else {
            $mensaje = 'Error al actualizar el autor';
            $tipoMensaje = 'error';
        }
    }
}

if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    if ($autorModel->delete($id)) {
        $mensaje = 'Autor eliminado exitosamente';
        $tipoMensaje = 'success';
    } else {
        $mensaje = 'Error al eliminar el autor';
        $tipoMensaje = 'error';
    }
}

$autores = $autorModel->getAll();
$autorEditar = null;

if (isset($_GET['editar'])) {
    $autorEditar = $autorModel->getById($_GET['editar']);
}

$usuarioActual = getUsuarioActual();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Autores - Sistema de Biblioteca</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✍️ Gestión de Autores</h1>
            <div class="user-info">
                <span>Usuario: <strong><?php echo htmlspecialchars($usuarioActual['nombre']); ?></strong></span>
                <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
                <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>

        <?php if ($mensaje): ?>
            <div class="alert alert-<?php echo $tipoMensaje; ?>"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>

        <!-- Formulario -->
        <div class="table-container" style="margin-bottom: 20px;">
            <h2><?php echo $autorEditar ? 'Editar Autor' : 'Nuevo Autor'; ?></h2>
            <form method="POST" action="">
                <?php if ($autorEditar): ?>
                    <input type="hidden" name="id" value="<?php echo $autorEditar['id']; ?>">
                <?php endif; ?>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                    <div class="form-group">
                        <label for="nombre">Nombre *:</label>
                        <input type="text" id="nombre" name="nombre" value="<?php echo $autorEditar ? htmlspecialchars($autorEditar['nombre']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="apellido">Apellido:</label>
                        <input type="text" id="apellido" name="apellido" value="<?php echo $autorEditar ? htmlspecialchars($autorEditar['apellido']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="nacionalidad">Nacionalidad:</label>
                        <input type="text" id="nacionalidad" name="nacionalidad" value="<?php echo $autorEditar ? htmlspecialchars($autorEditar['nacionalidad']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo $autorEditar ? htmlspecialchars($autorEditar['fecha_nacimiento']) : ''; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="biografia">Biografía:</label>
                    <textarea id="biografia" name="biografia" rows="4"><?php echo $autorEditar ? htmlspecialchars($autorEditar['biografia']) : ''; ?></textarea>
                </div>

                <button type="submit" name="<?php echo $autorEditar ? 'editar' : 'crear'; ?>" class="btn btn-primary">
                    <?php echo $autorEditar ? 'Actualizar Autor' : 'Crear Autor'; ?>
                </button>
                <?php if ($autorEditar): ?>
                    <a href="autores.php" class="btn btn-secondary">Cancelar</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Lista de Autores -->
        <div class="table-container">
            <h2>Lista de Autores (<?php echo count($autores); ?>)</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Nacionalidad</th>
                        <th>Fecha Nacimiento</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($autores)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #666;">No hay autores registrados</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($autores as $autor): ?>
                            <tr>
                                <td><?php echo $autor['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($autor['nombre']); ?></strong></td>
                                <td><?php echo htmlspecialchars($autor['apellido'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($autor['nacionalidad'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($autor['fecha_nacimiento'] ?? '-'); ?></td>
                                <td>
                                    <a href="?editar=<?php echo $autor['id']; ?>" class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.9em;">Editar</a>
                                    <a href="?eliminar=<?php echo $autor['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.9em;" onclick="return confirm('¿Estás seguro de eliminar este autor?');">Eliminar</a>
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

