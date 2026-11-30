</main>
<footer class="site-footer">
    <?php $role = $_SESSION['user']['role'] ?? null; ?>
    <div class="wrap footer-grid">
        <div>
            <a class="brand" href="/"><img src="/assets/logo.jpg" alt="" width="56" height="36"> Estudio Lumen</a>
            <p>Atelier de fotografía de autor, retrato editorial y comisiones de bellas artes.</p>
        </div>
        <div>
            <h2>Ubicación y contacto</h2>
            <p>Roma Norte, Ciudad de México<br><a href="mailto:hola@estudiolumen.mx">hola@estudiolumen.mx</a></p>
        </div>
        <div>
            <h2>Horario del atelier</h2>
            <p>Martes a sábado, 10:00–19:00<br>Sesiones y consultas con cita previa.</p>
        </div>
        <div>
            <h2>Enlaces rápidos</h2>
            <a href="/servicios.php">Catálogo de servicios</a>
            <?php if ($role !== 'estudio'): ?><br><a href="/solicitud.php">Nueva solicitud</a><?php endif; ?>
            <?php if ($role === 'cliente'): ?><br><a href="/mis-trabajos.php">Mis trabajos</a><?php endif; ?>
            <?php if ($role !== 'cliente'): ?><br><a href="/estudio/trabajos.php">Panel del estudio</a><?php endif; ?>
        </div>
    </div>
</footer>
</body>
</html>
