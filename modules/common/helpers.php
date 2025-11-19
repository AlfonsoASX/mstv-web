<?php
// Funciones utilitarias compartidas.
function load_view($path, $data = []) {
    extract($data);
    require __DIR__ . '/../../views/' . $path . '.php';
}
