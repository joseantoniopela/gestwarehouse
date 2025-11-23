<?php
require_once __DIR__ . '/config/DIRS.php';
require_once project_path(DIR_MODELS . 'vistasModelo.php');
// Test varios vistas mediante una subclase de prueba porque el método es protegido
class TestVistas extends vistasModelo {
    public static function get($v) { return parent::obtener_vistas_modelo($v); }
}

$tests = ['home', 'invoice-new', 'nonexistent'];
foreach($tests as $t) {
    $p = TestVistas::get($t);
    echo "View: $t -> ";
    if($p === '404') {
        echo "404\n";
    } else {
        echo $p . (file_exists($p) ? " (exists)\n" : " (missing)\n");
    }
}
