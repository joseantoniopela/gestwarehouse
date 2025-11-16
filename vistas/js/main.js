$(document).ready(function(){

	/*  Show/Hidden Submenus */
	$('.nav-btn-submenu').on('click', function(e){
		e.preventDefault();
		var SubMenu=$(this).next('ul');
		var iconBtn=$(this).children('.fa-chevron-down');
		if(SubMenu.hasClass('show-nav-lateral-submenu')){
			$(this).removeClass('active');
			iconBtn.removeClass('fa-rotate-180');
			SubMenu.removeClass('show-nav-lateral-submenu');
		}else{
			$(this).addClass('active');
			iconBtn.addClass('fa-rotate-180');
			SubMenu.addClass('show-nav-lateral-submenu');
		}
	});

	/*  Show/Hidden Nav Lateral */
	$('.show-nav-lateral').on('click', function(e){
		e.preventDefault();
		var NavLateral=$('.nav-lateral');
		var PageConten=$('.page-content');
		if(NavLateral.hasClass('active')){
			NavLateral.removeClass('active');
			PageConten.removeClass('active');
		}else{
			NavLateral.addClass('active');
			PageConten.addClass('active');
		}
	});

	/* Campos clase numerico tecla de '.' se cambia por ',' */
	$('input').on('keydown', function(e) {
		if(document.all) {
			if(e.keyCode == 110 || e.keyCode == 188) {
				e.preventDefault();
				if($(this).val() != "" && $(this).val().indexOf(",") == -1) {
					$(this).val($(this).val()+",");
				}
			}
		} else {
			if(e.which == 110 || e.which == 188) {
				e.preventDefault();
				if($(this).val() != "" && $(this).val().indexOf(",") == -1) {
					$(this).val($(this).val()+",");
				}
			}
		}
		return;
	});
});

(function($){
    $(window).on("load",function(){
        $(".nav-lateral-content").mCustomScrollbar({
        	theme:"light-thin",
        	scrollbarPosition: "inside",
        	autoHideScrollbar: true,
        	scrollButtons: {enable: true}
        });
        $(".page-content").mCustomScrollbar({
        	theme:"dark-thin",
        	scrollbarPosition: "inside",
        	autoHideScrollbar: true,
        	scrollButtons: {enable: true}
        });
    });
})(jQuery);

$(function(){
  $('[data-toggle="popover"]').popover()
});

function lanzar_busqueda(url, pagina, campo_orden, criterio_orden) {
	let split_url = url.split("/");
	let mto = split_url[split_url.length-1].split("-")[0];
	let fecha_inicio = "";
	let fecha_final = "";
	let estado_factura = "";
	let ejercicio = "";
	let familia = "";
	let almacenable = "";
	
	switch(mto) {
		case "product": {
			familia =  $("#busqueda_familia").val().replace(new RegExp(' ', 'g'), '/');
			almacenable =  $("#busqueda_almacenable").val().replace(new RegExp(' ', 'g'), '/');
		} break;
		case "stock": {
			fecha_inicio = $("#busqueda_inicio_stock").val().replace(new RegExp(' ', 'g'), '/');
			fecha_final = $("#busqueda_final_stock").val().replace(new RegExp(' ', 'g'), '/');
		} break;
		case "delivery":{
			ejercicio = $("#busqueda_ejercicio").val().replace(new RegExp(' ', 'g'), '/');
			ejercicio = $("#busqueda_ejercicio").val().replace(new RegExp(' ', 'g'), '/');
			fecha_inicio = $("#busqueda_inicio_albaran").val().replace(new RegExp(' ', 'g'), '/');
			fecha_final = $("#busqueda_final_albaran").val().replace(new RegExp(' ', 'g'), '/');
		} break;
		case "invoice": {
			ejercicio = $("#busqueda_ejercicio").val().replace(new RegExp(' ', 'g'), '/');
			fecha_inicio = $("#busqueda_inicio_factura").val().replace(new RegExp(' ', 'g'), '/');
			fecha_final = $("#busqueda_final_factura").val().replace(new RegExp(' ', 'g'), '/');
			estado_factura = $("#busqueda_estado_factura").val().replace(new RegExp(' ', 'g'), '/');
		} break;
		default: break;		
	}

	let busqueda = $("#inputSearch").val().replace(new RegExp(' ', 'g'), '/');
	let expreg = new RegExp(/^[A-Za-z0-9áéíóúÁÉÍÓÚñÑ().,#ºª\-\/]+$/g);
	
	if(busqueda != "" && !expreg.test(busqueda)) {
		Swal.fire({
			title: 'Ocurrió un error',
			text: 'El campo de búsqueda contiene caracteres no permitidos',
			type: 'error',
			confirmButtonText: 'Aceptar'
		});
	} else {
		let extra_busqueda = "";
		let cadena_busqueda = "";
		if(ejercicio != "") {
			extra_busqueda += "y";
			cadena_busqueda += ejercicio+"/";
		}
		if(fecha_inicio != "" || fecha_final != "") {
			extra_busqueda += "f";
			cadena_busqueda += fecha_inicio+"/"+fecha_final+"/";
		}
		if(estado_factura != "") {
			extra_busqueda += "e";
			cadena_busqueda += estado_factura+"/";
		}
		if(familia != "") {
			extra_busqueda += "m";
			cadena_busqueda += familia+"/";
		}
		if(almacenable != "") {
			extra_busqueda += "s";
			cadena_busqueda += almacenable+"/";
		}
//		console.log("Busqueda = "+busqueda);
//		console.log("Encode = "+encodeURIComponent(busqueda));
//		alert("Encode = "+encodeURIComponent(busqueda));
//		url = url+"/"+extra_busqueda+"1/"+campo_orden+"/"+criterio_orden+"/"+cadena_busqueda+encodeURIComponent(busqueda);
		url = url+"/"+extra_busqueda+"1/"+campo_orden+"/"+criterio_orden+"/"+cadena_busqueda+busqueda;
		location.href = url;
	}
	//location.href = url+"/1/"+campo_orden+"/"+criterio_orden+"/"+busqueda;
}
