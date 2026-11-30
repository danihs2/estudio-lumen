<?php
require __DIR__ . '/../app/http.php';
$title = 'Servicios';
$services = db()->query('SELECT id, name, description FROM services WHERE active = 1 ORDER BY id')->fetchAll();
require __DIR__ . '/../app/header.php';
?>
<section class="wrap catalog">
    <p class="eyebrow">Comisiones · Estudio Lumen</p>
    <h1>Nuestros servicios</h1>
    <p class="catalog-intro">Experiencias fotográficas diseñadas con intención estética, dirección artística y entrega de archivo curado.</p>
    <?php if ($services === []): ?>
        <p class="feedback">Por el momento no hay servicios disponibles.</p>
    <?php else: ?>
        <div class="cards">
            <?php foreach ($services as $service): ?>
                <article class="card service-card">
                    <img src="/assets/sesion.jpg" alt="">
                    <div class="card-content">
                        <h2><?= e($service['name']) ?></h2>
                        <p><?= e($service['description']) ?></p>
                    </div>
                    <?php if (($_SESSION['user']['role'] ?? null) !== 'estudio'): ?>
                        <div class="card-actions">
                            <a class="button" href="/solicitud.php?servicio=<?= (int) $service['id'] ?>"
                               aria-label="Solicitar <?= e($service['name']) ?>">Solicitar <span aria-hidden="true">→</span></a>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<section class="collection process">
    <div class="wrap">
        <p class="eyebrow">Metodología de trabajo</p>
        <h2>Cómo construimos cada pieza</h2>
        <div class="cards">
            <article><h3>Diálogo y curaduría</h3><p>Definimos la intención, la luz y el formato de la sesión.</p></article>
            <article><h3>Sesión de captura</h3><p>Trabajamos a un ritmo que deja espacio a la espontaneidad.</p></article>
            <article><h3>Archivo y entrega</h3><p>Preparamos las fotografías seleccionadas para su entrega digital.</p></article>
        </div>
    </div>
</section>
<section class="wrap commission">
    <div class="callout dark">
        <div><h2>¿Buscas una propuesta personalizada?</h2><p>Cuéntanos qué tienes en mente para tu próxima comisión.</p></div>
        <a class="button" href="mailto:hola@estudiolumen.mx">Escribir al atelier</a>
    </div>
</section>
<?php require __DIR__ . '/../app/footer.php'; ?>
