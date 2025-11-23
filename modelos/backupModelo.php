<?php
	
	require_once __DIR__ . '/mainModel.php';

	class backupModelo extends mainModel {
		// PARAMETROS Y VARIABLES
//		private $DELIMITER; 
		private $tablas; 
		private $vistas; 

//		private $viewSQL;
//		private $tablaSQL;

		private $dump;
//		private $info;
		private $handle;
		private $zp;
		private $FicheroOUT = "";

		private $backup_config = array(
		    'DB_HOST' => SERVER,////Database hostname
		    'DB_NAME' => DB,//Database name to backup
		    'DB_USERNAME' => USER,//Database account username
		    'DB_PASSWORD' => PASS,//Database account password
		    'INCLUDE_DROP_TABLE' => true,//Include DROP TABLE IF EXISTS
		    'SAVE_DIR' => DIR_SAVE_BACKUP,//Folder to save file in
		    'SAVE_AS' => DB."_backup_",//Prepend filename
		    'APPEND_DATE_FORMAT' => 'Y-m-d-H-i-s',//Append date to file name
		    'TIMEZONE' => 'Europe/Madrid',//Timezone for date format
		    'COMPRESS' => false,//Compress into gz otherwise keep as .sql
		);
		
		//array of all database field types which just take numbers
    		private $numtypes = array('tinyint', 'smallint', 'mediumint', 'int', 'bigint', 'float', 'double', 'decimal', 'real');
		
		/*--------- Modelo escribir dump fichero ---------*/
		public function escribir_dump_fichero_backup_modelo() {
			if ($this->backup_config['COMPRESS']) {
				gzwrite($this->zp, $this->dump);
			} else {
				fwrite($this->handle, $this->dump);
			}
			$this->dump = "";
		}

		/*--------- Modelo get fichero out ---------*/
		public function get_fichero_out_backup_modelo() {
			$fichero = explode(DS, $this->FicheroOUT);
			return $fichero[count($fichero)-1];
			//return $this->FicheroOUT;
		}
		
		/*--------- Modelo set fichero out ---------*/
		private function set_fichero_out_backup_modelo() {
			if ($this->backup_config['COMPRESS']) {
				$this->FicheroOUT = $this->backup_config['SAVE_DIR'] . $this->backup_config['SAVE_AS'] . date($this->backup_config['APPEND_DATE_FORMAT']) . '.sql.gz';
				$this->zp = gzopen($this->FicheroOUT, "a9");
			} else {
				$this->FicheroOUT = $this->backup_config['SAVE_DIR'] . $this->backup_config['SAVE_AS'] . date($this->backup_config['APPEND_DATE_FORMAT']) . '.sql';
				$this->handle = fopen($this->FicheroOUT, 'a+');
			}
		}
		
		/*--------- Modelo show tables views ---------*/
		private function show_tables_views_backup_modelo($db) {
			$pstm1 = $db->query('SHOW FULL TABLES FROM `'.$this->backup_config["DB_NAME"].'` WHERE Table_Type="BASE TABLE"');
			while ($row = $pstm1->fetch(PDO::FETCH_NUM)) {
				$this->tablas[] = $row[0];
			}
			
			//get all views
			$pstm1 = $db->query('SHOW FULL TABLES FROM `'.$this->backup_config["DB_NAME"].'` WHERE Table_Type="VIEW"');
			while ($row = $pstm1->fetch(PDO::FETCH_NUM)) {
				$this->vistas[] = $row[0];
			}
		}
		
		/*--------- Modelo generar info cabecera ---------*/
		private function generar_info_cabecera_backup_modelo() {
			$this->dump = "";
			$this->dump .= "# +===================================================================\n";
			$this->dump .= "# | Generado el ".date("d-m-Y")." a las ".date("H:i:s A")."\n";
			$this->dump .= "# | Servidor: ".$_SERVER["HTTP_HOST"]."\n";
			$this->dump .= "# | PHP Version: ".phpversion()."\n";
			$this->dump .= "# | Base de datos: ".$this->backup_config["DB_NAME"]."\n";
			$this->dump .= "# | Tablas: ".implode("; ", $this->tablas)."\n";
			$this->dump .= "# +-------------------------------------------------------------------\n";
			$this->dump .= "# Si tienen tablas con relacion y no estan en orden dara problemas al recuperar datos. Para evitarlo:\n";
			$this->dump .= "SET FOREIGN_KEY_CHECKS=0; \n";
			$this->dump .= "SET time_zone = '+00:00';\n";
			$this->dump .= "SET sql_mode = ''; \n";
			$this->dump .= "\n";
			$this->dump .= "/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;\n";
			$this->dump .= "/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;\n";
			$this->dump .= "/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;\n";
			$this->dump .= "/*!40101 SET NAMES utf8 */;\n";
			$this->dump .= "\n";
			$this->dump .= "CREATE DATABASE IF NOT EXISTS `".$this->backup_config["DB_NAME"]."`;\n";
			$this->dump .= "USE `".$this->backup_config["DB_NAME"]."`;\n";			
			$this->dump .= "\n";
			
			$this->escribir_dump_fichero_backup_modelo();
		}
		
		/*--------- Modelo generar tablas ---------*/
		private function generar_tablas_backup_modelo($db) {
			//cycle through the table(s)
			foreach ($this->tablas as $table) {
				$result = $db->query("SELECT * FROM $table");
				$num_fields = $result->columnCount();
				$num_rows = $result->rowCount();

				if ($this->backup_config['INCLUDE_DROP_TABLE']) {
					$this->dump .= "\n";
					$this->dump .= "# +-------------------------------------------------------------------\n";
					$this->dump .= "# | Vaciado de la tabla '".$table."'\n";
					$this->dump .= "# +-------------------------------------------------------------------\n";
					$this->dump .= 'DROP TABLE IF EXISTS `' . $table . '`;';
					$this->dump .= "\n";
				}

				//table structure
				$pstm2 = $db->query("SHOW CREATE TABLE $table");
				$row2 = $pstm2->fetch(PDO::FETCH_NUM);
				$ifnotexists = str_replace('CREATE TABLE', 'CREATE TABLE IF NOT EXISTS', $row2[1]);
				$this->dump .= "\n";
				$this->dump .= "# +-------------------------------------------------------------------\n";
				$this->dump .= "# | Estructura de la tabla '".$table."'\n";
				$this->dump .= "# +-------------------------------------------------------------------\n";
				$this->dump .= "" . $ifnotexists . ";\n\n";

				$this->escribir_dump_fichero_backup_modelo();

				//insert values
				if ($num_rows) {
					$this->dump .= "\n";
					$this->dump .= "# +-------------------------------------------------------------------\n";
					$this->dump .= "# | Carga de datos de la tabla '".$table."'\n";
					$this->dump .= "# +-------------------------------------------------------------------\n";
					$this->dump .= 'INSERT INTO `' . $table . '` (';
					$pstm3 = $db->query("SHOW COLUMNS FROM $table");
					$count = 0;
					$type = array();

					while ($rows = $pstm3->fetch(PDO::FETCH_NUM)) {
						if (stripos($rows[1], '(')) {
							$type[$table][] = stristr($rows[1], '(', true);
						} else {
							$type[$table][] = $rows[1];
						}

						$this->dump .= "`" . $rows[0] . "`";
						$count++;
						if ($count < ($pstm3->rowCount())) {
							$this->dump .= ", ";
						}
					}

					$this->dump .= ")" . ' VALUES';

					$this->escribir_dump_fichero_backup_modelo();
				}
				$counter = 0;
				while ($row = $result->fetch(PDO::FETCH_NUM)) {
					$this->dump = "\n\t(";

					for ($j = 0; $j < $num_fields; $j++) {

						if (isset($row[$j])) {

							//if number, take away "". else leave as string
							if ((in_array($type[$table][$j], $this->numtypes)) && (!empty($row[$j]))) {
								$this->dump .= $row[$j];
							} else {
								$this->dump .= $db->quote($row[$j]);
							}
						} else {
							$this->dump .= 'NULL';
						}
						if ($j < ($num_fields - 1)) {
							$this->dump .= ',';
						}
					}
					$counter++;
					if ($counter < ($result->rowCount())) {
						$this->dump .= "),";
					} else {
						$this->dump .= ");";
					}
					$this->escribir_dump_fichero_backup_modelo();
				}
				$this->dump = "\n\n#--------------------------------------------------------------------\n\n";
				$this->escribir_dump_fichero_backup_modelo();
			}
		}

		/*--------- Modelo generar vistas ---------*/
		private function generar_vistas_backup_modelo($db) {
			//cycle through the view(s)
			foreach ($this->vistas as $view) {
				$this->dump .= "\n";
				$this->dump .= "# +-------------------------------------------------------------------\n";
				$this->dump .= "# | VISTA '".$view."'\n";
				$this->dump .= "# +-------------------------------------------------------------------\n";
				if ($this->backup_config['INCLUDE_DROP_TABLE']) {
					$this->dump .= 'DROP VIEW IF EXISTS `' . $view . '`;';
					$this->dump .= "\n";
				}

				//table structure
				$pstm2 = $db->query("SHOW CREATE VIEW $view");
				$row2 = $pstm2->fetch(PDO::FETCH_NUM);
				$ifnotexists = 'CREATE '. stristr($row2[1],"View");
				$this->dump .= "\n" . $ifnotexists . ";\n\n";

				if ($this->backup_config['COMPRESS']) {
					gzwrite($this->zp, $this->dump);
				} else {
					fwrite($this->handle, $this->dump);
				}
				$this->dump = "";
			}
		}
		
		/*--------- Modelo realizar backup ---------*/
		public function realizar_backup_modelo() {
			$db = mainModel::conectar();
			$db->setAttribute(PDO::ATTR_ORACLE_NULLS, PDO::NULL_NATURAL);

			date_default_timezone_set($this->backup_config['TIMEZONE']);

			$this->set_fichero_out_backup_modelo();

			//get all tables and views
			$this->show_tables_views_backup_modelo($db);
			
			$this->generar_info_cabecera_backup_modelo();

			$this->generar_tablas_backup_modelo($db);

			$this->generar_vistas_backup_modelo($db);


			$this->dump .= "\n\nSET FOREIGN_KEY_CHECKS=1; \n";
			$this->escribir_dump_fichero_backup_modelo();

			if ($this->backup_config['COMPRESS']) {
				gzclose($this->zp);
			} else {
				fclose($this->handle);
			}
			
			return "{$this->backup_config['DB_NAME']} saved as $this->FicheroOUT";
		}

		/*--------- Modelo restaurar backup ---------*/
		public function restaurar_backup_modelo($nombre_archivo, $contenido) {
			$strSQLs = file_get_contents($contenido);
			unlink($contenido);

			// Elimina lineas vacias o que empiezan por -- #   //   o entre /* y */
			// Elimna los espacios en blanco entre ; y \r\n
			// handle DOS and Mac encoded linebreaks
			$strSQLs = preg_replace("/\r\n$/","\n",$strSQLs);
			$strSQLs = preg_replace("/\r$/","\n",$strSQLs);
			$strSQLs = trim(preg_replace('/ {2,}/', ' ', $strSQLs));// ----- remove multiple spaces -----
			$strSQLs = strtr($strSQLs, array("\r" =>"")); //los \r\n los dejamos solo en \n

			$lines = explode("\n",$strSQLs);
			$strSQLs = array();
			$in_comment = false;

			$i=0;
			$lineAux = "";
			foreach ($lines as $key => $line) {
				$line = trim($line); //preg_replace("#.*/#","",$line)
				$ignoralinea = (( "#" == substr($line,0,1) ) || ("--" == substr($line,0,2)) || (!$line) || ($line == ""));
				if (!$ignoralinea){
					//Eliminar comentarios que empiezan por /* y terminan por */
					if (preg_match("/^\/\*/", ($line))) {
						$in_comment = true;
					}
					if (!$in_comment) {
						$lineAux .= $line;
						if(substr($line, -1) == ";") {
							$strSQLs[] = substr($lineAux, 0, -1);
							$lineAux = "";
						}
					}
					if (preg_match("/\*\//", ($line))) {
						$in_comment = false;
					}
				}
			}
			unset($lines);

			$db = mainModel::conectar();
			foreach ($strSQLs as $key => $line) {
				$respuesta = $db->query($line);
			}
			return true;
		}
	}
