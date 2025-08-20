<aside class="sidebar">

    <div class="contenedor-sidebar">
        <h2>UpTask</h2>
        <div class="cerrar-menu">
            <img src="build/img/close-icon.svg" alt="Cerrar Mobile" id="cerrar-menu">
        </div>
    </div>

    <nav class="sidebar-nav">
        <a
            class="<?php echo $title === 'Proyectos' ? 'activo' : ''; ?>"
            href="/dashboard">
            Proyectos
        </a>
        <a
            class="<?php echo $title === 'Crear Proyecto' ? 'activo' : ''; ?>"
            href="/crear-proyecto">
            Crear Proyecto
        </a>
        <a
            class="<?php echo $title === 'Perfil' ? 'activo' : ''; ?>"
            href="/perfil">
            Perfíl
        </a>
    </nav>

    <div class="cerrar-sesion-mobile">
        <a href="/logout" class="cerrar-sesion">Cerrar Sesión</a>
    </div>

</aside>