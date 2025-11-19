<?php
ob_start();
?>
<h1>Módulo de Nómina</h1>
<p>Configuración y cálculo de horas ordinarias y extras.</p>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
