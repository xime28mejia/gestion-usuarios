<?php require_once __DIR__ . '/../layout/header.php'; ?>
<div class="form-container">
    <h2>Cambiar Contraseña</h2>
    <form action="index.php?controller=usuario&action=updatePassword" method="POST">
        <div class="form-group">
            <label>Contraseña Actual:</label>
            <input type="password" name="current_password" required>
        </div>
        <div class="form-group">
            <label>Nueva Contraseña (mínimo 6 caracteres):</label>
            <input type="password" name="new_password" required>
        </div>
        <div class="form-group">
            <label>Confirmar Nueva Contraseña:</label>
            <input type="password" name="confirm_password" required>
        </div>
        <button type="submit">Cambiar Contraseña</button>
    </form>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>

