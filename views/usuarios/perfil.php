<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php /** @var array $usuario */ ?>
<div class="form-container">
    <h2>Mi Perfil</h2>
    <form action="index.php?controller=usuario&action=updatePerfil" method="POST">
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
            <input type="text" value="<?= $usuario['rol'] ?>" disabled>
        </div>
        <div class="form-group">
            <label>Miembro desde:</label>
            <input type="text" value="<?= $usuario['created_at'] ?>" disabled>
        </div>
        <button type="submit">Actualizar Perfil</button>
    </form>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>