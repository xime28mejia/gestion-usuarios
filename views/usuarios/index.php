<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php /** @var array $usuarios */ ?>
<h1>Lista de Usuarios</h1>
<table class="table">
    <thead>
        <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Activo</th><th>Último Acceso</th><th>Acciones</th></tr>
    </thead>
    <tbody>
        <?php foreach ($usuarios as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['nombre']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= $user['rol'] ?></td>
            <td><?= $user['activo'] ? 'Sí' : 'No' ?></td>
            <td><?= $user['ultimo_acceso'] ?? 'Nunca' ?></td>
            <td>
                <a href="index.php?controller=usuario&action=edit&id=<?= $user['id'] ?>">Editar</a>
                <a href="index.php?controller=usuario&action=delete&id=<?= $user['id'] ?>" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>