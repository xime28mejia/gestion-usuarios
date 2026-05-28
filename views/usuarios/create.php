<?php require_once __DIR__ . '/../layout/header.php'; ?>
<div class="form-container">
    <h2>Crear Nuevo Usuario</h2>
    <form action="index.php?controller=usuario&action=store" method="POST">
        <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Contraseña:</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Rol:</label>
            <select name="rol">
                <option value="user">Usuario</option>
                <option value="admin">Administrador</option>
            </select>
        </div>
        <div class="form-group">
            <label><input type="checkbox" name="activo" value="1" checked> Activo</label>
        </div>
        <button type="submit">Crear</button>
    </form>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>