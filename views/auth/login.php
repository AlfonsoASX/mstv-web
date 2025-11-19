<?php
ob_start();
?>
<h1>Ingreso</h1>
<form method="post" action="/login">
    <input type="text" name="usuario" placeholder="Usuario">
    <input type="password" name="password" placeholder="Contraseña">
    <button type="submit">Entrar</button>
</form>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
