<?php
	
//	if($peticionAjax) {
//		require_once "../config/DIRS.php";
//		require_once "../".DIR_CONFIG."SERVER.php";
//	} else {
//		require_once project_path(DIR_CONFIG . 'SERVER.php');
//	}
// // Cargar configuración con rutas absolutas basadas en la ubicación de este archivo
require_once dirname(__DIR__) . '/config/DIRS.php';
require_once dirname(__DIR__) . '/config/SERVER.php';

	class mainModel{

		/*--------- Funcion conectar a BD ---------*/
		protected static function conectar() {
			$conexion = new PDO(SGBD, USER, PASS);
			$conexion->exec("SET CHARACTER SET utf8");
			return $conexion;
		}

		/*--------- Funcion ejecutar consultas simples ---------*/
		protected static function ejecutar_consulta_simple($consulta) {
			$sql=mainModel::conectar()->prepare($consulta);
			$sql->execute();
			return $sql;
		}

		/*--------- Funcion ejecutar consultas simples ---------*/
		protected static function ultimo_id_creado() {
			$sql=mainModel::conectar()->lastInsertID();
			//$sql->execute();
			return $sql;
		}

		/*--------- Encriptar cadenas ---------*/
		public static function encryption($string) {
			$output=FALSE;
			$key=hash('sha256', SECRET_KEY);
			$iv=substr(hash('sha256', SECRET_IV), 0, 16);
			$output=openssl_encrypt($string, METHOD, $key, 0, $iv);
			$output=base64_encode($output);
			return $output;
		}

		/*--------- Desencriptar cadenas ---------*/
		protected static function decryption($string) {
			$key=hash('sha256', SECRET_KEY);
			$iv=substr(hash('sha256', SECRET_IV), 0, 16);
			$output=openssl_decrypt(base64_decode($string), METHOD, $key, 0, $iv);
			return $output;
		}

		/*--------- Funcion generar codigos aleatorios ---------*/
		protected static function generar_codigo_aleatorio($letra,$longitud,$numero) {
			for($i=1; $i<=$longitud; $i++) {
				$aleatorio= rand(0,9);
				$letra.=$aleatorio;
			}
			return $letra."-".$numero;
		}

		/*--------- Funcion limpiar cadenas ---------*/
		protected static function limpiar_cadena($cadena) {
			$cadena=trim($cadena);
			$cadena=stripslashes($cadena);
			$cadena=str_ireplace("<script>", "", $cadena);
			$cadena=str_ireplace("</script>", "", $cadena);
			$cadena=str_ireplace("<script src", "", $cadena);
			$cadena=str_ireplace("<script type=", "", $cadena);
			$cadena=str_ireplace("SELECT * FROM", "", $cadena);
			$cadena=str_ireplace("DELETE FROM", "", $cadena);
			$cadena=str_ireplace("INSERT INTO", "", $cadena);
			$cadena=str_ireplace("DROP TABLE", "", $cadena);
			$cadena=str_ireplace("DROP DATABASE", "", $cadena);
			$cadena=str_ireplace("TRUNCATE TABLE", "", $cadena);
			$cadena=str_ireplace("SHOW TABLES", "", $cadena);
			$cadena=str_ireplace("SHOW DATABASES", "", $cadena);
			$cadena=str_ireplace("<?php", "", $cadena);
			$cadena=str_ireplace("?>", "", $cadena);
			$cadena=str_ireplace("--", "", $cadena);
			$cadena=str_ireplace(">", "", $cadena);
			$cadena=str_ireplace("<", "", $cadena);
			$cadena=str_ireplace("[", "", $cadena);
			$cadena=str_ireplace("]", "", $cadena);
			$cadena=str_ireplace("^", "", $cadena);
			$cadena=str_ireplace("==", "", $cadena);
			$cadena=str_ireplace(";", "", $cadena);
			$cadena=str_ireplace("::", "", $cadena);
			$cadena=stripslashes($cadena);
			$cadena=trim($cadena);
			return $cadena;
		}

		/*--------- Funcion verificar datos ---------*/
		protected static function verificar_datos($filtro,$cadena) {
			if(preg_match("/^".$filtro."$/", $cadena)) {
				return false;
			} else {
				return true;
			}
		}

		/*--------- Funcion verificar fechas ---------*/
		protected static function verificar_fecha($fecha) {
			$valores=explode('-', $fecha);
			if(count($valores)==3 && checkdate($valores[1],$valores[2],$valores[0])) {
				return false;
			} else {
				return true;
			}
		}

		/*--------- Funcion formatear número a sql ---------*/
		protected static function formatear_numero_a_sql($numero) {
			$numero = str_replace(".","",$numero);
			$numero = str_replace(",",".",$numero);
			$numero = number_format($numero,2,'.','');
			return $numero;
		}

		/*--------- Funcion formatear fecha a sql ---------*/
		protected static function formatear_fecha_a_sql($fecha) {
			$valores=explode('/',$fecha);
			if(count($valores)==3 && checkdate($valores[1],$valores[0],$valores[2])) {
				return $valores[2].'-'.$valores[1].'-'.$valores[0];
			} else {
				return NULL;
			}
		}

		/*--------- Funcion composición de tablas ---------*/
		protected static function composicion_tablas($datos) {
			$tabla = "";

			$tabla .= '<div class="table-responsive tabla-listado" id="'.$datos['nom_tabla'].'_tabla">';
			$tabla .= '<table class="table table-dark table-sm">';
			$tabla .= '<thead>';
			$tabla .= '<tr class="text-center roboto-medium">';
			foreach($datos['columnasDef'] as $regColumna) {
				$tabla .= '<th'.(($regColumna[3] != "") ? ' width="'.$regColumna[3].'"' : '').'>';

				$url_sort = "";
				switch($datos['nom_tabla']) {
					case 'producto':
					case 'stock':
					case 'presupuesto':
					case 'presupuesto2':
					case 'albaran':
					case 'factura': {
						if($regColumna[4] != "") {// || $datos['busqueda'] != "" || $datos['fecha_inicio'] != "" || $datos['fecha_fin'] != "") {
							$extra_busqueda = "";
							$cadena_busqueda = "";
							if($datos['nom_tabla'] == 'presupuesto' 
									|| $datos['nom_tabla'] == 'presupuesto2' 
									|| $datos['nom_tabla'] == 'albaran' 
									|| $datos['nom_tabla'] == 'factura') {
								if($datos['ejercicio_busqueda'] != "") {
									$extra_busqueda .= "y";
									$cadena_busqueda .= $datos['ejercicio_busqueda']."/";
								}
							}
							if($datos['nom_tabla'] != 'producto') {
								if($datos['fecha_inicio'] != "" || $datos['fecha_fin'] != "") {
									$extra_busqueda .= "f";
									$cadena_busqueda .= $datos['fecha_inicio']."/".$datos['fecha_fin']."/";
								}
							}
							if($datos['nom_tabla'] == 'factura') {
								if($datos['estado_factura'] != "") {
									$extra_busqueda .= "e";
									$cadena_busqueda .= $datos['estado_factura']."/";
								}
							}
							if($datos['nom_tabla'] == 'producto') {
								if($datos['familia'] != "") {
									$extra_busqueda .= "m";
									$cadena_busqueda .= $datos['familia']."/";
								}
							}
							$cadena_busqueda .= ($datos['busqueda'] != "") ? $datos['busqueda'] : "";
							
							$url_sort = '<a class="column_sort" id="'.$regColumna[1].'" href="'.$datos['url'];
							$url_sort .= $extra_busqueda.$datos['pagina'].'/';
							$url_sort .= (($regColumna[4] != "") ? ($regColumna[1].'/'.$regColumna[4]) : '/') . '/';
							$url_sort .= $cadena_busqueda;
							$url_sort .= '">';
						}
					}; break;
						
					default: {
						if($regColumna[4] != "") {// || $datos['busqueda'] != "") {
							$url_sort = '<a class="column_sort" id="'.$regColumna[1].'" href="'.$datos['url'].$datos['pagina'].'/';
							$url_sort .= (($regColumna[4] != "") ? ($regColumna[1].'/'.$regColumna[4]) : '/') . '/';
							$url_sort .= ($datos['busqueda'] != "") ? $datos['busqueda'] : "";
							$url_sort .= '">';
						}
					}; break;
				}

				$url_sort .= $regColumna[0];

				if($regColumna[4] != "") {
					if($datos['campo_orden'] == $regColumna[1]) {
						if($datos['orden'] == 'desc') {
							$url_sort .= '&nbsp;<i class="fa-solid fa-arrow-down-short-wide"></i>';
						} else {
							$url_sort .= '&nbsp;<i class="fa-solid fa-arrow-up-short-wide"></i>';
						}
					}
				}
				if($regColumna[4] != "") {
					$url_sort .= '</a>';
				}
				$tabla .= $url_sort;
				$tabla .= '</th>';
			}
			$numColumnas = count($datos['columnasDef']);

			switch($datos['nom_tabla']) {
				//case 'albaran': {
				//	$tabla .= '<th>ALBARÁN</th>';
				//	$numColumnas++;
				//} break;
				case 'presupuesto':
				case 'presupuesto2': {
					$tabla .= '<th>PRESUPUESTO</th>';
					$numColumnas++;
				} break;
				case 'factura': {
					$tabla .= '<th>FACTURA</th>';
					$numColumnas++;
				} break;
				default: break;
			}

			if($datos['privilegio']==1 || $datos['privilegio']==2) {
				$tabla .= '<th colspan="3" width="5%">ACCIONES</th>';
				$numColumnas = $numColumnas + 3;
			}
			$tabla .= '</tr>';
			$tabla .= '</thead>';

			$tabla .= '<tbody>';
			if($datos['total'] >= 1 && $datos['pagina'] <= $datos['num_paginas']) {
				$contador = $datos['inicio']+1;
				$reg_inicio = $datos['inicio']+1;
				foreach($datos['datos'] as $rows) {
					$tabla .= '<tr class="text-center">';
					foreach($datos['columnasDef'] as $regColumna) {
						$tabla .= '<td'.(($regColumna[2] != "") ? ' class="text-'.$regColumna[2].'"' : '').(($regColumna[3] != "") ? ' width="'.$regColumna[3].'"' : '').'>';
						$tabla .= $rows[$regColumna[1]];
						$tabla .= '</td>';
					}

					switch($datos['nom_tabla']) {
						//case 'albaran':
						case 'presupuesto':
						case 'presupuesto2':
						case 'factura': {
							$tabla .= '<td>
										<a href="'.SERVERURL.DIR_PRINT.$datos['file_print'].'?id='.mainModel::encryption($rows[$datos['campo_clave']]).'" class="btn btn-info" target="_blank" title="Imprimir">
											<i class="fas fa-file-pdf fa-lg"></i>
										</a>
									</td>';
						} break;
						default: break;
					}

//					$tabla .= '<td>&nbsp;</td>';
					if($datos['nom_tabla'] == 'producto' && $rows['almacenable'] == '1' 
							&& $datos['privilegio']==1 || $datos['privilegio']==2) {
						$tabla .= '<td>
								<button type="button" class="btn btn-primary" title="Detalle stock" onclick="stock_detalle_producto(\''.mainModel::encryption($rows[$datos['campo_clave']]).'\')"><i class="fas fa-cubes-stacked fa-lg"></i></button>
							</td>';
					}
					if($datos['privilegio']==1 || $datos['privilegio']==2) {
						$tabla .= '<td>
								<a href="'.SERVERURL.$datos['href_update'].'/'.mainModel::encryption($rows[$datos['campo_clave']]).'/" class="btn btn-success" title="Actualizar">
									<i class="fas fa-sync-alt fa-lg"></i>	
								</a>
							</td>';
					}
					if($datos['privilegio']==1 || $datos['privilegio']==2) {
						$tabla .= '<td>
								<form class="FormularioAjax" action="'.SERVERURL.'ajax/'.$datos['ajax_delete'].'.php" method="POST" data-form="delete" autocomplete="off">
									<input type="hidden" name="'.$datos['field_id_del'].'" value="'.mainModel::encryption($rows[$datos['campo_clave']]).'">
									<button type="submit" class="btn btn-warning" title="Eliminar"><i class="fas fa-trash-alt fa-lg"></i></button>
								</form>
							</td>';
					}

					$tabla .= '</tr>';
					$contador++;
				}
				$reg_final = $contador-1;
			} else {
				if($datos['total'] >= 1) {
					$tabla .= '<tr class="text-center"><td colspan="'.$numColumnas.'"><a href="'.$datos['url'].'" class="btn btn-raised btn-primary btn-sm">Haga click para recargar la aplicación</a></td></tr>';
				} else {
					$tabla .= '<tr class="text-center"><td colspan="'.$numColumnas.'">No hay registros en el sistema</td></tr>';
				}
			}
			$tabla .= '</tbody></table></div>';
			
			if($datos['total'] >= 1 && $datos['pagina'] <= $datos['num_paginas']) {
				$tabla .= '<p class="texto-pagination">Mostrando registros del '.$reg_inicio.' al '.$reg_final.' de un total de '.$datos['total'].'</p>';

				$tabla .= mainModel::paginador_tablas($datos, 7);
			}
			
			return $tabla;
		}
		
		/*--------- Funcion paginador de tablas ---------*/
		protected static function paginador_tablas($datos, $botones) {
			$pagina = $datos['pagina'];
			$Npaginas = $datos['num_paginas'];
			$url = $datos['url'];
			$campo_orden = $datos['campo_orden'];
			$orden = $datos['orden'];
			$ejercicio_busqueda = "";
			$fecha_inicio = "";
			$fecha_fin = "";
			$estado_factura = "";
			$familia = "";
			$busqueda = str_replace(' ', '/', $datos['busqueda']);
			switch($datos['nom_tabla']) {
				case 'producto': {
					$familia = $datos['familia'];
				}; break;
				case 'stock': {
					$fecha_inicio = $datos['fecha_inicio'];
					$fecha_fin = $datos['fecha_fin'];
				}; break;

				case 'presupuesto':
				case 'presupuesto2': {
					$ejercicio_busqueda = $datos['ejercicio_busqueda'];
					$fecha_inicio = $datos['fecha_inicio'];
					$fecha_fin = $datos['fecha_fin'];
				}; break;

				case 'albaran': {
					$ejercicio_busqueda = $datos['ejercicio_busqueda'];
					$fecha_inicio = $datos['fecha_inicio'];
					$fecha_fin = $datos['fecha_fin'];
				}; break;

				case 'factura': {
					$ejercicio_busqueda = $datos['ejercicio_busqueda'];
					$fecha_inicio = $datos['fecha_inicio'];
					$fecha_fin = $datos['fecha_fin'];
					$estado_factura = $datos['estado_factura'];
				}; break;

				default: break;
			}

			$tabla='<nav class="nav-pagination" aria-label=""><ul class="pagination ">';

			$extra_pag = '';
			$extra_url = '';
			switch($datos['nom_tabla']) {
				case 'producto':
				case 'stock':
				case 'presupuesto':
				case 'presupuesto2':
				case 'albaran':
				case 'factura': {
						$extra_pag = "";
						$extra_url = "";
						if($campo_orden != "" && $orden != "") {
							$extra_url .= $campo_orden.'/';
							$extra_url .= $orden.'/';
						}
						if($datos['nom_tabla'] == 'presupuesto' 
								|| $datos['nom_tabla'] == 'presupuesto2' 
								|| $datos['nom_tabla'] == 'albaran' 
								|| $datos['nom_tabla'] == 'factura') {
							if($ejercicio_busqueda != "") {
								$extra_pag .= "y";
								$extra_url .= $ejercicio_busqueda."/";
							}
						}
						if($fecha_inicio != "" || $fecha_fin != "") {
							$extra_pag .= "f";
							$extra_url .= $fecha_inicio."/".$fecha_fin."/";
						}
						if($datos['nom_tabla'] == 'factura') {
							if($estado_factura != "") {
								$extra_pag .= "e";
								$extra_url .= $estado_factura."/";
							}
						}
						if($datos['nom_tabla'] == 'producto') {
							if($familia != "") {
								$extra_pag .= "m";
								$extra_url .= $familia."/";
							}
						}
						$extra_url .= ($busqueda != "") ? $busqueda : "";
				}; break;

				default: {
					if($campo_orden != "" && $orden != "") {
						$extra_url .= $campo_orden.'/';
						$extra_url .= $orden.'/';
					}
					if($busqueda != "") {
						$extra_url .= $busqueda;
					}
				}; break;
			}

			if($pagina == 1) {
				$tabla .= '<li class="page-item disabled"><a class="page-link"><i class="fas fa-angle-double-left"></i></a></li>';
			} else {
				$tabla .= '
					<li class="page-item"><a class="page-link" href="'.$url.$extra_pag.'1/'.$extra_url.'"><i class="fas fa-angle-double-left"></i></a></li>
					<li class="page-item"><a class="page-link" href="'.$url.$extra_pag.($pagina-1).'/'.$extra_url.'">Anterior</a></li>
				';
			}


			$ci=0;
			for($i=$pagina; $i<=$Npaginas; $i++) {
				if($ci >= $botones) {
					break;
				}

				if($pagina == $i) {
					$tabla .= '<li class="page-item"><a class="page-link active" href="'.$url.$extra_pag.$i.'/'.$extra_url.'">'.$i.'</a></li>';
				} else {
					$tabla .= '<li class="page-item"><a class="page-link" href="'.$url.$extra_pag.$i.'/'.$extra_url.'">'.$i.'</a></li>';
				}

				$ci++;
			}


			if($pagina == $Npaginas) {
				$tabla .= '<li class="page-item disabled"><a class="page-link"><i class="fas fa-angle-double-right"></i></a></li>';
			} else {
				$tabla .= '
					<li class="page-item"><a class="page-link" href="'.$url.$extra_pag.($pagina+1).'/'.$extra_url.'">Siguiente</a></li>
					<li class="page-item"><a class="page-link" href="'.$url.$extra_pag.$Npaginas.'/'.$extra_url.'"><i class="fas fa-angle-double-right"></i></a></li>
				';
			}

			$tabla.='</ul></nav>';
			return $tabla;
		}

		public function modulo_activo($view) {
			$lista_modelos=["cliente" => "client",
				"empresa" => "company",
				"presupuesto" => "budget",
				"presupuesto2" => "budget2",
				"albaran" => "delivery",
				"familia" => "family",
				"factura" => "invoice",
				"inicio" => "home",
				"producto" => "product",
				"stock" => "stock",
				"proveedor" => "supplier",
				"impuesto" => "tax",
				"usuario" => "user",
				"ejercicio" => "year",
				"banco" => "bank"];
			$modelo = explode("-",$view);
			return array_search($modelo[0], $lista_modelos);
		}

		/*--------- Función privilegios actualizar ---------*/
		protected function privilegio_actualizar_vistas_controlador(){
			/* Comprobar los privilegios */
			if(session_status() == PHP_SESSION_NONE) {
				session_start(['name' => APP_NAME]);
			}
			if($_SESSION['privilegio_gw'] != 1 && $_SESSION['privilegio_gw'] != 2) {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No tiene los permisos necesarios para realizar esta operación",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				return false;
			}
			return true;
		}

		/*--------- Función privilegios eliminar ---------*/
		protected function privilegio_eliminar_vistas_controlador(){
			/* Comprobar los privilegios */
			if(session_status() == PHP_SESSION_NONE) {
				session_start(['name' => APP_NAME]);
			}
			if($_SESSION['privilegio_gw'] != 1) {
				$alerta=["Alerta"=>"simple",
					"Titulo"=>"Ocurrió un error inesperado",
					"Texto"=>"No tiene los permisos necesarios para realizar esta operación",
					"Tipo"=>"error"];
				echo json_encode($alerta);
				return false;
			}
			return true;
		}
		
		/*--------- Función calcular texto cuatro dígitos ---------*/
		protected static function calcular_texto_4digitos($codigo) {
			$ceros_relleno = '';
			$numero = intval($codigo);
			$ceros_relleno .= ($numero < 1000) ? '0' : '';
			$ceros_relleno .= ($numero < 100) ? '0' : '';
			$ceros_relleno .= ($numero < 10) ? '0' : '';
			return $ceros_relleno.$numero;
		}

	}