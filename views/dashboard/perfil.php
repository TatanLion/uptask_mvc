<?php include_once __DIR__ . '/header-dashboard.php'; ?>

<div class="contenedor-sm">
    <?php include_once __DIR__ . '/../templates/alertas.php'; ?>

    <a href="/cambiar-password" class="enlace">Cambiar Contraseña</a>

    <form method="POST" class="formulario" action="/perfil">
        <div class="campo">
            <label for="nombre">Nombre</label>
            <input
                type="text"
                id="nombre"
                name="nombre"
                placeholder="Tu nombre"
                value="<?php echo $usuario->nombre; ?>">
        </div>
        <div class="campo">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Tu email"
                value="<?php echo $usuario->email; ?>">
        </div>
        <input type="submit" value="Guardar Cambios">
    </form>

</div>

<?php include_once __DIR__ . '/footer-dashboard.php'; ?>