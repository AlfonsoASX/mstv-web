<?php
ob_start();
?>
<h1>Bitácora del Guardia</h1>
<p>Listado de checadas e incidencias personales.</p>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
