<?php
$peticionAjax = false;
// Archivo de test para VerifactuAPIModel (cubre uso con setters)
require_once __DIR__ . '/modelos/verifactuAPIModel.php';

// Configuración de pruebas (ajusta los valores según tu entorno)
$api = new VerifactuAPIModel();

function printResult($title, $result) {
    echo '<pre>';
    echo "==== $title ====\n";
    print_r($result);
    echo '\n' . str_repeat('-', 40) . '\n';
    echo '</pre>';
}

// 1) Flujo usando setters (recomendado con la refactorización)
$api->setInvoiceType('F1');
$api->setInvoiceID('INV-TEST-004');
$api->setInvoiceDate(date('Y-m-d'));
$api->setSellerID('B12959755');
$api->setCompanyName('IRENE SOLUTIONS SL');
$api->setRelatedPartyID('B44531218');
$api->setRelatedPartyName('WEFINZ SOLUTIONS SL');
$api->setText('Factura de prueba');
$api->setTaxItems([
    [
        'TaxScheme' => '01',
        'TaxType' => 'S1',
        'TaxRate' => 21,
        'TaxBase' => 100,
        'TaxAmount' => 21
    ]
]);

$result = $api->crearFactura();
printResult('crearFactura (setters)', $result);

/*
// Anular usando setters
$api->setInvoiceID('INV-TEST-004');
$result = $api->anularFactura();
printResult('anularFactura (setters)', $result);

// Generar QR
$api->setInvoiceID('INV-TEST-004');
$result = $api->generarQrCode();
printResult('generarQrCode (setters)', $result);

// Consultar emisores (sin setters)
$result = $api->consultarEmisores();
printResult('consultarEmisores', $result);

// Consultar envíos usando setters de paginación
$api->setOffset(0);
$api->setCount(10);
$api->setFilters([]);
$result = $api->consultarEnvios();
printResult('consultarEnvios (setters)', $result);

// Crear lote de facturas usando setInvoices
$api->setInvoices([
    [
        'InvoiceType' => 'F1',
        'InvoiceID' => 'INV-TEST-005',
        'InvoiceDate' => date('Y-m-d'),
        'SellerID' => 'B12959755',
        'CompanyName' => 'IRENE SOLUTIONS SL',
        'RelatedPartyID' => 'B44531218',
        'RelatedPartyName' => 'WEFINZ SOLUTIONS SL',
        'Text' => 'Factura lote',
        'TaxItems' => [
            [
                'TaxScheme' => '01',
                'TaxType' => 'S1',
                'TaxRate' => 21,
                'TaxBase' => 200,
                'TaxAmount' => 42
            ]
        ]
    ]
]);
$result = $api->crearLoteFacturas();
printResult('crearLoteFacturas (setters)', $result);

// Validar NIF (setters)
$api->setRelatedPartyID('B44531218');
$api->setRelatedPartyName('WEFINZ SOLUTIONS SL');
$result = $api->validarNif();
printResult('validarNif (setters)', $result);

// Validar NIFs por lotes
$api->setInvoices([
    [ 'RelatedPartyID' => 'B44531218', 'RelatedPartyName' => 'WEFINZ SOLUTIONS SL' ],
    [ 'RelatedPartyID' => 'B00000000', 'RelatedPartyName' => 'Cliente X' ]
]);
$result = $api->validarNifs();
printResult('validarNifs (setters)', $result);

// Validar VIES
$api->setRelatedPartyID('B44531218');
$api->setRelatedPartyName('WEFINZ SOLUTIONS SL');
$result = $api->validarViesVatNumber();
printResult('validarViesVatNumber (setters)', $result);

// Consultar AEAT recibidos / emitidos
$result = $api->consultarAeatRecibidos();
printResult('consultarAeatRecibidos (setters)', $result);

$result = $api->consultarAeatEmitidos();
printResult('consultarAeatEmitidos (setters)', $result);

// Consultar total envíos (setters)
$api->setGroupByFields([]);
$api->setFilterSet([]);
$api->setFieldOperations([]);
$result = $api->consultarTotalEnvios();
printResult('consultarTotalEnvios (setters)', $result);
*/

// 2) Flujo alternativo: llamadas directas con parámetros (si tu versión del modelo las soporta)
// Nota: en la versión actual los endpoints usan propiedades internas; si quieres
// mantener la llamada con parámetros, indícamelo y adapto el modelo para soportarlas.
