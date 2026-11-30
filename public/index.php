<?php
require __DIR__ . '/../app/http.php';
$title = 'Inicio';
require __DIR__ . '/../app/header.php';
?>
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Atelier y archivo · CDMX</p>
        <h1>La luz que revela lo invisible.<br><em>Fotografía de autor</em> y archivo visual.</h1>
        <p class="hero-copy">Capturamos la autenticidad y el tiempo a través de un lente pausado, composiciones cinematográficas y una devoción artesanal por la memoria tangible.</p>
        <div class="actions">
            <a class="button" href="/servicios.php">Ver servicios <span aria-hidden="true">→</span></a>
            <a class="button muted" href="#manifiesto">Conocer el estudio</a>
        </div>
        <dl class="studio-facts">
            <div><dt>Formato</dt><dd>35 mm y gran formato</dd></div>
            <div><dt>Base</dt><dd>Roma Norte, México</dd></div>
            <div><dt>Proceso</dt><dd>Curaduría de archivo</dd></div>
        </dl>
    </div>
</section>
<section class="wrap manifesto" id="manifiesto">
    <figure>
        <img src="/assets/manifiesto.jpg" alt="Una fotógrafa inspecciona una impresión en su estudio" loading="lazy">
        <figcaption>«El tiempo no se congela: se honra»</figcaption>
    </figure>
    <div>
        <p class="eyebrow">Sobre Estudio Lumen</p>
        <h2>Una mirada pausada en una era de consumo efímero.</h2>
        <p>En el corazón de la Ciudad de México, Estudio Lumen cultiva la fotografía como un acto deliberado de observación, respeto y preservación.</p>
        <p>Trabajamos con luz natural, emulsiones de autor y procesos híbridos. Cada comisión recibe el cuidado de una pieza destinada a trascender generaciones.</p>
        <a class="editorial-link" href="/servicios.php">Explorar el catálogo <span aria-hidden="true">↗</span></a>
    </div>
</section>
<section class="collection">
    <div class="wrap">
        <p class="eyebrow">Muestra editorial</p>
        <h2>Tres miradas, una sola vocación de permanencia.</h2>
        <div class="cards">
            <?php foreach ([
                ['retrato', 'Retrato editorial', 'Una mirada íntima en la luz del estudio.'],
                ['arquitectura', 'Arquitectura y espacio', 'La materia, el volumen y la luz.'],
                ['boda', 'Bodas y vínculos', 'La memoria de un encuentro.'],
            ] as [$image, $heading, $description]): ?>
                <article class="card">
                    <img src="/assets/<?= e($image) ?>.jpg" alt="" loading="lazy">
                    <div class="card-content"><h3><?= e($heading) ?></h3><p><?= e($description) ?></p></div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="wrap commission">
    <div class="callout">
        <div><h2>Cada imagen comienza con una conversación honesta.</h2><p>Comparte los detalles de tu proyecto o celebración.</p></div>
        <?php if (($_SESSION['user']['role'] ?? null) !== 'estudio'): ?>
            <a class="button" href="/solicitud.php">Nueva solicitud <span aria-hidden="true">→</span></a>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/../app/footer.php'; ?>
