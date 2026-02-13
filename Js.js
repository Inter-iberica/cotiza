// Escucha cuando se haga clic en el botón "Añadir Equipo"
$('#addEquipo').click(function() {
    var equipoId = $('#equipoSelect').val(); // Obtiene el ID del equipo seleccionado

    if (equipoId) {
        $.ajax({
            url: 'get_equipo_details.php',
            type: 'POST',
            data: { id: equipoId },
            success: function(response) {
                $('#equipoDetails').append(response); // Agrega el equipo a la tabla

                // Llamamos a la función para actualizar la suma total
                updateSumaTotal();
                updateTotalEquipos();

                // Guardar los datos en el input oculto
                guardarEquipos();
            }
        });
    }
});


// Función para actualizar el input oculto con los equipos añadidos
function guardarEquipos() {
    let equipos = [];
    
    // Suponiendo que cada fila añadida tiene una clase .equipo-item
    $('#equipoDetails .equipo-item').each(function() {
        equipos.push($(this).data('equipo')); // Obtener información del equipo
    });

    $('#equiposSeleccionados').val(JSON.stringify(equipos));
}


// Función para actualizar la suma total de técnicos, horas y gruax
function updateSumaTotal() {
    // Mantiene el valor actual de totalTecnicos sin modificarlo
    var totalTecnicos = parseInt($('#totalTecnicos').val()) || 0;
    var totalHoras = 0;
    var totalHoras1 = 0;
    var totalGruax = 0;

    // Recorremos cada fila de la tabla de equipos seleccionados
    $('#equipoDetails tr').each(function() {
        var horasPorEquipo = parseFloat($(this).find('.numeroEquipos').data('horas')) || 0;
        var gruaxPorEquipo = parseFloat($(this).find('.numeroEquipos').data('Grua2')) || 0;
        var numeroEquipos = parseInt($(this).find('.numeroEquipos').val()) || 0;

        // Solo calculamos horas y Gruax, sin tocar totalTecnicos
        totalHoras += horasPorEquipo * numeroEquipos;
        totalGruax += gruaxPorEquipo * numeroEquipos;
        totalHoras1 = totalHoras;
    });

    // No modificar totalTecnicos, solo se muestra el valor que el usuario haya ingresado
    $('#totalTecnicos').val(totalTecnicos);
    $('#totalHoras').text(totalHoras.toFixed(4));
    $('#totalHoras1').text(totalHoras1.toFixed(4));
    $('#totalGruax').text(totalGruax);
}




// Función para añadir un contenedor
$('#addContenedor').on('click', function() {
    var contenedorId = $('#equipoSelect2').val();
    if (contenedorId) {
        $.ajax({
            url: 'get_contenedor_details.php',
            type: 'POST',
            data: { id: contenedorId },
            success: function(response) {
                $('#contenedorDetails').append(response);
                updateTotalContenedores();
            }
        });
    } else {
        alert("Por favor, selecciona un contenedor.");
    }
});


function updateTotalEquipos() {
    var total = 0;

    // Recorre las filas de la tabla y calcula el total
    $('#equipoDetails tr').each(function() {
        var numeroEquipos = parseFloat($(this).find('.numeroEquipos').val()) || 0;
        var precio = parseFloat($(this).find('.precio').val()) || 0;
        var subtotal = numeroEquipos * precio;
        total += subtotal;

        // Actualiza el subtotal en la fila correspondiente
        $(this).find('.subtotal').text(subtotal.toFixed(4));
    });

    // Actualiza el valor total de las máquinas
    $('#totalMaquinas').text(total.toFixed(4));

    // Cálculo adicional: Porcentaje fijo del total de máquinas
    var porcentajeFijo = parseFloat($('#PorFijo').text()) || 0;

    // Si el valor está en porcentaje, convertir a decimal
    if (porcentajeFijo > 1) {
        porcentajeFijo = porcentajeFijo / 100;
    }

    var resultadoSeguro = total * porcentajeFijo * 1.5;
    $('#resultadoSeguro').text(resultadoSeguro.toFixed(4));

    // Cálculo de garantía (5% del total)
    var garant = total * 0.05 * 1.5;
    $('#garant').text(garant.toFixed(4)); // Actualiza el valor en el DOM

    console.log(`Garantía calculada: ${garant}`); // Muestra en consola para verificar
}



// Función para calcular el total de los contenedores
function updateTotalContenedores() {
    var total = 0;
    $('#contenedorDetails tr').each(function() {
        var cantidad = parseFloat($(this).find('.CANTIDAD').val()) || 0;
        var precio = parseFloat($(this).find('.PRECIO').val()) || 0;
        var subtotal = cantidad * precio;
        total += subtotal;
        $(this).find('.subtotal').text(subtotal.toFixed(4));
    });
    $('#totalContenedores').text(total.toFixed(4));
}

// Actualizar el total cuando se cambian los valores de "Cantidad" o "Precio" de los contenedores
$(document).on('input', '.CANTIDAD, .PRECIO', function() {
    updateTotalContenedores();
});

// Eliminar la fila de contenedor
$(document).on('click', '.deleteEquipo', function() {
    $(this).closest('tr').remove();
    updateTotalEquipos();
});

$(document).on('click', '.deleteContenedor', function() {
    $(this).closest('tr').remove();
    updateTotalContenedores();
});

// Guardar cambios de equipos
$(document).on('click', '.saveChanges', function() {
    $('#equipoDetails tr').each(function() {
        var equipoId = $(this).data('id');
        var numeroEquipos = $(this).find('.numeroEquipos').val();
        var precio = $(this).find('.precio').val();

        $.ajax({
            url: 'update_equipo.php',
            type: 'POST',
            data: {
                id: equipoId,
                numero_equipos: numeroEquipos,
                precio: precio
            },
            success: function(response) {
                alert('Cambios guardados exitosamente para el equipo ' + equipoId);
            }
        });
    });
});

// Guardar cambios de contenedores
$(document).on('click', '.saveChanges2', function() {
    $('#contenedorDetails tr').each(function() {
        var contenedorId = $(this).data('id');
        var cantidad = $(this).find('.CANTIDAD').val();
        var precio = $(this).find('.PRECIO').val();

        $.ajax({
            url: 'update_contenedor.php',
            type: 'POST',
            data: {
                id: contenedorId,
                CANTIDAD: cantidad,
                PRECIO: precio
            },
            success: function(response) {
                alert('Cambios guardados exitosamente para el contenedor ' + contenedorId);
            }
        });
    });
});


document.addEventListener("DOMContentLoaded", () => {
    // Obtener la fecha actual
    const hoy = new Date();
    const dia = String(hoy.getDate()).padStart(2, '0');
    const mes = String(hoy.getMonth() + 1).padStart(2, '0');
    const anio = hoy.getFullYear();
    const fechaHoy = `${dia}/${mes}/${anio}`;
    document.getElementById('fechaLabel').textContent = fechaHoy;

    // Función para actualizar la tabla con los datos del JSON
    async function actualizarConversiones() {
        try {
            // Supón que el JSON está almacenado localmente como "Cambio.js"
            const response = await fetch('Cambio.js');
            if (!response.ok) throw new Error('Error al obtener el archivo JSON');
            const data = await response.json();

            // Buscar el valor "EURO A PESOS"
            const euroAPesos = data.find(item => item.moneda === "PESO" && item.país === "EURO A PESOS");

            // Actualizar el valor en la celda "euroPesos"
            if (euroAPesos) {
                document.getElementById('euroPesos').textContent = euroAPesos.valor.toFixed(4);
            } else {
                console.error("No se encontró el valor para EURO A PESOS en el JSON.");
            }

            // Buscar los valores específicos del JSON para otras conversiones
            let tasaEuro = 0;
            let tasaDolar = 0;
            let tasaPesos = 0;
            let tasaPesosR = 0;

            data.forEach(item => {
                if (item.moneda === "Euro") tasaEuro = item.valor;
                if (item.moneda === "Dólar") tasaDolar = item.valor;
                if (item.moneda === "PESOE") tasaPesos = item.valor;
                
            });

            // Calcular las conversiones
            const dolarAPesos = tasaPesos.toFixed(4);
            const euroADolar = (1 / tasaEuro).toFixed(4);
            const dolarAEuro = tasaEuro.toFixed(4);
            const dolaresAEuros = Math.ceil(145 / tasaEuro);

            const dolaresAEuros2 = Math.ceil(200 / tasaEuro);

            const EuroapESOS1 = Math.ceil(dolarAPesos * tasaEuro);


            const pesos = 5100; // El valor en pesos mexicanos
            const pesosConvertidos = (pesos / dolarAPesos).toFixed(4); // Convertir esos dólares de vuelta a pesos
            const cincomil = (pesosConvertidos / dolarAEuro).toFixed(4);


            const pesos1 = 2100; // Otro valor en pesos mexicanos
            const pesosConvertidos1 = (pesos1 / dolarAPesos).toFixed(4); // Convertir esos dólares de vuelta a pesos
            const dosomil = (pesosConvertidos1 / dolarAEuro).toFixed(4);
            // Actualizar los valores en la tabla
            document.getElementById('dolarPesos').textContent = dolarAPesos;
            document.getElementById('euroDolar').textContent = euroADolar;
            document.getElementById('dolarEuro').textContent = dolarAEuro;
            document.getElementById('conversionDolaresAEuros').value = dolaresAEuros;
            document.getElementById('conversionDolaresAEuros2').value = dolaresAEuros2;
            document.getElementById('conversionDolaresAEuros3').value = cincomil;
            document.getElementById('conversionDolaresAEuros4').value = dosomil;
            document.getElementById('conversionDolaresAEuros5').textContent = cincomil;

        } catch (error) {
            console.error('Error al obtener los datos del archivo JSON:', error);
        }
    }

    // Llamar a la función para actualizar las conversiones
    actualizarConversiones();
});


//FUNCIONANDO NO MOVERLE AJJAJAJAJAJA

//Calculo la distancia de un estado a otro
function initAutocomplete() {
    var origen = new google.maps.places.Autocomplete(document.getElementById('origen'));
    var destino = new google.maps.places.Autocomplete(document.getElementById('destino'));
}

function calcularDistancia() {
    var service = new google.maps.DistanceMatrixService();
    var origen = document.getElementById('origen').value;
    var destino = document.getElementById('destino').value;

    service.getDistanceMatrix({
        origins: [origen],
        destinations: [destino],
        travelMode: 'DRIVING',
        unitSystem: google.maps.UnitSystem.METRIC
    }, function(response, status) {
        if (status === 'OK') {
            var distancia = response.rows[0].elements[0].distance.text;
            // Eliminar separadores de miles
            distancia = distancia.replace(/\./g, ''); // Elimina puntos
            document.getElementById('resultadoDistanciaS').value = distancia;
document.getElementById('resultadoDistanciaS').dispatchEvent(new Event('input'));


        } else {
            alert('Error al calcular la distancia: ' + status);
        }
    });
}


google.maps.event.addDomListener(window, 'load', initAutocomplete);






function calcularTotal() {
    // Obtener los valores de los inputs
    const precio1 = parseFloat(document.getElementById("conversionDolaresAEuros").value) || 0;
    const cantidad1 = parseFloat(document.getElementById("valor1").value) || 1;
    const precio2 = parseFloat(document.getElementById("conversionDolaresAEuros2").value) || 0;
    const cantidad2 = parseFloat(document.getElementById("valor2").value) || 1;
    const precio3 = parseFloat(document.getElementById("conversionDolaresAEuros4").value) || 0;
    const cantidad3 = parseFloat(document.getElementById("valor4").value) || 1;
    const precio4 = parseFloat(document.getElementById("conversionDolaresAEuros3").value) || 0;
    const cantidad4 = parseFloat(document.getElementById("valor3").value) || 1;



    // Realizar el cálculo y redondear hacia arriba
    const total1 = Math.ceil(precio1 * cantidad1);
    const total2 = Math.ceil(precio2 * cantidad2);
    const total3 = Math.ceil(precio3 * cantidad3);
    const total4 = Math.ceil(precio4 * cantidad4);


    // Colocar el total en las celdas correspondientes
    document.getElementById("total1").textContent = total1.toFixed(2);
    document.getElementById("total2").textContent = total2.toFixed(2);
    document.getElementById("total3").textContent = total3.toFixed(2);
    document.getElementById("total4").textContent = total4.toFixed(2);
    document.getElementById("total5").textContent = total4.toFixed(2);

    // Sumar el total general
    const totalGeneral = total1 + total2 + total3;
    document.getElementById("totalGeneral").textContent = totalGeneral.toFixed(4);
}

function calcularTotalGastos() {
    var nuevoResultado = parseFloat(document.getElementById("nuevoResultado").innerText) || 0;
    var nuevoResultado2 = parseFloat(document.getElementById("nuevoResultado2").innerText) || 0;
    var resultadoManoObra = parseFloat(document.getElementById("resultadoManoObra").innerText) || 0;
    var nuevoResultado3 = parseFloat(document.getElementById("nuevoResultado3").innerText) || 0;
    var nuevoResultado4 = parseFloat(document.getElementById("nuevoResultado4").innerText) || 0;
    var Totalgarant = parseFloat(document.getElementById("garant").innerText) || 0;

    var total = nuevoResultado + nuevoResultado2 + resultadoManoObra + nuevoResultado3 + nuevoResultado4;

    var totalFormateado = total.toLocaleString('de-DE', {
        style: 'currency',
        currency: 'EUR'
    });

    document.getElementById("totalGastosFueretes").innerHTML = totalFormateado;
}

function calcularSumatoriaGlobal() {
    var totalGastosFueretes = parseFloat(document.getElementById("totalGastosFueretes").innerText) || 0;
    var TGXIAE = parseFloat(document.getElementById("TGXIAE").innerText) || 0;
    var resultccmion2 = parseFloat(document.getElementById("resultccmion2").innerText) || 0;
    var garantiasss = parseFloat(document.getElementById("garant").innerText) || 0;
    var result18 = parseFloat(document.getElementById("result18").innerText) || 0;
    var result19 = parseFloat(document.getElementById("result19").innerText) || 0;

    var sumatoriaglobal = Math.ceil(totalGastosFueretes + TGXIAE + resultccmion2 + result18 + result19 + garantiasss);

    var totalFormateado2 = sumatoriaglobal.toLocaleString('de-DE', {
        style: 'currency',
        currency: 'EUR'
    });

    document.getElementById("sumatoriaGlobalDisplay").innerHTML = totalFormateado2;

    calcularSumatoriaTotal(totalGastosFueretes, sumatoriaglobal);
}
function calcularSumatoriaTotal() {
    // Obtener los valores de los elementos HTML
    var totalGastosFueretes = document.getElementById("totalGastosFueretes").innerText.replace(/[^\d,.-]/g, "");
    var sumatoriaGlobalDisplay = document.getElementById("sumatoriaGlobalDisplay").innerText.replace(/[^\d,.-]/g, "");

    // Convertir el formato de número de "22.564,10 €" a "22564.10"
    totalGastosFueretes = totalGastosFueretes.replace(".", "").replace(",", ".");
    sumatoriaGlobalDisplay = sumatoriaGlobalDisplay.replace(".", "").replace(",", ".");

    // Convertir las cadenas a flotantes
    var totalGastos = parseFloat(totalGastosFueretes) || 0;
    var sumatoriaGlobal = parseFloat(sumatoriaGlobalDisplay) || 0;

    // Sumar los dos valores
    var sumatoriaTotal = totalGastos + sumatoriaGlobal;

    // Formatear el resultado como moneda, con coma como separador de miles
    var totalFormateado = sumatoriaTotal.toLocaleString('de-DE', {
        style: 'currency',
        currency: 'EUR'
    });

    // Mostrar el resultado en el HTML
    document.getElementById("sumatoriaTotalDisplay").innerHTML = totalFormateado;
}





// Funcion en donde imprimire las cosas// Funcion en donde imprimire las cosas
function printSelectedContent() {
    // Obtén los valores de los elementos importantes
   
    const sumatoriaGlobal = `
        <div class="mt-4 text-center">
            <h4 style="font-weight: bold;">GASTOS TOTALES</h4>
            <p style="font-size: 4em; color:rgb(255, 0, 55);">
                ${document.getElementById('sumatoriaTotalDisplay').outerHTML}
                
            </p>
        </div>`;

    const precioLista = `
        <div class="mt-4 text-center">
            <h4 style="font-weight: bold;">PRECIO DE LISTA ISTOBAL</h4>
            <p style="font-size: 4em; color:rgb(255, 0, 55);">
                  ${(parseFloat(document.getElementById('totalMaquinas').innerText) || 0).toLocaleString('de-DE', {
                style: 'currency',
                currency: 'EUR'
            })}
            </p>
        </div>`;
    
    const tablesToPrint = document.querySelectorAll('.print-table'); // Tablas seleccionadas

    // Cliente
    const inputElementCliente = document.getElementById('Cliente');
    const inputValueCliente = inputElementCliente ? inputElementCliente.value : '';
    const inputHTMLCliente = `
        <div class="mt-4 text-center">
    
          
        </div>`;
// Usuario
const inputUsuario = document.getElementById('username');
const usuarioValue = inputUsuario ? inputUsuario.innerText : 'Desconocido';
const usuarioHTML = `
    <div class="mt-4 text-center">
        <p style="font-size: 1.1em;">Usuario: ${usuarioValue}</p>
    </div>`;

    // Cotización
    const inputElementCotizacion = document.getElementById('Cotizacion');
    const inputValueCotizacion = inputElementCotizacion ? inputElementCotizacion.value : '';
    const inputHTMLCotizacion = `
        <div class="mt-4 text-center">
            
        </div>`;


    // Domicilio
    const inputDomicilio = document.getElementById('DomicilioCliente');
    const domicilioValue = inputDomicilio ? inputDomicilio.value : '';
    const domicilioHTML = `
        <div class="mt-4 text-center">
           
        </div>`;

    // Versión de Cotización
    const inputCotizacionVersion = document.getElementById('CotizacionVersion');
    const cotizacionVersionValue = inputCotizacionVersion ? inputCotizacionVersion.value : '';
    const cotizacionVersionHTML = `
        <div class="mt-4 text-center">
           
       </div>`;

    // Fecha de Cotización
    const inputFechaCotizacion = document.getElementById('FechaCoti');
    const fechaCotizacionValue = inputFechaCotizacion ? inputFechaCotizacion.value : '';
    const fechaCotizacionHTML = `
        <div class="mt-4 text-center">
          
        </div>`;

        
        
        
    // Fecha
    const fechaLabel = document.getElementById('fechaLabel');
    const fechaValue = fechaLabel ? fechaLabel.innerText : '';
    const fechaHTML = `
        <div class="mt-4 text-RIGHT">
               <p style="font-size: 1.1em;">${usuarioHTML}</p>
            <p style="font-size: 1.1em;">Fecha de cotizacion: ${fechaValue}</p>
            <p style="font-size: 1.1em;">Cotizacion :${inputValueCotizacion}</p>
               <p style="font-size: 1.1em;">Cliente : ${inputValueCliente}</p>
              
                 <p style="font-size: 1.1em;">Domicilio : ${domicilioValue}</p>
                    <p style="font-size: 1.1em;">Versión de Cotización: ${cotizacionVersionValue}</p>
        <p style="font-size: 1.1em;"> Fecha de Cotización: ${fechaCotizacionValue}</p>
           
        </div>`;
    // Genera el contenido a imprimir
    let contentToPrint = `
        <div class="container">
            <div class="row mb-4">`;

    tablesToPrint.forEach((table) => {
        contentToPrint += `
          <div class="col-12">${fechaHTML}</div>
          <div class="col-12">${inputHTMLCliente}</div>
             
                <div class="col-12">${inputHTMLCotizacion}</div>
               
                <div class="col-12">${domicilioHTML}</div>
                <div class="col-12">${cotizacionVersionHTML}</div>
                <div class="col-12">${fechaCotizacionHTML}</div>
            <div class="col-12">
                <div class="table-responsive">
                    ${table.outerHTML}
                </div>
            </div>`;
    });

    contentToPrint += `
            </div>
            <div class="row">
           
                <div class="col-12 text-center" style="font-size: 4em; color:rgb(255, 0, 55);">${sumatoriaGlobal}</div>
                <div class="col-12" text-center>${precioLista}</div>
                
            </div>
        </div>`;

    // Crea un nuevo documento para la impresión
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>Impresión</title>
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        margin: 20px;
                        color: #333;
                        line-height: 1.5;
                    }
                    h4, h5 {
                        font-size: 1.5rem;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                    }
                    th, td {
                        border: 1px solid #ddd;
                        padding: 8px;
                    }
                    th {
                        background-color: #f8f9fa;
                        text-align: left;
                    }
                    .table-responsive {
                        margin-bottom: 20px;
                    }
                    @media print {
                        body {
                            margin: 10px;
                            font-size: 9px;
                        }
                        h4, h5 {
                            font-size: 1.2rem;
                        }
                        p {
                            font-size: 1rem;
                        }
                        table {
                            font-size: 0.9rem;
                        }
                    }
                </style>
            </head>
            <body>
                ${contentToPrint}
                <br><br>
               <p style="font-size: 1.3em; color:rgb(255, 0, 55);">   Nota: No se incluyen levantamientos arquitectónicos ni supervisión de obra. Precios sujetos a cambio tras la confirmación del pedido.    </p>   
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}

