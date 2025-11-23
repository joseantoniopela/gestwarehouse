<?php

//require_once "./config/DIRS.php";
//require_once project_path(DIR_CONFIG . 'SERVER.php');
	
    require_once __DIR__ . '/mainModel.php';

/**
 * Clase para gestionar la comunicación con el API de Irenesolutions (Verifactu)
 */
class VerifactuAPIModel extends mainModel {

    // Constantes de endpoints
    const ENDPOINT_CREAR_FACTURA = API_VERIFACTU_URL . '/Create';
    const ENDPOINT_ANULAR_FACTURA = API_VERIFACTU_URL . '/Cancel';
    const ENDPOINT_QR = API_VERIFACTU_URL . '/GetQrCode';
    const ENDPOINT_EMISORES = API_VERIFACTU_URL . '/GetSellers';
    const ENDPOINT_ENVIOS = API_VERIFACTU_URL . '/GetFilteredList';
    const ENDPOINT_LOTE = API_VERIFACTU_URL . '/CreateBatch';
    const ENDPOINT_NIF = API_VERIFACTU_URL . '/ValidateNIF';
    const ENDPOINT_NIFS = API_VERIFACTU_URL . '/ValidateNIFs';
    const ENDPOINT_VIES = API_VERIFACTU_URL . '/ValidateViesVatNumber';
    const ENDPOINT_AEAT = API_VERIFACTU_URL . '/GetAeatInvoices';
    const ENDPOINT_TOTAL_ENVIOS = API_VERIFACTU_URL . '/GetCalculatedRows';

    private $api_url = API_VERIFACTU_URL;
    private $api_key = API_VERIFACTU_KEY;

    // Propiedades que representan los campos del payload ($data)
    private $serviceKey; // La clave del servicio (API key)
    private $status; // Estado de la factura: 'POST' o 'CANCEL'
    private $invoiceType; // Tipo de factura: 'F1', 'F2', etc.
    private $invoiceID; // Identificador único de la factura
    private $invoiceDate; // Fecha de la factura (YYYY-MM-DD)
    private $sellerID; // NIF/CIF de la empresa principal vendedora
    private $companyName; // Nombre de la empresa principal vendedora
    private $relatedPartyID; // NIF/CIF del cliente o parte relacionada
    private $relatedPartyName; // Nombre del cliente o parte relacionada
    private $text; // Texto descriptivo de la factura
    private $taxItems = []; // Impuestos asociados a la factura
    /*
    [
        {
            "TaxScheme": "01",
            "TaxType": "S1",
            "TaxRate": 21,
            "TaxBase": 11.99,
            "TaxAmount": 2.52
        }
    ]
    */
    private $offset; // Para paginación en consultas
    private $count; // Número de registros a obtener
    private $filters = []; // Filtros para consultas
    private $invoices = []; // Para lotes de facturas
    private $groupByFields = []; // Para consultas agrupadas
    private $filterSet = []; // Conjunto de filtros para consultas
    private $fieldOperations = []; // Operaciones de campo para consultas

    public function __construct($api_key = null, $api_url = null) {
        if ($api_key) $this->api_key = $api_key;
        if ($api_url) $this->api_url = $api_url;
        // Inicializar algunas propiedades por defecto
        $this->serviceKey = $this->api_key;
        $this->status = 'POST';
    }

    // Métodos set/get para las propiedades del payload
    public function setServiceKey($val) { $this->serviceKey = $val; }
    public function getServiceKey() { return $this->serviceKey; }

    public function setStatus($val) { $this->status = $val; }
    public function getStatus() { return $this->status; }

    public function setInvoiceType($val) { $this->invoiceType = $val; }
    public function getInvoiceType() { return $this->invoiceType; }

    public function setInvoiceID($val) { $this->invoiceID = $val; }
    public function getInvoiceID() { return $this->invoiceID; }

    public function setInvoiceDate($val) { $this->invoiceDate = $val; }
    public function getInvoiceDate() { return $this->invoiceDate; }

    public function setSellerID($val) { $this->sellerID = $val; }
    public function getSellerID() { return $this->sellerID; }

    public function setCompanyName($val) { $this->companyName = $val; }
    public function getCompanyName() { return $this->companyName; }

    public function setRelatedPartyID($val) { $this->relatedPartyID = $val; }
    public function getRelatedPartyID() { return $this->relatedPartyID; }

    public function setRelatedPartyName($val) { $this->relatedPartyName = $val; }
    public function getRelatedPartyName() { return $this->relatedPartyName; }

    public function setText($val) { $this->text = $val; }
    public function getText() { return $this->text; }

    public function setTaxItems(array $val) { $this->taxItems = $val; }
    public function getTaxItems() { return $this->taxItems; }

    public function setOffset($val) { $this->offset = $val; }
    public function getOffset() { return $this->offset; }

    public function setCount($val) { $this->count = $val; }
    public function getCount() { return $this->count; }

    public function setFilters(array $val) { $this->filters = $val; }
    public function getFilters() { return $this->filters; }

    public function setInvoices(array $val) { $this->invoices = $val; }
    public function getInvoices() { return $this->invoices; }

    public function setGroupByFields(array $val) { $this->groupByFields = $val; }
    public function getGroupByFields() { return $this->groupByFields; }

    public function setFilterSet(array $val) { $this->filterSet = $val; }
    public function getFilterSet() { return $this->filterSet; }

    public function setFieldOperations(array $val) { $this->fieldOperations = $val; }
    public function getFieldOperations() { return $this->fieldOperations; }

    // Métodos públicos para cada endpoint
    /**
     * Crear factura usando las propiedades internas del objeto.
     * Antes de llamar a este método, poblar los campos mediante los setters
     * (por ejemplo, `setInvoiceType`, `setInvoiceID`, `setTaxItems`, etc.).
     * @param array $otrosCampos (opcional, para campos extra que se añadirán al payload)
     */
    public function crearFactura($otrosCampos = []) {
        $data = [
            'ServiceKey' => $this->serviceKey ?? API_VERIFACTU_KEY,
            'Status' => $this->status ?? 'POST',
            'InvoiceType' => $this->invoiceType,
            'InvoiceID' => $this->invoiceID,
            'InvoiceDate' => $this->invoiceDate,
            'SellerID' => $this->sellerID,
            'CompanyName' => $this->companyName,
            'RelatedPartyID' => $this->relatedPartyID,
            'RelatedPartyName' => $this->relatedPartyName,
            'Text' => $this->text,
            'TaxItems' => $this->taxItems
        ];
        if (!empty($otrosCampos)) {
            $data = array_merge($data, $otrosCampos);
        }
        return $this->postJsonFullUrl(self::ENDPOINT_CREAR_FACTURA, $data);
    }

    /**
     * Anular factura usando las propiedades internas.
     * Use `setInvoiceID`, `setInvoiceDate`, `setSellerID`, `setCompanyName` antes de llamar.
     */
    public function anularFactura() {
        $data = [
            'ServiceKey' => $this->serviceKey ?? API_VERIFACTU_KEY,
            'InvoiceID' => $this->invoiceID,
            'InvoiceDate' => $this->invoiceDate,
            'SellerID' => $this->sellerID,
            'CompanyName' => $this->companyName
        ];
        return $this->postJsonFullUrl(self::ENDPOINT_ANULAR_FACTURA, $data);
    }

    /**
     * Generar código QR usando las propiedades internas.
     * Use `setInvoiceID`, `setInvoiceDate`, `setSellerID`, `setCompanyName` y `setTaxItems`.
     */
    public function generarQrCode() {
        $data = [
            'ServiceKey' => $this->serviceKey ?? API_VERIFACTU_KEY,
            'InvoiceID' => $this->invoiceID,
            'InvoiceDate' => $this->invoiceDate,
            'SellerID' => $this->sellerID,
            'CompanyName' => $this->companyName,
            'TaxItems' => $this->taxItems
        ];
        return $this->postJsonFullUrl(self::ENDPOINT_QR, $data);
    }

    /**
     * Consultar emisores
     */
    public function consultarEmisores() {
        $data = [ 'ServiceKey' => API_VERIFACTU_KEY ];
        return $this->postJsonFullUrl(self::ENDPOINT_EMISORES, $data);
    }

    /**
     * Consultar envíos realizados usando las propiedades internas `offset`, `count` y `filters`.
     */
    public function consultarEnvios() {
        $data = [
            'ServiceKey' => $this->serviceKey ?? API_VERIFACTU_KEY,
            'Offset' => $this->offset,
            'Count' => $this->count,
            'Filters' => $this->filters
        ];
        return $this->postJsonFullUrl(self::ENDPOINT_ENVIOS, $data);
    }

    /**
     * Crear lote de facturas. Use `setInvoices` antes de llamar.
     */
    public function crearLoteFacturas() {
        $data = [
            'ServiceKey' => $this->serviceKey ?? API_VERIFACTU_KEY,
            'Invoices' => $this->invoices
        ];
        return $this->postJsonFullUrl(self::ENDPOINT_LOTE, $data);
    }

    /**
     * Validar NIF usando `relatedPartyID` y `relatedPartyName` establecidos.
     */
    public function validarNif() {
        $data = [
            'ServiceKey' => $this->serviceKey ?? API_VERIFACTU_KEY,
            'RelatedPartyID' => $this->relatedPartyID,
            'RelatedPartyName' => $this->relatedPartyName
        ];
        return $this->postJsonFullUrl(self::ENDPOINT_NIF, $data);
    }

    /**
     * Validar NIFs por lotes. Use `setInvoices` para proporcionar el lote.
     */
    public function validarNifs() {
        $data = [
            'ServiceKey' => $this->serviceKey ?? API_VERIFACTU_KEY,
            'Invoices' => $this->invoices
        ];
        return $this->postJsonFullUrl(self::ENDPOINT_NIFS, $data);
    }

    /**
     * Validar número de IVA intracomunitario (VIES) usando propiedades internas.
     */
    public function validarViesVatNumber() {
        $data = [
            'ServiceKey' => $this->serviceKey ?? API_VERIFACTU_KEY,
            'RelatedPartyID' => $this->relatedPartyID,
            'RelatedPartyName' => $this->relatedPartyName
        ];
        return $this->postJsonFullUrl(self::ENDPOINT_VIES, $data);
    }

    /**
     * Consultar documentos recibidos en AEAT usando propiedades internas.
     */
    public function consultarAeatRecibidos() {
        $data = [
            'ServiceKey' => $this->serviceKey ?? API_VERIFACTU_KEY,
            'RelatedPartyID' => $this->relatedPartyID,
            'RelatedPartyName' => $this->relatedPartyName,
            'InvoiceDate' => $this->invoiceDate
        ];
        return $this->postJsonFullUrl(self::ENDPOINT_AEAT, $data);
    }

    /**
     * Consultar documentos emitidos en AEAT usando propiedades internas.
     */
    public function consultarAeatEmitidos() {
        $data = [
            'ServiceKey' => $this->serviceKey ?? API_VERIFACTU_KEY,
            'SellerID' => $this->sellerID,
            'CompanyName' => $this->companyName,
            'InvoiceDate' => $this->invoiceDate
        ];
        return $this->postJsonFullUrl(self::ENDPOINT_AEAT, $data);
    }

    /**
     * Consultar número total de envíos realizados entre dos fechas usando propiedades internas.
     */
    public function consultarTotalEnvios() {
        $data = [
            'ServiceKey' => $this->serviceKey ?? API_VERIFACTU_KEY,
            'GroupByFields' => $this->groupByFields,
            'FilterSet' => $this->filterSet,
            'FieldOperations' => $this->fieldOperations
        ];
        return $this->postJsonFullUrl(self::ENDPOINT_TOTAL_ENVIOS, $data);
    }


     // Métodos privados auxiliares
    private function postJsonFullUrl($url, $data) {
        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->api_key
        ];
        $payload = json_encode($data);
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        if ($error) {
            return [ 'success' => false, 'error' => $error, 'http_code' => $http_code, 'response' => null ];
        }
        $decoded = json_decode($response, true);
        return [ 'success' => $http_code >= 200 && $http_code < 300, 'http_code' => $http_code, 'response' => $decoded ];
    }
    private function postJson($endpoint, $data) {
        $url = $this->api_url . $endpoint;
        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->api_key
        ];
        $payload = json_encode($data);
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        if ($error) {
            return [ 'success' => false, 'error' => $error, 'http_code' => $http_code, 'response' => null ];
        }
        $decoded = json_decode($response, true);
        return [ 'success' => $http_code >= 200 && $http_code < 300, 'http_code' => $http_code, 'response' => $decoded ];
    }

}

?>