$(document).ready(function(){
    var valor=$(".disabled").attr("disabled","disabled"); 
    $('.selectpicker').select2();   
});

function validateColorRed(estado, element) {
    if(estado === 1){ // Color Rojo
        $(element).attr('style','border: 1px solid #ce3030 !important');
    }else{
        $(element).removeAttr('style');
    }
}

function validateCamposOriginal(param) {
    console.log('parametro: '+param.attr('id'));
    if(param.is("select") ){
        var validate_param = '0';
        if(param.val() === '0'){
            $('#'+param.attr('id')).attr('style','border: 1px solid #ce3030 !important');
            return false;
        }else{
            $('#'+param.attr('id')).removeAttr('style');
            return true;
        }
    }

    if(param.is("textarea")){
        var validate_param = '0';

        if(param.val().trim().length == 0){
            $('#'+param.attr('id')).attr('style','border: 1px solid #ce3030 !important');
            return false;
        }else{
            $('#'+param.attr('id')).removeAttr('style');
            return true;
        }
    }


    if(param.is("input")){
        var validate_param = "";
        var id =param.attr('id')+'';
        if(param.val() === "0" || param.val().trim().length == 0){
            $('#'+param.attr('id')).attr('style','border: 1px solid #ce3030 !important');
            return false;
        }else{
            $('#'+param.attr('id')).removeAttr('style');
            return true;
        }
    }
}

function validateCamposNumerico(param) {
    if(param.is("input")){
        var validate_param = "";
        if( param.val().trim().length == 0){
            $('#'+param.attr('id')).attr('style','border: 1px solid #ce3030 !important');
            return false;
        }else{
            $('#'+param.attr('id')).removeAttr('style');
            return true;
        }
    }
}

function validateEmail(email) {
    var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(String(email).toLowerCase());
}

function ListaPersonas() {
    var data_id = $("#btnListaPersonas").attr('data-id');
    var tipopersona = "";
    if(data_id==1){
        tipopersona = "cliente_potencial";
        $("#btnListaPersonas").attr('data-id',2)
        $("#btnListaPersonas").text("Inversionista");
        $("#titleListaPersonas").text("Cliente Potencial");
        $("#buscarpersona").attr('data-type',4);
    }else{
        tipopersona = "inversionista";
        $("#btnListaPersonas").attr('data-id',1)
        $("#btnListaPersonas").text("Cliente Potencial");
        $("#titleListaPersonas").text("Inversionista");
        $("#buscarpersona").attr('data-type',2);
    }
    $.ajax({
        type: "get", 
        url: "listPersonas",
        data: {
            '_token': $('input[name=_token]').val(),
            'tipopersona':tipopersona,
        },
            
        error: function(xhr, textStatus, errorThrown){
            $(".spinner-load").css("display", "flex");
        },
        beforeSend: function(){
            $(".spinner-load").css("display", "flex");
        },
        success: function(data){
            console.log(data);
            $(".spinner-load").css("display", "none");
            var personas = data;
            //personas.forEach(rowPersonas);
            var i=0
            var contenido = personas.map(function (persona) {
                i++;
                return '<tr class="ergo-border-top-width">'+
                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 rounded-l-lg border-b-1 ergo-bg-white"  style="border-right-width: 2px; border-color: transparent; width:60px" colspan="2"><p class="text-center text-gray-900 whitespace-no-wrap">'+(i)+'</p></td>'+
                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  style="border-right-width: 2px; border-color: transparent; width:580px;" colspan="2"><p class="text-left text-gray-900 whitespace-no-wrap">'+persona.nombre+' '+persona.apellidos+'</p></td>'+
                //'<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  style="border-right-width: 2px; border-color: transparent; width:480px;" colspan="2"><p class="text-center text-gray-900 whitespace-no-wrap"></p></td>'+
                //'<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  style="border-right-width: 2px; border-color: transparent; width:480px;" colspan="2"><p class="text-center text-gray-900 whitespace-no-wrap">'+persona.documentoidentidad+'</p></td>'+
                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  style="border-right-width: 2px; border-color: transparent; width:480px" colspan="2"><p class="text-center text-gray-900 whitespace-no-wrap">'+persona.celular+'  - '+persona.telefono+'</p></td>'+
                '<td class="px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  style="border-right-width: 2px; border-color: transparent; width:500px" colspan="2"><p class="text-center text-gray-900 whitespace-no-wrap">'+persona.correoelectronico+'</p></td>'+
                '<td class="justify-center px-3 py-3 text-sm tracking-wider border-gray-200 border-b-1 ergo-bg-white"  style="border-right-width: 2px; border-color: transparent; width:550px" colspan="2">'+
                    '<a id="actualizar_inversionista" class="" data-id="'+persona.id+'"  href="/inversionista/editar/'+persona.id+'">'+
                        '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">'+
                            '<path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>'+
                            '<path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/>'+
                        '</svg>'+
                    '</a>'+
                '</td>'+
            '</tr>';
              });
            
            $("#listaPersonas").html(contenido);
        }
    });
}

function round(num) {
    var m = Number((Math.abs(num) * 100).toPrecision(15));
    return Math.round(m) / 100 * Math.sign(num);
}