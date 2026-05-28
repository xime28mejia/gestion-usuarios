<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php /** @var array $usuario */ ?>
<div class="form-container">
    <h2>Editar Usuario</h2>
    <form action="index.php?controller=usuario&action=update&id=<?= $usuario['id'] ?>" method="POST">
        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>
        </div>
        <div class="form-group">
            <label>Rol:</label>
            <select name="rol">
                <option value="user" <?= $usuario['rol'] == 'user' ? 'selected' : '' ?>>Usuario</option>
                <option value="admin" <?= $usuario['rol'] == 'admin' ? 'selected' : '' ?>>Administrador</option>
            </select>
        </div>
        <div class="form-group">
            <label><input type="checkbox" name="activo" value="1" <?= $usuario['activo'] ? 'checked' : '' ?>> Activo</label>
        </div>
        <button type="submit">Actualizar</button>
    </form>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>