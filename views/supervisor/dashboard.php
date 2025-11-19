<?php
ob_start();
?>
<h1>Dashboard Supervisor</h1>
<ul>
    <li>Puntualidad del día</li>
    <li>Ausencias</li>
    <li>Rechazos faciales</li>
</ul>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
