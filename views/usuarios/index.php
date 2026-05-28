<?php require_once __DIR__ . '/../layout/header.php'; ?>

<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php
/** 
 * @var string $search
 * @var string $rol
 * @var int    $page
 * @var int    $totalPages
 * @var int    $total
 * @var array  $usuarios
 */
?>

<h1>Lista de Usuarios</h1>

<!-- Buscador y filtros -->
<form action="index.php" method="GET" style="display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap;">
    <input type="hidden" name="controller" value="usuario">
    <input type="hidden" name="action" value="index">
    <input type="text" name="search" placeholder="Buscar por nombre o email..."
        value="<?= htmlspecialchars($search) ?>"
        style="flex:1; min-width:200px; padding:8px 14px; border:1.5px solid #e5e7eb; border-radius:6px; font-family:inherit;">
    <select name="rol" style="padding:8px 14px; border:1.5px solid #e5e7eb; border-radius:6px; font-family:inherit;">
        <option value="">Todos los roles</option>
        <option value="admin" <?= $rol === 'admin' ? 'selected' : '' ?>>Admin</option>
        <option value="user"  <?= $rol === 'user'  ? 'selected' : '' ?>>Usuario</option>
    </select>
    <button type="submit">Buscar</button>
    <?php if (!empty($search) || !empty($rol)): ?>
        <a href="index.php?controller=usuario&action=index"
           style="padding:8px 16px; background:#f3f4f6; color:#374151; border-radius:6px; font-size:.875rem; font-weight:600; display:inline-flex; align-items:center;">
            Limpiar
        </a>
    <?php endif; ?>
</form>

<!-- Tabla -->
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Activo</th>
            <th>Último Acceso</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($usuarios)): ?>
            <tr>
                <td colspan="7" style="text-align:center; padding:30px; color:#6b7280;">
                    No se encontraron usuarios
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($usuarios as $user): ?>
            <tr>
                <td data-label="ID"><?= $user['id'] ?></td>
                <td data-label="Nombre"><?= htmlspecialchars($user['nombre']) ?></td>
                <td data-label="Email"><?= htmlspecialchars($user['email']) ?></td>
                <td data-label="Rol"><?= $user['rol'] ?></td>
                <td data-label="Activo"><?= $user['activo'] ? 'Sí' : 'No' ?></td>
                <td data-label="Último Acceso"><?= $user['ultimo_acceso'] ?? 'Nunca' ?></td>
                <td data-label="Acciones">
                    <a href="index.php?controller=usuario&action=edit&id=<?= $user['id'] ?>">Editar</a>
                    <a href="index.php?controller=usuario&action=delete&id=<?= $user['id'] ?>"
                       onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<!-- Paginación -->
<?php if ($totalPages > 1): ?>
<div style="display:flex; justify-content:center; align-items:center; gap:6px; margin-top:24px; flex-wrap:wrap;">
    <?php if ($page > 1): ?>
        <a href="index.php?controller=usuario&action=index&page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&rol=<?= urlencode($rol) ?>"
           style="padding:7px 14px; border:1.5px solid #e5e7eb; border-radius:6px; font-size:.875rem; font-weight:500; color:#374151;">
            ← Anterior
        </a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="index.php?controller=usuario&action=index&page=<?= $i ?>&search=<?= urlencode($search) ?>&rol=<?= urlencode($rol) ?>"
           style="padding:7px 12px; border-radius:6px; font-size:.875rem; font-weight:600;
                  <?= $i === $page
                      ? 'background:#1e4d96; color:#fff; border:1.5px solid #1e4d96;'
                      : 'border:1.5px solid #e5e7eb; color:#374151;' ?>">
            <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
        <a href="index.php?controller=usuario&action=index&page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&rol=<?= urlencode($rol) ?>"
           style="padding:7px 14px; border:1.5px solid #e5e7eb; border-radius:6px; font-size:.875rem; font-weight:500; color:#374151;">
            Siguiente →
        </a>
    <?php endif; ?>
</div>
<p style="text-align:center; margin-top:12px; font-size:.825rem; color:#6b7280;">
    Página <?= $page ?> de <?= $totalPages ?> — <?= $total ?> usuarios en total
</p>
<?php endif; ?>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>