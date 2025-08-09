<div class="contenedor login">
    <?php include_once __DIR__ . '/../templates/nombre-sitio.php'; ?>
    <div class="contenedor-sm">
        <p class="descripcion-pagina">Iniciar Sesión</p>
        <form action="/" class="formulario" method="POST">

            <?php include_once __DIR__ . '/../templates/alertas.php'; ?>

            <div class="campo">
                <label for="email">Correo: </label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    placeholder="Tu Email"
                >
            </div>

            <div class="campo">
                <label for="password">Contraseña:</label>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    placeholder="Tu Contraseña"
                >
            </div>

            <input type="submit" value="Iniciar Sesión" class="boton">

            <div class="acciones">
                <a href="/crear">¿Aún no tienes una cuenta? Obtener una</a>
                <a href="/olvide">¿Olvidaste tu contraseña?</a>
            </div>

        </form>
    </div>
</div>