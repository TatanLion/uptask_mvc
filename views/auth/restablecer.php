<div class="contenedor restablecer">
    <?php include_once __DIR__ . '/../templates/nombre-sitio.php'; ?>
    <div class="contenedor-sm">
        <p class="descripcion-pagina">Coloca tu nueva contraseña</p>
        <form class="formulario" method="POST">
            
            <?php include_once __DIR__ . '/../templates/alertas.php'; ?>

            <?php if($showInput) : ?>

            <div class="campo">
                <label for="password">Contraseña:</label>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    placeholder="Tu Contraseña"
                >
            </div>

            <input type="submit" value="Guardar contraseña" class="boton">

            <?php endif; ?>

            <div class="acciones">
                <a href="/">¿Ya tienes una cuenta? Inicia Sesión</a>
                <a href="/olvide">¿Olvidaste tu contraseña?</a>
            </div>

        </form>
    </div>
</div>