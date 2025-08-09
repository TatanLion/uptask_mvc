<?php include_once __DIR__ . '/header-dashboard.php'; ?>

<?php if (count($proyectos) === 0) : ?>
    <p class="no-proyectos">
        No hay proyectos aún
        <a href="/crear-proyecto">Crea uno</a>
    </p>
<?php else : ?>
    <ul class="listado-proyectos">
        <?php foreach ($proyectos as $proyecto): ?>
            <a href="/proyecto?id=<?php echo $proyecto->url; ?>" class="proyecto">
                <p>
                    <?php echo $proyecto->proyecto; ?>
                </p>
            </a>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php include_once __DIR__ . '/footer-dashboard.php'; ?>