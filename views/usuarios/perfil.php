<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php /** @var array $usuario */ ?>
<div class="form-container">
    <h2>Mi Perfil</h2>

    <!-- Avatar -->
    <div style="text-align:center; margin-bottom:24px;">
        <?php if (!empty($usuario['avatar'])): ?>
            <img src="/gestion_usuarios/assets/uploads/<?= htmlspecialchars($usuario['avatar']) ?>"
                 alt="Avatar"
                 style="width:100px; height:100px; border-radius:50%; object-fit:cover; border:3px solid #1e4d96;">
        <?php else: ?>
            <div style="width:100px; height:100px; border-radius:50%; background:#1e4d96;
                        display:flex; align-items:center; justify-content:center;
                        margin:0 auto; font-size:2rem; color:white; font-weight:700;">
                <?= strtoupper(substr($usuario['nombre'], 0, 1)) ?>
            </div>
        <?php endif; ?>

        <!-- Formulario subir avatar -->
        <form action="index.php?controller=usuario&action=uploadAvatar" method="POST" enctype="multipart/form-data" style="margin-top:12px;">
            <input type="file" name="avatar" accept="image/*"
                   style="font-size:.8rem; color:#6b7280;">
            <button type="submit" style="margin-top:8px; padding:6px 16px; font-size:.8rem;">
                Cambiar foto
            </button>
        </form>
    </div>

    <!-- Formulario datos -->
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