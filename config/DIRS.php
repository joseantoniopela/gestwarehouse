<?php

defined("DS") ? NULL : define("DS", DIRECTORY_SEPARATOR); //definimos nuestro separador " / "

const DIR_AJAX="ajax".DS;
const DIR_CONFIG="config".DS;
const DIR_CONTROLLERS="controladores".DS;
const DIR_MODELS="modelos".DS;
const DIR_VIEWS="vistas".DS;
const DIR_VIEWS_APP=DIR_VIEWS."contenidos".DS;
const DIR_CSS=DIR_VIEWS."css".DS;
const DIR_INCLUDES=DIR_VIEWS."inc".DS;
const DIR_JS=DIR_VIEWS."js".DS;
const DIR_IMG=DIR_VIEWS."assets".DS."img".DS;
const DIR_PRINT="output".DS;
const DIR_BACKUP="backups".DS;
define ("DIR_SAVE_BACKUP", dirname(__FILE__,2).DS.DIR_BACKUP);

?>
