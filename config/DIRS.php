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

// Ruta raíz del proyecto (con separador final)
defined('PROJECT_ROOT') ? NULL : define('PROJECT_ROOT', dirname(__FILE__,2) . DS);

/**
 * Devuelve una ruta absoluta dentro del proyecto a partir de una ruta relativa
 * Ejemplo: project_path(DIR_MODELS.'mainModel.php')
 */
if (!function_exists('project_path')) {
	function project_path($relativePath = '') {
		$rel = ltrim($relativePath, '/\\');
		return PROJECT_ROOT . str_replace(array('/', '\\'), DS, $rel);
	}
}

?>
