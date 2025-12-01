<?php
/**
 * Gestión de Usuarios
 */
require_once __DIR__ . '/../config/auth.php';
verificarAutenticacion();
verificarRol(['Administrador', 'Bibliotecario']);

$usuarioActual = getUsuarioActual();
$esAdmin = $usuarioActual['rol'] === 'Administrador';

require_once __DIR__ . '/../models/Usuario.php';

$usuarioModel = new Usuario();

$mensaje = '';
$tipoMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['crear'])) {
        // Bibliotecarios solo pueden crear Lectores
        $rolPermitido = $esAdmin ? $_POST['rol'] : 'Lector';
        
        $data = [
            'nombre' => $_POST['nombre'],
            'email' => $_POST['email'],
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'rol' => $rolPermitido,
            'telefono' => $_POST['telefono'] ?? null,
            'direccion' => $_POST['direccion'] ?? null
        ];
        
        if ($usuarioModel->create($data)) {
            $mensaje = 'Usuario creado exitosamente';
            $tipoMensaje = 'success';
        } else {
            $mensaje = 'Error al crear el usuario';
            $tipoMensaje = 'error';
        }
    } elseif (isset($_POST['editar'])) {
        // Solo Administradores pueden editar
        if (!$esAdmin) {
            $mensaje = 'No tienes permisos para editar usuarios';
            $tipoMensaje = 'error';
        } else {
            $id = $_POST['id'];
            $data = [
                'nombre' => $_POST['nombre'],
                'email' => $_POST['email'],
                'rol' => $_POST['rol'],
                'telefono' => $_POST['telefono'] ?? null,
                'direccion' => $_POST['direccion'] ?? null,
                'activo' => $_POST['activo'] ?? 1
            ];
            
            if (!empty($_POST['password'])) {
                $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }
            
            if ($usuarioModel->update($id, $data)) {
                $mensaje = 'Usuario actualizado exitosamente';
                $tipoMensaje = 'success';
            } else {
                $mensaje = 'Error al actualizar el usuario';
                $tipoMensaje = 'error';
            }
        }
    }
}

if (isset($_GET['eliminar'])) {
    // Solo Administradores pueden eliminar/desactivar
    if (!$esAdmin) {
        $mensaje = 'No tienes permisos para desactivar usuarios';
        $tipoMensaje = 'error';
    } else {
        $id = $_GET['eliminar'];
        if ($usuarioModel->delete($id)) {
            $mensaje = 'Usuario desactivado exitosamente';
            $tipoMensaje = 'success';
        } else {
            $mensaje = 'Error al desactivar el usuario';
            $tipoMensaje = 'error';
        }
    }
}

$usuarios = $usuarioModel->getAll();
$usuarioEditar = null;

if (isset($_GET['editar'])) {
    // Solo Administradores pueden editar
    if ($esAdmin) {
        $usuarioEditar = $usuarioModel->getById($_GET['editar']);
    } else {
        $mensaje = 'No tienes permisos para editar usuarios';
        $tipoMensaje = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Sistema de Biblioteca</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👥 Gestión de Usuarios</h1>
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
        <?php if ($esAdmin || !$usuarioEditar): ?>
            <div class="table-container" style="margin-bottom: 20px;">
                <h2><?php echo $usuarioEditar ? 'Editar Usuario' : 'Nuevo Usuario'; ?></h2>
                <?php if (!$esAdmin && !$usuarioEditar): ?>
                    <p style="color: #666; margin-bottom: 15px; font-size: 0.9em;">
                        <strong>Nota:</strong> Como Bibliotecario, solo puedes crear usuarios con rol "Lector".
                    </p>
                <?php endif; ?>
                <form method="POST" action="">
                    <?php if ($usuarioEditar): ?>
                        <input type="hidden" name="id" value="<?php echo $usuarioEditar['id']; ?>">
                    <?php endif; ?>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                        <div class="form-group">
                            <label for="nombre">Nombre *:</label>
                            <input type="text" id="nombre" name="nombre" value="<?php echo $usuarioEditar ? htmlspecialchars($usuarioEditar['nombre']) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email *:</label>
                            <input type="email" id="email" name="email" value="<?php echo $usuarioEditar ? htmlspecialchars($usuarioEditar['email']) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Contraseña <?php echo $usuarioEditar ? '(dejar vacío para no cambiar)' : '*'; ?>:</label>
                            <input type="password" id="password" name="password" <?php echo $usuarioEditar ? '' : 'required'; ?>>
                        </div>

                        <div class="form-group">
                            <label for="rol">Rol *:</label>
                            <?php if ($esAdmin): ?>
                                <select id="rol" name="rol" required>
                                    <option value="Lector" <?php echo ($usuarioEditar && $usuarioEditar['rol'] == 'Lector') ? 'selected' : ''; ?>>Lector</option>
                                    <option value="Bibliotecario" <?php echo ($usuarioEditar && $usuarioEditar['rol'] == 'Bibliotecario') ? 'selected' : ''; ?>>Bibliotecario</option>
                                    <option value="Administrador" <?php echo ($usuarioEditar && $usuarioEditar['rol'] == 'Administrador') ? 'selected' : ''; ?>>Administrador</option>
                                </select>
                            <?php else: ?>
                                <input type="text" value="Lector" readonly style="background: #f0f0f0; cursor: not-allowed;">
                                <input type="hidden" name="rol" value="Lector">
                                <small style="color: #666; display: block; margin-top: 5px;">Solo puedes crear usuarios Lectores</small>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="telefono">Teléfono:</label>
                            <input type="text" id="telefono" name="telefono" value="<?php echo $usuarioEditar ? htmlspecialchars($usuarioEditar['telefono']) : ''; ?>">
                        </div>

                        <?php if ($usuarioEditar && $esAdmin): ?>
                        <div class="form-group">
                            <label for="activo">Estado:</label>
                            <select id="activo" name="activo">
                                <option value="1" <?php echo ($usuarioEditar['activo'] == 1) ? 'selected' : ''; ?>>Activo</option>
                                <option value="0" <?php echo ($usuarioEditar['activo'] == 0) ? 'selected' : ''; ?>>Inactivo</option>
                            </select>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="direccion">Dirección:</label>
                        <textarea id="direccion" name="direccion" rows="2"><?php echo $usuarioEditar ? htmlspecialchars($usuarioEditar['direccion']) : ''; ?></textarea>
                    </div>

                    <button type="submit" name="<?php echo $usuarioEditar ? 'editar' : 'crear'; ?>" class="btn btn-primary">
                        <?php echo $usuarioEditar ? 'Actualizar Usuario' : 'Crear Usuario'; ?>
                    </button>
                    <?php if ($usuarioEditar): ?>
                        <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
                    <?php endif; ?>
                </form>
            </div>
        <?php endif; ?>

        <!-- Lista de Usuarios -->
        <div class="table-container">
            <h2>Lista de Usuarios (<?php echo count($usuarios); ?>)</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($usuarios)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: #666;">No hay usuarios registrados</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td><?php echo $usuario['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($usuario['nombre']); ?></strong></td>
                                <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                <td>
                                    <?php
                                    $rolColor = [
                                        'Administrador' => '#dc3545',
                                        'Bibliotecario' => '#17a2b8',
                                        'Lector' => '#28a745'
                                    ];
                                    $color = $rolColor[$usuario['rol']] ?? '#666';
                                    ?>
                                    <span style="color: <?php echo $color; ?>; font-weight: bold;"><?php echo htmlspecialchars($usuario['rol']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($usuario['telefono'] ?? '-'); ?></td>
                                <td>
                                    <?php if ($usuario['activo'] == 1): ?>
                                        <span style="color: #28a745; font-weight: bold;">Activo</span>
                                    <?php else: ?>
                                        <span style="color: #dc3545; font-weight: bold;">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($esAdmin): ?>
                                        <a href="?editar=<?php echo $usuario['id']; ?>" class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.9em;">Editar</a>
                                        <a href="?eliminar=<?php echo $usuario['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.9em;" onclick="return confirm('¿Estás seguro de desactivar este usuario?');">Desactivar</a>
                                    <?php else: ?>
                                        <span style="color: #666; font-size: 0.85em;">Solo lectura</span>
                                    <?php endif; ?>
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

