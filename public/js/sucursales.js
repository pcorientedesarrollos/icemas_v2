$(function() {
   //  alert('probando script');
     $('#id_cliente').on('change',onCambioCliente,);
     $('#id_sucursal').on('change',onCambioSucursal,);

 });

 function onCambioCliente(){
    console.log('cambio cliente');
    var cliente_id = $(this).val();
    $.get('/clientes/'+cliente_id+'/branch', function (data) {
        var html_select= '<option value="">Seleccione una Sucursal</option>'
        for (var i=0; i<data.length; ++i)
            html_select += '<option value="'+data[i].id_sucursal+'">'+data[i].nombre+'</option>'
        $('#id_sucursal').html(html_select);
    });
 }

 function onCambioSucursal(){
    console.log('cambio sucursal');
    var sucursal_id = $(this).val();
    if(sucursal_id) {
        $.get('/sucursales/'+sucursal_id+'/equipos', function (data) {
            var html_select = '<option value="">Seleccione un Equipo</option>';
            for (var i=0; i<data.length; ++i) {
                html_select += '<option value="'+data[i].id_equipo+'">'+data[i].nombre+'</option>';
            }
            $('#id_equipo').html(html_select);
        });
    } else {
        $('#id_equipo').html('<option value="">Seleccione un Equipo</option>');
    }
}



