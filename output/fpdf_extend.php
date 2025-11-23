<?php

require "fpdf.php";

class PDF_Extend extends FPDF {
	protected $x0 = 25;
	protected $y0 = 25;
	protected $posY = 25;
	protected $altoFila = 5;
	protected $anchoMax = 185;
	protected $anchoColsDetalle = array(20, 20, 70, 15, 15, 20);
	protected $anchosTablaStock = array(30, 100, 30);
	
	protected $modelo = '';
	protected $albaranesPendientes = 0;
	protected $productosPendientes = 0;
	protected $fecha = '';
	
	// REDEFINIMOS LA CABECERA PARA MOSTRAR LAS CABECERAS DE LA TABLA DE DETALLE
	function Header() {
		if($this->PageNo() > 1 && ($this->albaranesPendientes > 0 || $this->productosPendientes > 0)) {
			if($this->modelo == 'factura') {
				$this->detalle_cabecera_albaran_factura();
			} elseif($this->modelo == 'presupuesto') {
				$this->detalle_cabecera_presupuesto();
			} 
		} elseif($this->PageNo() > 1 && $this->modelo == 'listado_stock') {
			$this->detalle_cabecera_listado_stock();
		}
	}
	
	// REDEFINIMOS EL PIE DE PÁGINA
	function Footer() {
		switch($this->modelo) {
			case 'listado_stock': {
				$this->SetDrawColor(128,128,128);
				$this->SetLineWidth(.3);
				$this->Line(25, 273, 185, 273);

				$this->SetY(-23);
				$this->SetFont('Arial','BI',9);
				$this->SetTextColor(0,0,0);
				$this->Cell(0, 5, utf8_decode('Página ').$this->PageNo().utf8_decode(' de ').'{nb}', 0, 0, 'R');
			}; break;

			case 'factura': {
				if($this->fecha >= '2025-03-01') {
					if($this->PageNo() == 1) {
						$this->SetY(-30);
						$this->SetFont('Arial','I',6);
						$this->SetTextColor(0,0,0);
						$this->MultiCell(0, 3, (file_get_contents(FILE_LOPD)), 0, 'J', false);
					}

					$this->SetDrawColor(128,128,128);
					$this->SetLineWidth(1);
					$this->Line(25, 287, 185, 287);
					$this->SetLineWidth(0.2);

					$this->SetY(-10);
					$this->SetFont('Times','BI',9);
					$this->SetTextColor(0,0,128);
					$this->Cell(0, 5, utf8_decode('Página ').$this->PageNo().utf8_decode(' de ').'{nb}', 0, 0, 'R');
				} else {
					$this->SetDrawColor(128,128,128);
					$this->SetLineWidth(1);
					$this->Line(25, 273, 185, 273);
					$this->SetLineWidth(0.2);

					$this->SetY(-23);
					$this->SetFont('Times','BI',9);
					$this->SetTextColor(0,0,128);
					$this->Cell(0, 5, utf8_decode('Página ').$this->PageNo().utf8_decode(' de ').'{nb}', 0, 0, 'R');
				}
			}; break;

			default: {
				$this->SetDrawColor(128,128,128);
				$this->SetLineWidth(1);
				$this->Line(25, 273, 185, 273);
				$this->SetLineWidth(0.2);

				$this->SetY(-23);
				$this->SetFont('Times','BI',9);
				$this->SetTextColor(0,0,128);
				$this->Cell(0, 5, utf8_decode('Página ').$this->PageNo().utf8_decode(' de ').'{nb}', 0, 0, 'R');
			}; break;
		}		
	}

	// Función para dibujar una línea punteada
	function SetDash ($black=null, $white=null) {
		if($black!==null) {
			$s=sprintf('[%.3F %.3F] 0 d',$black*$this->k,$white*$this->k);
		} else {
			$s='[] 0 d';
		}
		$this->_out($s);
	}

	function get_posY() {
		return $this->posY;
	}
	
	function set_posY(float $valor) {
		$this->posY = $valor;
	}

	function get_AlbaranesPendientes() {
		return $this->albaranesPendientes;
	}
	
	function set_AlbaranesPendientes(int $valor) {
		$this->albaranesPendientes = $valor;
	}

	function get_ProductosPendientes() {
		return $this->productosPendientes;
	}
	
	function set_ProductosPendientes(int $valor) {
		$this->productosPendientes = $valor;
	}

	function getModelo() {
		return $this->modelo;
	}
	
	function setModelo($valor) {
		$this->modelo = $valor;
	}

	function AcceptPageBreak() {
		// Establecer la ordenada al principio
		$this->SetY($this->y0);
		$this->posY = $this->y0;
		// Salto de página
		return true;
	}
	
	// FUNCIONES PARA LA COMPOSICIÓN DE LA FACTURA
	function cabecera_factura($datos_empresa, $datos_factura) {
		$this->SetFont('Arial','B',18);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0, $this->y0);
		$this->Cell(80,0,utf8_decode($datos_empresa['nombre']),0,0,'C');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0, $this->y0+5);
		$this->Cell(80,0,utf8_decode($datos_empresa['cif']),0,0,'C');

		$this->Image(project_path(DIR_IMG . 'logo.png'),25,28,80,0,'PNG');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0, $this->y0+23);
		$this->Cell(60,0,utf8_decode($datos_empresa['direccion1']),0,0,'C');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0+60, $this->y0+23);
		$this->Cell(20,0,utf8_decode('Teléfono'),0,0,'C');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0, $this->y0+28);
		$this->Cell(60,0,utf8_decode($datos_empresa['poblacion'].' ('.$datos_empresa['provincia'].')'),0,0,'C');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0+60, $this->y0+28);
		$this->Cell(20,0,utf8_decode($datos_empresa['telefono1']),0,0,'C');

		$this->SetDrawColor(0,0,128);
		$this->SetLineWidth(0.5);
		$this->Rect($this->x0+110, $this->y0-3, 45, 17, 'D');
		$this->SetLineWidth(0.2);

		$this->SetFont('Arial','BI',14);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0+110, $this->y0+2);
		$this->Cell(45,0,utf8_decode('FACTURA'),0,0,'C');

		$this->SetFont('Arial','B',14);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0+110, $this->y0+9);
		$this->Cell(22,0,utf8_decode($datos_factura['num_factura']),0,0,'R');

		$this->SetFont('Arial','',14);
		$this->SetXY($this->x0+132, $this->y0+9);
		$this->Cell(1,0,utf8_decode('/'),0,0,'C');

		$this->SetFont('Arial','',14);
		$this->SetXY($this->x0+133, $this->y0+9);
		$this->Cell(22,0,utf8_decode($datos_factura['ejercicio']),0,0,'L');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,0);
		$fecha_factura = DIAS[date('N', strtotime($datos_factura['fecha']))-1]
			.', '.date('j', strtotime($datos_factura['fecha'])).' de '.MESES[date('n', strtotime($datos_factura['fecha']))-1].' de '.date('Y', strtotime($datos_factura['fecha']));
		$this->SetXY($this->x0+95, $this->y0+28);
		$this->Cell(65,0,$fecha_factura,0,0,'R');
	
		$this->SetDrawColor(0,0,0);
		$this->Line($this->x0, $this->y0+32, $this->anchoMax, $this->y0+32);
		
		$this->posY = $this->GetY();

		$this->fecha = $datos_factura['fecha'];
	}
	
	function datos_cliente_factura($datos_cliente) {
		$this->posY += $this->altoFila+3;

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0+5, $this->get_posY());
		$this->Cell(75,0,utf8_decode($datos_cliente['cliente']),0,0,'L');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0+5, $this->posY+$this->altoFila+3);
		$this->Cell(10,0,utf8_decode('NIF:'),0,0,'L');

		$this->SetFont('Arial','',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0+15, $this->posY+$this->altoFila+3);
		$this->Cell(65,0,utf8_decode($datos_cliente['nif']),0,0,'L');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0+81, $this->get_posY());
		$this->Cell(20,0,utf8_decode('Domicilio:'),0,0,'L');

		$this->SetFont('Arial','',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0+102, $this->get_posY());
		$this->Cell(58,0,utf8_decode($datos_cliente['domicilio']),0,0,'L');

		$this->SetFont('Arial','',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0+102, $this->posY+$this->altoFila+1);
		$this->Cell(58,0,utf8_decode($datos_cliente['poblacion']),0,0,'L');

		$this->SetFont('Arial','',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0+102, $this->posY+($this->altoFila*2)+1);
		$this->Cell(58,0,utf8_decode($datos_cliente['provincia']),0,0,'L');
		
		$this->posY = $this->GetY()+$this->altoFila+2;
	}

	function detalle_cabecera_albaran_factura() {
		$posX_Actual = $this->x0;

		$this->SetTextColor(0,0,128);
		$this->SetFont('Times','BI',11);

		$i=0;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode('Albarán'),0,0,'C');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode('Fecha'),0,0,'C');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode('Conceptos'),0,0,'C');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode('Unidades'),0,0,'C');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode('Precio'),0,0,'C');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode('Subtotal'),0,0,'C');

		$this->posY += 3;
		$this->SetDrawColor(0,0,128);
		$this->SetLineWidth(0.5);
		$this->Line($this->x0, $this->posY, $this->anchoMax, $this->posY);
		$this->SetLineWidth(0.2);

		$this->posY = $this->get_posY()+3;
	}

	function detalle_datos_albaran_factura($datos_albaran) {
		$posX_Actual = $this->x0;

		$this->SetTextColor(0,0,0);
		$this->SetFont('Arial','B',8);
		$i=0;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode($datos_albaran['num_albaran']),0,0,'C');

		$this->SetFont('Arial','',8);
		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode(date('d/m/Y', strtotime($datos_albaran['fecha']))),0,0,'R');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,'',0,0,'L');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,'',0,0,'R');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,'',0,0,'R');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,'',0,0,'R');
	}
	
	function detalle_datos_albaran_detalle_factura($regDetalleAlbaran) {
		$posX_Actual = $this->x0;
		
		$this->posY += $this->altoFila;
		$this->SetFont('Arial','',8);

		$i=0;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,'',0,0,'C');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,'',0,0,'R');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode($regDetalleAlbaran['producto']),0,0,'L');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode(number_format($regDetalleAlbaran['cantidad'],2,',','')),0,0,'R');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode(number_format($regDetalleAlbaran['precio'],2,',','')),0,0,'R');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode(number_format($regDetalleAlbaran['cantidad']*$regDetalleAlbaran['precio'],2,',','')),0,0,'R');

		// Decrementamos el número de productos pendientes por procesar
		$this->productosPendientes--;
	}
	
	function detalle_datos_albaran_linea_fin_factura() {
		$this->posY += ($this->altoFila/2)+1.5;

		$this->SetLineWidth(0.1);
		$this->SetDash(0.6,0.7); //0.6mm on, 0.7mm off
		$this->Line($this->x0, $this->posY, $this->anchoMax, $this->posY);
		$this->SetDash(); //restores no dash
		
		$this->posY += ($this->altoFila/2)+1.5;

		// Decrementamos el número de albaranes pendientes por procesar
		$this->albaranesPendientes--;
	}
	
	function totales_factura($baseImponible, $IVA) {
		$posX_Titulos = 120;
		$ancho_Titulos = 30;
		
		$posX_Valores = 155;
		$ancho_Valores = 30;

		$posY_inicial = $this->posY;
		$posY_final = 0;
		
		$this->Ln();
		$this->posY += $this->altoFila+1;
		if($this->posY > 255) {
			$this->addPage();
			$this->posY = $this->y0;
			$this->setY($this->posY);
		}
		$this->SetFont('Times','BI',11);
		$this->SetTextColor(0,0,128);
		$this->SetXY($posX_Titulos, $this->posY);
		$this->Cell($ancho_Titulos,0,utf8_decode('Base Imponible:'),0,0,'R');

		$this->SetFont('Arial','',12);
		$this->SetTextColor(0,0,0);
		$this->SetXY($posX_Valores, $this->posY);
		$this->Cell($ancho_Valores,0,utf8_decode(number_format($baseImponible,2,',','.')).' '.EURO,0,0,'R');

		$this->Ln();
		$this->posY += $this->altoFila+1;
		$this->SetFont('Times','BI',11);
		$this->SetTextColor(0,0,128);
		$this->SetXY($posX_Titulos, $this->posY);
		$this->Cell($ancho_Titulos,0,utf8_decode('IVA:'),0,0,'R');

		$this->SetFont('Arial','',12);
		$this->SetTextColor(0,0,0);
		$this->SetXY($posX_Valores, $this->posY);
		$this->Cell($ancho_Valores,0,utf8_decode(number_format($IVA,2,',','.')).' '.EURO,0,0,'R');

		$this->Ln();
		$this->posY += $this->altoFila+1;
		$this->SetFont('Times','BI',11);
		$this->SetTextColor(0,0,128);
		$this->SetXY($posX_Titulos, $this->posY);
		$this->Cell($ancho_Titulos,0,utf8_decode('TOTAL:'),0,0,'R');

		$this->SetDrawColor(0,0,0);
		$this->SetFillColor(0,0,0);
		$this->Rect($posX_Valores+0.8, $this->posY-(($this->altoFila+1)/2)+0.8, $ancho_Valores, $this->altoFila+1, 'F');

		$this->SetDrawColor(0,0,0);
		$this->SetFillColor(255,255,255);
		$this->Rect($posX_Valores, $this->posY-(($this->altoFila+1)/2), $ancho_Valores, $this->altoFila+1, 'DF');

		$this->SetFont('Arial','',12);
		$this->SetTextColor(0,0,0);
		$this->SetXY($posX_Valores, $this->posY);
		$this->Cell($ancho_Valores,0,utf8_decode(number_format($baseImponible+$IVA,2,',','.')).' '.EURO,0,0,'R');

		$posY_final = $this->posY;
		$this->posY = $posY_inicial;
		$this->setY($this->posY);
		return $posY_final;
	}

	function observaciones_factura($observaciones) {
		$posY_final = 0;
		if($observaciones != "") {
			$posX_tabla = $this->x0;
			//$posY_tabla = 20*($this->altoFila+1);
			$posY_inicial = $this->posY;

			$ancho_tabla = 90;
			$alto_tabla = ($this->altoFila+1)*5;

			$this->posY += $this->altoFila - ($this->altoFila/2);
			if($this->posY > 255) {
				$this->addPage();
				$this->posY = $this->y0;
				$this->setY($this->posY);
			}

			$this->SetDrawColor(0,0,0);

			$this->SetFont('Arial','B',10);
			$this->SetTextColor(0,0,0);
			$this->SetXY($posX_tabla, $this->posY);
			$this->MultiCell($ancho_tabla,$this->altoFila+2,utf8_decode('OBSERVACIONES:'),'LTR','L',0);

			$this->posY += $this->altoFila+2;
			$this->SetFont('Arial','',10);
			$this->SetTextColor(0,0,0);
			$this->SetXY($posX_tabla, $this->posY);
			$this->MultiCell($ancho_tabla,$this->altoFila,utf8_decode($observaciones),'LRB','L',0);

			$posY_final = $this->posY;
			$this->posY = $posY_inicial;
			$this->setY($this->posY);
			
		}
		return $posY_final;
	}

	function forma_pago_factura($posY_anterior, $datos_banco) {
		$posX_tabla = $this->x0;
		$ancho_tabla = 90;
		
		$this->Ln();
		$this->posY = $posY_anterior + (($this->altoFila+1)*3);
		if($this->posY > 265) {
			$this->addPage();
			$this->posY = $this->y0+($this->altoFila+1);
			$this->setY($this->posY);
		}

		$this->SetDrawColor(0,0,0);
		$this->SetFillColor(255,255,255);
		$this->Rect($posX_tabla, $this->posY-(($this->altoFila+1)/2), $ancho_tabla, ($this->altoFila+1)*3, 'DF');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($posX_tabla, $this->posY);
		$this->Cell($ancho_tabla,0,utf8_decode('FORMA DE PAGO:'),0,0,'L');

		$this->Ln();
		$this->posY += $this->altoFila+1;
		$this->SetFont('Arial','',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($posX_tabla, $this->posY);
		$forma_pago = ($datos_banco['banco'] != '') ? $datos_banco['banco'] : ' ';
		$this->Cell($ancho_tabla,0,utf8_decode($forma_pago),0,0,'L');

		if($datos_banco['iban'] != '') {
			$this->Ln();
			$this->posY += $this->altoFila+1;
			$this->SetFont('Arial','',10);
			$this->SetTextColor(0,0,0);
			$this->SetXY($posX_tabla, $this->posY);
			$this->Cell($ancho_tabla,0,utf8_decode('IBAN: '.$datos_banco['iban']),0,0,'L');
		}
	}

	// FUNCIONES PARA LA COMPOSICIÓN DEL PRESUPUESTO
	function cabecera_presupuesto($datos_empresa, $datos_presupuesto) {
		$this->SetFont('Arial','B',18);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0, $this->y0);
		$this->Cell(80,0,utf8_decode($datos_empresa['nombre']),0,0,'C');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0, $this->y0+5);
		$this->Cell(80,0,utf8_decode($datos_empresa['cif']),0,0,'C');

		$this->Image(project_path(DIR_IMG . 'logo.png'),25,28,80,0,'PNG');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0, $this->y0+23);
		$this->Cell(60,0,utf8_decode($datos_empresa['direccion1']),0,0,'C');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0+60, $this->y0+23);
		$this->Cell(20,0,utf8_decode('Teléfono'),0,0,'C');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0, $this->y0+28);
		$this->Cell(60,0,utf8_decode($datos_empresa['poblacion'].' ('.$datos_empresa['provincia'].')'),0,0,'C');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0+60, $this->y0+28);
		$this->Cell(20,0,utf8_decode($datos_empresa['telefono1']),0,0,'C');

		$this->SetDrawColor(0,0,128);
		$this->SetLineWidth(0.5);
		$this->Rect($this->x0+110, $this->y0-3, 45, 17, 'D');
		$this->SetLineWidth(0.2);

		$this->SetFont('Arial','BI',14);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0+110, $this->y0+2);
		$this->Cell(45,0,utf8_decode('PRESUPUESTO'),0,0,'C');

		$this->SetFont('Arial','B',14);
		$this->SetTextColor(0,0,128);
		$this->SetXY($this->x0+110, $this->y0+9);
		$this->Cell(22,0,utf8_decode($datos_presupuesto['num_presupuesto']),0,0,'R');

		$this->SetFont('Arial','',14);
		$this->SetXY($this->x0+132, $this->y0+9);
		$this->Cell(1,0,utf8_decode('/'),0,0,'C');

		$this->SetFont('Arial','',14);
		$this->SetXY($this->x0+133, $this->y0+9);
		$this->Cell(22,0,utf8_decode($datos_presupuesto['ejercicio']),0,0,'L');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,0);
		$fecha_presupuesto = DIAS[date('N', strtotime($datos_presupuesto['fecha']))-1]
			.', '.date('j', strtotime($datos_presupuesto['fecha'])).' de '.MESES[date('n', strtotime($datos_presupuesto['fecha']))-1].' de '.date('Y', strtotime($datos_presupuesto['fecha']));
		$this->SetXY($this->x0+95, $this->y0+28);
		$this->Cell(65,0,$fecha_presupuesto,0,0,'R');
	
		$this->SetDrawColor(0,0,0);
		$this->Line($this->x0, $this->y0+32, $this->anchoMax, $this->y0+32);
		
		$this->posY = $this->GetY();
	}
	
	function datos_cliente_presupuesto($datos_cliente) {
		$this->posY += $this->altoFila+3;

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0+5, $this->get_posY());
		$this->Cell(75,0,utf8_decode($datos_cliente['cliente']),0,0,'L');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0+5, $this->posY+$this->altoFila+3);
		$this->Cell(10,0,utf8_decode('NIF:'),0,0,'L');

		$this->SetFont('Arial','',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0+15, $this->posY+$this->altoFila+3);
		$this->Cell(65,0,utf8_decode($datos_cliente['nif']),0,0,'L');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0+81, $this->get_posY());
		$this->Cell(20,0,utf8_decode('Domicilio:'),0,0,'L');

		$this->SetFont('Arial','',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0+102, $this->get_posY());
		$this->Cell(58,0,utf8_decode($datos_cliente['domicilio']),0,0,'L');

		$this->SetFont('Arial','',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0+102, $this->posY+$this->altoFila+1);
		$this->Cell(58,0,utf8_decode($datos_cliente['poblacion']),0,0,'L');

		$this->SetFont('Arial','',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0+102, $this->posY+($this->altoFila*2)+1);
		$this->Cell(58,0,utf8_decode($datos_cliente['provincia']),0,0,'L');

		
		$this->posY = $this->GetY()+$this->altoFila+2;
	}

	function detalle_cabecera_presupuesto() {
		$posX_Actual = $this->x0;

		$this->SetTextColor(0,0,128);
		$this->SetFont('Times','BI',11);

		$i=0;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode(''),0,0,'C');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode('Código'),0,0,'C');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode('Concepto'),0,0,'C');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode('Cantidad'),0,0,'C');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode('Precio'),0,0,'C');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode('Subtotal'),0,0,'C');

		$this->posY += 3;
		$this->SetDrawColor(0,0,128);
		$this->SetLineWidth(0.5);
		$this->SetXY($this->x0, $this->posY);
		$this->Line($this->x0, $this->posY, $this->anchoMax, $this->posY);
		$this->SetLineWidth(0.2);

		if($this->PageNo() > 1) {
			$this->posY = $this->get_posY()+$this->altoFila;
			$this->SetXY($this->x0, $this->posY);
		}
	}

	function detalle_datos_detalle_presupuesto($regDetallePresupuesto) {
		$posX_Actual = $this->x0;
		
		$this->posY += $this->altoFila;
		$this->SetFont('Arial','',8);

		$i=0;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode($regDetallePresupuesto['orden']),0,0,'C');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode($regDetallePresupuesto['codigo']),0,0,'C');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode($regDetallePresupuesto['producto']),0,0,'L');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode(number_format($regDetallePresupuesto['cantidad'],2,',','')),0,0,'R');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode(number_format($regDetallePresupuesto['precio'],2,',','')),0,0,'R');

		$posX_Actual += $this->anchoColsDetalle[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchoColsDetalle[$i],0,utf8_decode(number_format($regDetallePresupuesto['cantidad']*$regDetallePresupuesto['precio'],2,',','')),0,0,'R');

		// Decrementamos el número de productos pendientes por procesar
		$this->productosPendientes--;
	}
	
	function totales_presupuesto($baseImponible, $IVA) {
		$posX_Titulos = 120;
		$ancho_Titulos = 30;
		
		$posX_Valores = 155;
		$ancho_Valores = 30;
		
		$this->Ln();
		$this->posY += ($this->altoFila+1)*3;
		if($this->posY > 255) {
			$this->addPage();
			$this->posY = $this->y0;
			$this->setY($this->posY);
		}

		$this->SetFont('Times','BI',11);
		$this->SetTextColor(0,0,128);
		$this->SetXY($posX_Titulos, $this->posY);
		$this->Cell($ancho_Titulos,0,utf8_decode('Base Imponible:'),0,0,'R');

		$this->SetFont('Arial','',12);
		$this->SetTextColor(0,0,0);
		$this->SetXY($posX_Valores, $this->posY);
		$this->Cell($ancho_Valores,0,utf8_decode(number_format($baseImponible,2,',','.')).' '.EURO,0,0,'R');

		$this->Ln();
		$this->posY += $this->altoFila+1;
		$this->SetFont('Times','BI',11);
		$this->SetTextColor(0,0,128);
		$this->SetXY($posX_Titulos, $this->posY);
		$this->Cell($ancho_Titulos,0,utf8_decode('IVA:'),0,0,'R');

		$this->SetFont('Arial','',12);
		$this->SetTextColor(0,0,0);
		$this->SetXY($posX_Valores, $this->posY);
		$this->Cell($ancho_Valores,0,utf8_decode(number_format($IVA,2,',','.')).' '.EURO,0,0,'R');

		$this->Ln();
		$this->posY += $this->altoFila+1;

		$this->SetFont('Times','BI',11);
		$this->SetTextColor(0,0,128);
		$this->SetXY($posX_Titulos, $this->posY);
		$this->Cell($ancho_Titulos,0,utf8_decode('TOTAL:'),0,0,'R');

		$this->SetDrawColor(0,0,0);
		$this->SetFillColor(0,0,0);
		$this->Rect($posX_Valores+0.8, $this->posY-(($this->altoFila+1)/2)+0.8, $ancho_Valores, $this->altoFila+1, 'F');

		$this->SetDrawColor(0,0,0);
		$this->SetFillColor(255,255,255);
		$this->Rect($posX_Valores, $this->posY-(($this->altoFila+1)/2), $ancho_Valores, $this->altoFila+1, 'DF');

		$this->SetFont('Arial','',12);
		$this->SetTextColor(0,0,0);
		$this->SetXY($posX_Valores, $this->posY);
//		$this->Cell($ancho_Valores,0,utf8_decode(number_format($baseImponible+$IVA,2,',','.')),0,0,'R');
		$this->Cell($ancho_Valores,0,utf8_decode(number_format($baseImponible+$IVA,2,',','.')).' '.EURO,0,0,'R');
	}
	
	function observaciones_presupuesto($observaciones) {
		$posX_tabla = $this->x0;
		$posY_tabla = 40*($this->altoFila+1);

		$ancho_tabla = 90;
		
		$this->Ln();
		$this->posY += ($this->altoFila+1)*3;
		if($this->posY > $posY_tabla) {
			$this->addPage();
			$this->posY = $posY_tabla;
			$this->setY($this->posY);
		} else {
			$this->posY = $posY_tabla;
		}

/*		$this->SetDrawColor(0,0,0);
		$this->SetFillColor(255,255,255);
		$this->Rect($posX_tabla, $this->posY-(($this->altoFila+1)/2), $ancho_tabla, $alto_tabla, 'DF');*/

		$this->SetDrawColor(0,0,0);

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($posX_tabla, $this->posY);
		$this->MultiCell($ancho_tabla,$this->altoFila,utf8_decode('OBSERVACIONES:'),'LTR','L',0);

//		$this->Ln();
		$this->posY += $this->altoFila;
		$this->SetFont('Arial','',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($posX_tabla, $this->posY);
		$this->MultiCell($ancho_tabla,$this->altoFila,utf8_decode($observaciones),'LRB','L',0);
	}
	
	// FUNCIONES PARA LA COMPOSICIÓN DEL LISTADO DE STOCK DE PRODUCTOS
	function cabecera_listado_stock() {
		$this->SetFont('Arial','B',14);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0, $this->y0);
		$this->Cell(160,0,utf8_decode('LISTADO DE STOCK DE PRODUCTOS'),0,0,'C');

		$this->SetFont('Arial','B',10);
		$this->SetTextColor(0,0,0);
		$this->SetXY($this->x0, $this->y0+5);
		$this->Cell(160,0,utf8_decode(date('d/m/Y')),0,0,'C');
		
		$this->posY = $this->GetY();
	}

	function detalle_cabecera_listado_stock() {
		if($this->PageNo() == 1) {
			$this->set_posY(40);
		} else {
			$this->set_posY(20);
		}
		$posX_Actual = $this->x0;

		$this->SetTextColor(0,0,0);
		$this->SetFont('Arial','BI',10);

		$i=0;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchosTablaStock[$i],0,utf8_decode('CÓDIGO'),0,0,'C');

		$posX_Actual += $this->anchosTablaStock[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchosTablaStock[$i],0,utf8_decode('PRODUCTO'),0,0,'C');

		$posX_Actual += $this->anchosTablaStock[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchosTablaStock[$i],0,utf8_decode('CANTIDAD'),0,0,'C');

		$this->posY += 3;
		$this->SetDrawColor(128,128,128);
		$this->SetLineWidth(.5);
		$this->Line($this->x0, $this->posY, $this->anchoMax, $this->posY);

		$this->posY = $this->get_posY()+1;
	}

	function detalle_datos_listado_stock_productos($fill, $regProducto) {
		$posX_Actual = $this->x0;
		$altoFila = 6;
		$this->SetLineWidth(0.2);
		$this->SetFillColor(239);

		$this->SetTextColor(0,0,0);
		$this->SetFont('Arial','',10);

		$i=0;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchosTablaStock[$i],$altoFila,utf8_decode($regProducto['codigo']),'B',0,'C',$fill);

		$posX_Actual += $this->anchosTablaStock[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchosTablaStock[$i],$altoFila,utf8_decode($regProducto['producto']),'B',0,'L',$fill);

		$posX_Actual += $this->anchosTablaStock[$i];
		$i++;
		$this->SetXY($posX_Actual, $this->posY);
		$this->Cell($this->anchosTablaStock[$i],$altoFila,utf8_decode($regProducto['stock_actual']),'B',0,'R',$fill);
/*
		$this->posY += $altoFila;
		$this->SetDrawColor(128,128,128);
		$this->SetLineWidth(0.2);
		$this->Line($this->x0, $this->posY, $this->anchoMax, $this->posY);
		$this->SetLineWidth(0.2);
*/
		$this->posY = $this->get_posY()+$altoFila;

		if($this->posY > 255) {
			$this->addPage();
			$this->posY = $this->y0;
			$this->setY($this->posY);
		}
	}

}
	

?>
