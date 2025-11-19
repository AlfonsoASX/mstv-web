<?php
ob_start();
?>
<h1>Portal del Cliente</h1>
<p>Acceso de solo lectura a sitios y reportes.</p>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
