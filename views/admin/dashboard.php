<?php
ob_start();
?>
<h1>Dashboard Ejecutivo</h1>
<ul>
    <li>Puntualidad</li>
    <li>Absentismo</li>
    <li>Incidencias por sitio</li>
    <li>Costo de extras</li>
</ul>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
