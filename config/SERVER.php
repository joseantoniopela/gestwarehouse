<?php

switch($_SERVER["SERVER_NAME"]) {
	case "localhost":
	case "portatil_jam":
	case "127.0.0.1":
	case "192.168.0.10": {
		defined("SERVER") ? NULL : define("SERVER", "localhost");
		defined("DB") ? NULL : define("DB", "dbs9982754");
		defined("USER") ? NULL : define("USER", "root");
		defined("PASS") ? NULL : define("PASS","root");
	}; break;
	
	default: {
		defined("SERVER") ? NULL : define("SERVER", "db5011852059.hosting-data.io");
		defined("DB") ? NULL : define("DB", "dbs9982754");
		defined("USER") ? NULL : define("USER", "dbu5574259");
		defined("PASS") ? NULL : define("PASS","GW_jamunoz52357459Y");
	}; break;
}

//const SERVER="localhost";
//const DB="gestwarehouse";
//const USER="root";
//const PASS="root";
const SGBD="mysql:host=".SERVER.";dbname=".DB;
const METHOD="AES-256-CBC";
const SECRET_KEY='$GESTWAREHOUSE@2023'; // Tiene que ir en comillas simples
const SECRET_IV='037970';
const FILE_LOPD="texto_lopd.txt";

const API_VERIFACTU_URL = "https://facturae.irenesolutions.com:8050/Kivu/Taxes/Verifactu/Invoices/";
const API_VERIFACTU_KEY = "amFtdW5vekBqYW1pbmZvcm1hdGljYS5lczpqYW11bm96NTIzNTc0NTlZ";

require_once "DIRS.php";

?>
