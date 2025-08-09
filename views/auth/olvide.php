<div class="contenedor olvide">
    <?php include_once __DIR__ . '/../templates/nombre-sitio.php'; ?>
    <div class="contenedor-sm">
        <p class="descripcion-pagina">Restablece tu contraseña en UpTask</p>

        <?php include_once __DIR__ . '/../templates/alertas.php'; ?>

        <form action="/olvide" class="formulario" method="POST">
            <div class="campo">
                <label for="email">Correo: </label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    placeholder="Tu Email"
                >
            </div>

            <input type="submit" value="Enviar Instrucciones" class="boton">

            <div class="acciones">
                <a href="/">¿Ya tienes una cuenta? Inicia Sesión</a>
                <a href="/olvide">¿Olvidaste tu contraseña?</a>
            </div>

        </form>
    </div>
</div>