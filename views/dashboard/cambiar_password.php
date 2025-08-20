<?php include_once __DIR__ . '/header-dashboard.php'; ?>

<div class="contenedor-sm">
    <?php include_once __DIR__ . '/../templates/alertas.php'; ?>

     <a href="/perfil" class="enlace">Volver al Perfíl</a>

    <form method="POST" class="formulario" action="/cambiar-password">
        <div class="campo">
            <label for="nombre">Contraseña Actual</label>
            <input
                type="password"
                id="password_actual"
                name="password_actual"
                placeholder="Contraseña"
                value="">
        </div>
        <div class="campo">
            <label for="email">Nueva Contraseña</label>
            <input
                type="password"
                id="password_nuevo"
                name="password_nuevo"
                placeholder="Repetir Contraseña"
                value="">
        </div>
        <input type="submit" value="Guardar Cambios">
    </form>

</div>

<?php include_once __DIR__ . '/footer-dashboard.php'; ?>