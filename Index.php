
<?php


session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">

    <title>Equipos</title>
    <style>
        #tablaGastos {
            display: none;
        }
        .zoom-container {
    position: relative;
    overflow: hidden;
    cursor: zoom-in;
  }

  .zoom-image {
    transition: transform 0.3s ease;
    width: 100%;
    max-width: 100%;
  }

  .zoom-container:hover .zoom-image {
    transform: scale(2); /* Puedes ajustar el nivel de zoom */
    transform-origin: center center;
  }

  /* Para que el zoom siga al mouse */
  .zoom-container:hover .zoom-image {
    pointer-events: none;
  }

  .zoom-container {
    height: auto;
  }

  .zoom-container:hover .zoom-image {
    transform-origin: var(--mouse-x, 50%) var(--mouse-y, 50%);
  }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC5ekQw2bbh6yqTNEA8_K3J1mdPZt9oL4s&libraries=places"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
</head>
<body>
    <div>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <a class="navbar-brand" href="#">Bienvenido, <?php echo htmlspecialchars($_SESSION['username']); ?>!</a>



    <div class="collapse navbar-collapse" id="navbarTogglerDemo03">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#fullScreenModal">Equipos</a>
        </li>


        <li class="nav-item">
          <a class="nav-link" href="#" onclick="verificarContraseña()">Add Equipos</a>
        </li>


      
        <li class="nav-item">
          
        <button id="calcularBtnNuevo"  class="btn btn-primary">Calcular Conversiones</button>
             <!-- Botón para guardar el estado actual -->
<button id="guardarEstado" class="btn btn-success">Guardar Cotización</button>

<!-- Botón para listar cotizaciones guardadas -->
<button id="listarCotizaciones" class="btn btn-primary">Ver Cotizaciones Guardadas</button>
       
                  </li>
      </ul>

 
      <form class="d-flex">
    
      <a href="logout.php">Cerrar sesión </a>
      </form>
    </div>
  </div>
</nav>


    </div>

<div class="container mt-5" >
    <!-- Botón para abrir el modal -->


<!-- Modal de pantalla completa -->
<div class="modal fade" id="fullScreenModal" tabindex="-1" aria-labelledby="fullScreenModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
       


            <div class="modal-header">
                <h5 class="modal-title" id="fullScreenModalLabel">Selector de Equipos y Contenedores</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Contenido original en la pestaña modal -->
                <div class="container mt-5">
                    <h3>Selector de Equipos y Contenedores</h3>
                    <div class="row">
                        <!-- Columna para Equipos -->
                        <div class="col-md-6">
                            <h4>Equipo</h4>
                            <form>
                                <div class="mb-3">
                                <select id="equipoSelect" class="form-select">
    <option selected disabled>Selecciona un equipo</option>
    <?php
    include 'connector.php';

    // Ordenar los equipos por 'code' en orden alfabético
    $sql = "SELECT id, code, Equipo FROM equipos ORDER BY code ASC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<option value='" . $row['id'] . "'>" . $row['code'] . " | " . $row['Equipo'] . "</option>";
        }
    }

    $conn->close();
    ?>
</select>

                                </div>
                                <button type="button" id="addEquipo" class="btn btn-success">Añadir Equipo</button>
         

                            </form>

                            <h5>Equipos Seleccionados</h5>
                            <ul id="equipoList"></ul> <!-- Lista para equipos -->
                            <table class="table mt-3">
                                <thead>
                                    <tr>
                                        <th>Equipo</th>
                                        <th>Número de Equipos</th>
                                        <th>Precio</th>
                                        <th>Total</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="equipoDetails">
                                    <!-- Los datos de los equipos seleccionados se cargarán aquí -->
                                </tbody>
                            </table>

                            <div class="mt-3">
                                <h4>PRECIO DE LISTA ISTOBAL: <span id="totalMaquinas">0</span></h4>
                                <h4>Total Horas: <span id="totalHoras">0</span></h4>
                                <h4>Total Técnicos: <input type="text" id="totalTecnicos" value="2" ></h4>


                            </div>
                        </div>

                        <!-- Columna para Contenedores -->
                        <div class="col-md-6">
                            <h4>Contenedor</h4>
                            <form>
                                <div class="mb-3">
                                    <select id="equipoSelect2" class="form-select">
                                        <option selected disabled>Selecciona un contenedor</option>
                                        <?php
                                        include 'connector.php';
                                        $sql = "SELECT ID, TIPO FROM contenedores ";
                                        $result = $conn->query($sql);
                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                echo "<option value='" . $row['ID'] . "'>" . $row['TIPO'] . "</option>";
                                            }
                                        }
                                        $conn->close();
                                        ?>
                                    </select>
                                </div>
                                <button type="button" id="addContenedor" class="btn btn-success">Añadir Contenedor</button>
                            </form>

                            <h5>Contenedores Seleccionados</h5>
                            <ul id="contenedorList"></ul> <!-- Lista para contenedores -->
                            <table class="table mt-3">
                                <thead>
                                    <tr>
                                        <th>Tipo</th>
                                        <th>Cantidad</th>
                                        <th>Precio</th>
                                        <th>Total</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="contenedorDetails">
                                    <!-- Los datos de los contenedores seleccionados se cargarán aquí -->
                                </tbody>
                            </table>

                            <div class="mt-3">
                               
                            </div>
 <!-- Los datos de los contenedores seleccionados se cargarán aquí -->

 <div class="container my-4 text-center">
  <h4 class="mb-3">Tabla Estimada de Contenedor por Modelo de Máquina</h4>
  <div class="zoom-container">
    <img src="img/image.png" alt="Tabla de contenedores por modelo" class="img-fluid rounded shadow zoom-image">
  </div>
  <p class="text-muted mt-2 small">
    <strong>NOTA:</strong> El tipo y cantidad de contenedor puede variar dependiendo las referencias complementarias que se incluyan.
  </p>
</div>

<!-- Termina la tab -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<p id="username" style="display: none;"><?php echo htmlspecialchars($_SESSION['username']); ?></p>





<!-- Bootstrap 5 JavaScript; asegúrate de incluirlo en tu proyecto -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>

    <div class="container-fluid">
        <div class="row">

       <!-- Primera tabla -->
       <div class="col-6">
                <table class="table table-striped table-hover table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">CAMBIO DE DIVISA</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="col">Fecha</th>
                            <td><label id="fechaLabel">1</label></td>
                        </tr>
                        <tr>
                            <th scope="row">EURO A PESOS</th>
                            <td id="euroPesos">2</td> 
                        </tr>
                        <tr>
                            <th scope="row">DOLAR A PESOS</th>
                            <td id="dolarPesos" colspan="2">2</td>
                        </tr>
                        <tr>
                            <th scope="row">EURO A DOLAR</th>
                            <td id="euroDolar" colspan="2">2</td>
                        </tr>
                        <tr>
                            <th scope="row">DOLAR A EURO</th>
                            <td id="dolarEuro" colspan="2">2</td>
                        </tr>
                    </tbody>
                </table>
            </div>

<!-- Espacio en blanco -->
        <div class="col-6 col-sm-3">
<div class="input-group mb-3">

<input type="date" class="form-control" placeholder="Fecha Cotizacion" aria-label="FechaCoti" aria-describedby="basic-addon1" id="FechaCoti">

<input type="text" class="form-control" placeholder="Cliente" aria-label="Cliente" aria-describedby="basic-addon1" id="Cliente">

<input type="text" class="form-control" placeholder="Cotizacion" aria-label="Cotizacion" aria-describedby="basic-addon1" id="Cotizacion">

<input type="text" class="form-control" placeholder="Domicilio" aria-label="Domicilio" aria-describedby="basic-addon1" id="DomicilioCliente">


<input type="text" class="form-control" placeholder="CotizacionV" aria-label="CotizacionV" aria-describedby="basic-addon1" id="CotizacionVersion">

</div>
                <div style="min-height: 150px; margin-top: 20px; margin-bottom: 20px;">
                    <label for="origen">Origen:</label>
                    <input id="origen" type="text" placeholder="Ingresa el lugar de origen">

                    <br><br>

                    <label for="destino">Destino:</label>
                    <input id="destino" type="text" placeholder="Ingresa el lugar de destino">

                    <br><br>

                    <button onclick="calcularDistancia()" class="btn btn-success">Calcular Kilometraje</button>

                  
                </div>
                <div class="input-group mb-3">
                <div class="d-flex align-items-center justify-content-between mt-3">
                <ul id="listaCotizaciones" class="list-group">
    <select id="select" name="select">
        <option value="opcion1">Opción 1</option>
        <option value="opcion2">Opción 2</option>
        <option value="opcion3">Opción 3</option>
    </select>
    <!-- Agregar más opciones si es necesario -->
</select>

            </div>
</div>
                
            </div>    
                                              
        
            <!-- Primera tabla -->
            <div class="col-6">
            <table class="table table-striped table-hover"> 
        <thead>
            <tr>
                <th scope="col">CONCEPTOS</th>
                <th>PRECIO €</th>
                <th>Unidad</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th scope="col">Liberación BL 145 USD</th>
                <td><input type="text" id="conversionDolaresAEuros" class='form-control' oninput="calcularTotal()"></td>
                <td><input type="number" value="1" class='form-control' id="valor1" oninput="calcularTotal()"></td>
                <td><span id="total1"></span></td>                
            </tr>
            <tr>
                <th scope="row">Demoras 200 USD X día</th>
                <td><input type="text" id="conversionDolaresAEuros2" class='form-control' oninput="calcularTotal()"></td>
                <td><input type="number" value="2" class='form-control' id="valor2" oninput="calcularTotal()"></td>
                <td><span id="total2"></span></td>  
            </tr>
            <tr>
                <th scope="row">Almacenaje/2100MXN</th>
                <td><input type="text" id="conversionDolaresAEuros4" class='form-control' oninput="calcularTotal()"></td>
                <td><input type="number" value="2" class='form-control' id="valor4" oninput="calcularTotal()"></td>
                <td><span id="total3"></span></td>  
            </tr>
            <tr style="display: none;">
                <th scope="col">Honorarios AA ($5100/pesos)</th>
                <td><input type="text" id="conversionDolaresAEuros3" class='form-control' oninput="calcularTotal()"></td>
                <td><input type="number" value="1" class='form-control' id="valor3" oninput="calcularTotal()"></td>
                <td><span id="total4"></span></td>  
            </tr>
            <tr>
                <td colspan="3"><strong>Total General</strong></td>
                <td><span id="totalGeneral"></span></td>
            </tr>
        </tbody>
    </table>
            </div>

            <!-- Segunda tabla -->
            <div class="col-6">
                <table class="table table-striped table-bordered">
                    <thead class="table-header">
                        <tr>
                            <th scope="col">GASTOS DE IMPORTACIÓN: GASTOS FLETES, PORTES, (IBL >>> IIB)</th>
                            <th scope="col"></th>
                            <th scope="col"></th>
                            <th scope="col"></th>
                            <th scope="col"></th>
                            <th scope="col">EUROS</th>
                            <th scope="col">%</th>
                            <th scope="col">%</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Flete Marítimo contenedores</td>
                            <td></td>
                            <td class="text-right"></td>
                            <td></td>
                            <td></td>
                            <td class="text-right" id="totalContenedores"></td>
                            <td id="PORU"></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Gastos de importación hasta León</td>
                            <td></td>
                            <td></td>
                            <td class="highlight text-right"></td>
                            <td></td>
                            <td id="GastImpLeon1"></td>
                            <td id="PORD"></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Honorarios AA</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td id="total5"></td>
                            <td id="PORT"></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Seguros</td>
                            <td class="text-right"></td>
                            <td class="text-right"></td>
                            <td></td>
                            <td id="PorFijo">0.00165</td>
                            <td class="text-right" id="resultadoSeguro">0.00</td>
                            <td id="PORC"></td>
                            <td></td>
                        </tr>
<!--Aqui van los reecambios-->
                        <tr>
                            <td>Recambios</td>
                            <td class="text-right"></td>
                            <td class="text-right"></td>
                            <td></td>
                            <td ></td>
                            <td class="text-right" id="recambios">1000</td>
                            <td ></td>
                            <td></td>
                        </tr>
                    </tbody>
                    <thead class="table-header">
                        <tr>
                            <th scope="col">TOTAL GASTOS X IMPORTACIÓN SIN IVA ADUANA Y ENTREGA A BODEGA IIB</th>
                            <th scope="col"></th>
                            <th scope="col"></th>
                            <th scope="col"></th>
                            <th scope="col"></th>
                            <th scope="col" id="TGXIAE"></th>
                            <th scope="col"></th>
                            <th scope="col">%</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

<hr>
    <div class="container-fluid">
        <div class="row">
            <!-- Primera tabla -->
          
    <div class="col-8">

    <table class="table table-striped table-hover">
    <thead>
        <tr>
            <th scope="col">FLETES TERRESTRES</th>
            <th>PRECIO €</th>
            <th>PESOS</th>
            <th>CANTIDAD</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th scope="col">
                <select id="selectFlete">
                    <option value="0">€46,020 + IVA – RETENCIÓN (ELOLA Y CROSSMOTION)</option>
                    <option value="1">€47,500 + IVA – RETENCIÓN (TRANSPORTES MONTERREY)</option>
                    <option value="2">€51,886 + IVA – RETENCIÓN (VIKINGO)</option>
                </select>
            </th>
            <td id="nume1Resultado"></td>
            <td id="Nume1">51500</td>
            <td><input type="number" class="control-form" id="cantidadInput" value="1"></td>
            <td id="fleteTotal"></td>
        </tr>
    </tbody>
</table>
    </div>

        <div class="col-6">
            <table class="table table-bordered">
                <thead class="table-header">
                    <tr>
                        <th scope="col">FLETE MÁQUINA HASTA CLIENTE (IIB >> Cliente)</th>
                        <th scope="col">COSTO</th>
                        <th scope="col">KM HASTA EL CLIENTES</th>
                        <th scope="col" class="table-success">
                            <input type="text" id="resultadoDistanciaS">
                           
                        </th>
                        <th scope="col">IDA Y VUELTA (X2)</th>

                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Costo Camion</td>
                        <td id="resultccmion2"></td>
                        <td class="text-right"></td>
                        <td></td>
                        <td></td>

                    </tr>
                    <tr>
                        <td>Coste chofer</td>
                        <td></td>
                        <td></td>
                        <td class="highlight text-right"></td>
                        <td></td>

                    </tr>
                    <tr>
                        <td>Peajes</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>

                    </tr>
                </tbody>
                <thead class="table-header">
                    <tr>
                        <th scope="col">TOTAL</th>
                        <th scope="col">sumatoria de todo</th>
                        <th scope="col"></th>
                        <th scope="col"></th>
                        <th scope="col"><button id="botonCalcular" class="btn btn-dark">Calcular</button></th>
                    </tr>
                </thead>
            </table>
        </div>
        </div>
    </div>

    <h3>Gestión de Cotizaciones</h3>



    <div class="container-fluid ">
        <div class="col-6 col-m-3">
            <table class="table table-striped table-bordered col-6 col-sm-3 table-hover ">
                <thead class="table-light">
                    <tr>
                        <th><small>Maniobras en puerto según contenedor</small></th>
                        <th>CANT</th>
                        <th>UD</th>
                        <th>PRECIO $</th>
                        <th>PRECIO €</th>

                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>MUELLAJE</td>
                        <td>1</td>
                        <td>CNT</td>
                        <td id="Num5">$ 121.21</td>
                        <td id="result5"></td>
                    </tr>
                    <tr>
                        <td>ISPS</td>
                        <td>1</td>
                        <td>CNT</td>
                        <td id="Num6">$ 163.79</td>
                        <td id="result6"></td>
                    </tr>
                    <tr>
                        <td>ALMACENAJE</td>
                        <td>7</td>
                        <td>DÍAS</td>
                        <td id="Num7">$ 14,491.54</td>
                        <td id="result7"></td>
                    </tr>
                    <tr>
                        <td>ESTIBA CNT</td>
                        <td>1</td>
                        <td>CNT</td>
                        <td id="Num8">$ 2,198.32</td>
                        <td id="result8"></td>
                    </tr>
                    <tr>
                        <td>PAQ MANIOBRAS</td>
                        <td>1</td>
                        <td>CNT</td>
                        <td id="Num9">$ 6,700.00</td>
                        <td id="result9"></td>
                    </tr>
                    <tr>
                        <td>DOC ELECTRONICA</td>
                        <td>1</td>
                        <td>CNT</td>
                        <td id="Num10">$ 500.00</td>
                        <td id="result10"></td>
                    </tr>
                    <tr>
                        <td>CARGA/DESCARGA</td>
                        <td>1</td>
                        <td>CNT</td>
                        <td id="Num11">$ 2,175.24</td>
                        <td id="result11"></td>
                    </tr>
                    <tr>
                        <tH>TOTAL</tH>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td id="result12"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <BR></BR>


    <div class="container-fluid">
        <div class="col-6 col-MD-3">
            <table class="table table-striped table-bordered col-6 col-sm-3 table-hover ">
                <thead class="table-light">
                    <tr>
                        <th scope="col">CONCEPTOS</th>
                        <th scope="col">COSTE</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Costo Camión / KM</td>
                        <td id="result13"></td>
                    </tr>
                    <tr>
                        <td>Mano de obra</td>
                        <td id="manObra">57.39</td>
                    </tr>
                    <tr>
                        <td>Habitación</td>
                        <td id="result14"></td>
                    </tr>
                    <tr>
                        <td>Cuota día</td>
                        <td id="result15"></td>
                    </tr>
                    <tr>
                        <td>Grua Horas</td>
                        <td id="result16"></td>
                    </tr>
                    <tr>
                        <td>Desplazamiento tecnicos / KM</td>
                        <td id="result17"></td>
                    </tr>
                    <tr>
                        <td>Gastos de Admon (5000 USD)</td>
                        <td id="result18"></td>
                    </tr>
                    <tr>
                        <td>Gastos de Venta (5000 USD)</td>
                        <td id="result19"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>


    <div class="container-fluid">
        <div class=" col-6 col-md-3">
        <table class="table col-6 col-sm-3 table-hover ">
  <thead>
    <tr>
      <th scope="col">Datos</th>
      <th scope="col">Horas</th>
      <th scope="col">Dias</th>
    
      <th scope="col">Total</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Habitación</th>
      <td></td>
      <td id="resultHabitaciones"></td>
      <td id="nuevoResultado"></td>
    </tr>
    <tr>
      <th scope="row">Alimentos</th>
      <td></td>
      <td></td>
      
      <td id="nuevoResultado2"></td>
    </tr>
    <tr>
      <th scope="row">Mano de obra</th>
      <td id="totalHoras1">0</td>
      <td></td>
      <td id="resultadoManoObra">0</td>
    </tr>
    <tr>
      <th scope="row">(Grua)</th>
      <td><input type="number" id="grua3" value= '18'></td>
      <td></td>
      
      <td id="nuevoResultado3">0</td>
    </tr>
    <tr>
      <th scope="row">Dezplazamiento (tecnicos)</th>
      <td id="DezTec"></td>
      <td></td>
      
      <td id="nuevoResultado4">0</td>
    </tr>
    <tr>
      <th scope="row">Garantias</th>
      <td id="DezTec"></td>
      <td></td>
      <td id="garant">0</td>
    </tr>
    <tr>
    <th scope="row">Horas Viaje</th>
    <td><input type="text" id="inputDias" value="20"></td>
    <td></td>
    <td id="DiasExt">0</td>
    </tr>
  </tbody>
</table>
<div>
    
<button onclick="calcularTotalGastos()" class="btn btn-primary">Calcular Total</button>
<br>
    <h4 id="totalGastosFueretes" >Total para mostrar: </h4>
    <br>
    <h4 id="sumatoriaGlobalDisplay">Gastos en euros: </h4>

<button onclick="calcularSumatoriaGlobal()" class="btn btn-dark">Calcular Sumatoria Global</button>
<br>

<br>
<button class="btn btn-primary" onclick="printSelectedContent()">Imprimir Tabla y Valores</button>
<br>
<button id="calcularButton" onclick="calcularSumatoriaTotal()">Calcular Sumatoria Total</button>
<br>

<div id="sumatoriaTotalDisplay"></div> <!-- Aquí se mostrará el resultado -->


</div>
        </div>
    </div>
    
</div>

<div class="container my-3">
        <div class="col-6">
            <table id="tablaGastos" class="table table-striped table-bordered print-table">
                <thead class="table-header">
                    <tr>
                        <th scope="col">GASTOS DE IMPORTACIÓN: GASTOS FLETES, PORTES, (IBL >>> IIB)</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Flete Marítimo contenedores</td>
                      
                    </tr>
                    <tr>
                        <td>Gastos de importación hasta León</td>
                      
                    </tr>
                    <tr>
                        <td>Honorarios AA</td>
                       
                    </tr>
                    <tr>
                        <td>Seguros</td>
                       
                    </tr>
                </tbody>
                <thead class="table-header">
                    <tr>
                        <th scope="col">TOTAL GASTOS X IMPORTACIÓN SIN IVA ADUANA Y ENTREGA A BODEGA IIB</th>
                       
                       
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <div id="site-footer"></div>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="Js.js"></script> <!-- Referencia al archivo JS -->
<script src="app.js"></script> <!-- Referencia al archivo JS -->

<script>
      
    // Valores para las opciones
    const precios = {
        0: 51500,
        1: 47500,
        2: 51886
    };

    // Función para calcular el resultado de nume1
    function calcularResultadoNume1() {
        const nume1 = parseFloat(document.getElementById("Nume1").innerText);
        const euroPesos = parseFloat(document.getElementById("euroPesos").innerText);

        if (!isNaN(nume1) && !isNaN(euroPesos) && euroPesos !== 0) {
            const nume1Resultado = nume1 / euroPesos;
            document.getElementById("nume1Resultado").innerText = nume1Resultado.toFixed(4);
            return nume1Resultado;
        } else {
            console.log("Datos no válidos para calcular nume1Resultado");
            return 0;
        }
    }

    // Función para calcular el flete
    function calcularFlete() {
        const nume1Resultado = parseFloat(document.getElementById("nume1Resultado").innerText);
        const cantidad = parseFloat(document.getElementById("cantidadInput").value);

        if (!isNaN(nume1Resultado) && !isNaN(cantidad)) {
            const flete = nume1Resultado * cantidad;
            document.getElementById("fleteTotal").innerText = flete.toFixed(4);
            return flete;
        } else {
            console.log("Datos no válidos para calcular flete");
            return 0;
        }
    }

    // Detecta el cambio en el select
    document.getElementById("selectFlete").addEventListener("change", function () {
        const selectedValue = this.value;
        const nume1Cell = document.getElementById("Nume1");
        nume1Cell.textContent = precios[selectedValue];
        calcularResultadoNume1();
        calcularFlete();
    });

    // Detecta el cambio en el input de cantidad
    document.getElementById("cantidadInput").addEventListener("input", function () {
        calcularFlete();
    });


    function calcularDivisiones() {
        // Obtén el valor de euroPesos
        const euroPesos = parseFloat(document.getElementById("euroPesos").innerText);

        if (isNaN(euroPesos) || euroPesos === 0) {
            console.log("euroPesos no es válido");
            return;
        }

        // Inicializa el total en euros
        let totalEuros = 0;

        // Recorre las filas relevantes
        for (let i = 5; i <= 11; i++) {
            const numCell = document.getElementById(`Num${i}`);
            const resultCell = document.getElementById(`result${i}`);

            if (numCell && resultCell) {
                // Extrae el valor numérico del texto en `NumX`
                const numValue = parseFloat(numCell.innerText.replace("$", "").replace(",", "").trim());

                if (!isNaN(numValue)) {
                    // Realiza la división
                    const resultValue = numValue / euroPesos;

                    // Muestra el resultado en su celda correspondiente
                    resultCell.innerText = resultValue.toFixed(4);

                    // Suma al total en euros
                    totalEuros += resultValue;
                } else {
                    console.log(`Num${i} no contiene un valor válido`);
                }
            }
        }

        // Actualiza el total en la celda `result12`
        document.getElementById("result12").innerText = totalEuros.toFixed(4);
    }

    function calcularGastosTotales() {
        // Obtener los valores de las variables desde el HTML
        const totalGeneralValue = document.getElementById("totalGeneral").innerText.trim();
        const fleteTotalValue = document.getElementById("fleteTotal").innerText.trim();
        const result12Value = document.getElementById("result12").innerText.trim();

        // Validar y convertir a número, o marcar como texto
        const totalGeneral = parseFloat(totalGeneralValue);
        const fleteTotal = parseFloat(fleteTotalValue);
        const result12 = parseFloat(result12Value);

        let errores = [];
        let GastImpLeon1 = 0;

        // Validación de cada variable
        if (isNaN(totalGeneral)) {
            errores.push(`totalGeneral (${totalGeneralValue}) no es un número.`);
        } else {
            GastImpLeon1 += totalGeneral;
        }

        if (isNaN(fleteTotal)) {
            errores.push(`fleteTotal (${fleteTotalValue}) no es un número.`);
        } else {
            GastImpLeon1 += fleteTotal;
        }

        if (isNaN(result12)) {
            errores.push(`result12 (${result12Value}) no es un número.`);
        } else {
            GastImpLeon1 += result12;
        }

        // Mostrar resultado o errores
        if (errores.length > 0) {
            console.log("Advertencias detectadas:", errores.join(" | "));
            document.getElementById("GastImpLeon1").innerText = `Error: ${errores.join(", ")}`;
        } else {
            document.getElementById("GastImpLeon1").innerText = GastImpLeon1.toFixed(4);
        }
    }

    function esperarYCalcular() {
        // Verificar si los valores están cargados
        const totalGeneralValue = document.getElementById("totalGeneral").innerText.trim();
        const fleteTotalValue = document.getElementById("fleteTotal").innerText.trim();
        const result12Value = document.getElementById("result12").innerText.trim();

        if (totalGeneralValue && fleteTotalValue && result12Value) {
            // Si todos los valores están presentes, calculamos
            calcularGastosTotales();
        } else {
            // Si no, volvemos a intentarlo después de un tiempo
            setTimeout(esperarYCalcular, 10); // Espera 100 ms antes de volver a intentarlo
        }
    }
// Selecciona el botón
const calcularBtnNuevo = document.getElementById('calcularBtnNuevo');

// Asocia el evento click con la función
calcularBtnNuevo.addEventListener('click', () => {
    calcularResultados();
    calcularDivisiones();
    calcularResultadoNume1();
    calcularFlete();
    esperarYCalcular();
});


function calcularResultados() {
    const euroPesos = parseFloat(document.getElementById("euroPesos").innerText);
    const dolarEuro = parseFloat(document.getElementById("dolarEuro").innerText);
    const dolarPesos = parseFloat(document.getElementById("dolarPesos").innerText);

    var num13Element = 66;
    var result13 = num13Element / euroPesos;
    document.getElementById("result13").textContent = result13.toFixed(4) + ' €';

    var num14Element = 1200;
    var result14 = num14Element / euroPesos;
    document.getElementById("result14").textContent = result14.toFixed(4) + ' €';

    var num15Element = 850;
    var result15 = num15Element / euroPesos;
    document.getElementById("result15").textContent = result15.toFixed(4) + ' €';

    var num16Element = 1500;
    var result16 = num16Element / euroPesos;
    document.getElementById("result16").textContent = result16.toFixed(4);

    var num17Element = 14.6;
    var result17 = num17Element / euroPesos;
    document.getElementById("result17").textContent = result17.toFixed(4) + ' €';

    var num18Element = 5000;
    var result181 = num18Element * dolarPesos;
    var result18 = result181 / euroPesos;
    document.getElementById("result18").textContent = result18.toFixed(4) + ' €';

    var num19Element = 5000;
    var result191 = num19Element * dolarPesos;
    var result19 = result191 / euroPesos;
    document.getElementById("result19").textContent = result19.toFixed(4) + ' €';
}


    document.getElementById("botonCalcular").addEventListener("click", function () {
    // Extraer y procesar el valor de distancia
    const distanciaTexto = document.getElementById("resultadoDistanciaS").value;
    let km = 0;
    if (distanciaTexto && distanciaTexto.includes("km")) {
        km = parseFloat(distanciaTexto.replace("km", "").trim());
    } else {
        document.getElementById("resultccmion2").textContent = "Error: No se encontró una distancia válida.";
        return;
    }

    // Realizar el cálculo inicial
    var ccmion = 2;
    var resultccmion = ccmion * km;

    // Extraer y procesar el valor de result13
    const result13Texto = document.getElementById("result13").innerText;
    let result13 = 0;
    if (result13Texto) {
        result13 = parseFloat(result13Texto.trim()) || 0; // Convierte a número o usa 0 si no es válido
    }

    // Sumar los resultados
    var sumaTotal = resultccmion * result13;

    // Mostrar el resultado final
    document.getElementById("resultccmion2").textContent = sumaTotal.toFixed(4);


    // Obtener los valores de cada celda por su ID
    var totalContenedores = parseFloat(document.getElementById("totalContenedores").innerText) || 0;
    var GastImpLeon1 = parseFloat(document.getElementById("GastImpLeon1").innerText) || 0;
    var resultadoSeguro = parseFloat(document.getElementById("resultadoSeguro").innerText) || 0;
    var total5 = parseFloat(document.getElementById("total5").innerText) || 0;
    var recambios = parseFloat(document.getElementById("recambios").innerText) || 0;

    // Sumar las variables
    var total = totalContenedores + GastImpLeon1 + resultadoSeguro + total5 + recambios;
    var tecniquitos = parseFloat(document.getElementById('totalTecnicos').value) || 0;
    var tecniquitos2 = parseFloat(document.getElementById('totalTecnicos').value) || 0;
    var totalHoras1 = parseFloat(document.getElementById('totalHoras1').innerText);
    var totalHoras2 = parseFloat(document.getElementById('totalHoras1').innerText);
    var inputDias = parseFloat(document.getElementById('inputDias').value) || 0;

    
   // Calcular cuántas habitaciones son necesarias (redondear hacia arriba)
   
   var dias = Math.ceil((totalHoras2 + inputDias) / 8);
   var dias2 = Math.ceil((totalHoras2 ) / 8);
   var nuevoDias = inputDias > 17 ? dias : dias2; // Usar dias2 si inputDias > 16, de lo contrario usar dias
// Calcular habitaciones necesarias: 1 habitación para cada dos técnicos (dias2 * tecniquitos)* 57.39 ;
var Habitaciones = Math.ceil(tecniquitos / 2);
//var ManoObraResult = (dias * tecniquitos)* 57.39 ;

var ManoObraResult = Math.ceil((dias * 8) * tecniquitos * 57.39) ;

// Mostrar resultados en el DOM
document.getElementById('resultadoManoObra').innerText = ManoObraResult.toFixed(4); 
document.getElementById("TGXIAE").innerText = total.toFixed(4); 
document.getElementById('resultHabitaciones').innerText = Habitaciones; 


const result14Texto = document.getElementById("result14").innerText; // Aquí se obtiene directamente del DOM
    let result14 = 0;
    if (result14Texto) {
        result14 = parseFloat(result14Texto.trim()) || 0;
    }

    // Calcular el nuevo valor: result14 * Habitaciones * días
    var nuevoResultado = result14 * Habitaciones * nuevoDias;

    // Mostrar el nuevo resultado en el DOM
    console.log("inputDias:", inputDias);
console.log("totalHoras2:", totalHoras2);
console.log("dias:", dias);

    document.getElementById("nuevoResultado").innerText = nuevoResultado.toFixed(4); 




    
const result15Texto = document.getElementById("result15").innerText; // Aquí se obtiene directamente del DOM
    let result15 = 0;
    if (result15Texto) {
        result15 = parseFloat(result15Texto.trim()) || 0;
    }

    // Calcular el nuevo valor: result14 * Habitaciones * días
    var nuevoResultado2 = result15 * tecniquitos * dias;

    // Mostrar el nuevo resultado en el DOM
    document.getElementById("nuevoResultado2").innerText = nuevoResultado2.toFixed(4); 


   // Obtener el valor del input 'grua3'
const grua3Valor = document.getElementById("grua3").value;

// Asegúrate de convertir el valor del input a número si es necesario
const valorGrúa = parseFloat(grua3Valor) || 0;

// Obtener el valor de result16
const result16Texto = document.getElementById("result16").innerText; 
let result16 = 0;
if (result16Texto) {
    result16 = parseFloat(result16Texto.trim()) || 0;
}

// Calcular el nuevo resultado utilizando el valor del input 'grua3'
var nuevoResultado3 = result16 * valorGrúa;

// Mostrar el nuevo resultado en el DOM
document.getElementById("nuevoResultado3").innerText = nuevoResultado3.toFixed(4);



// Obtener el valor de result17
const result17Texto = document.getElementById("result17").innerText; 
let result17 = 0;
if (result17Texto) {
    result17 = parseFloat(result17Texto.trim()) || 0;
}


var nuevoResultado4 = result17  * resultccmion ;

// Mostrar el nuevo resultado en el DOM
document.getElementById("nuevoResultado4").innerText = nuevoResultado4.toFixed(4);



});



    // Llamar a las funciones después de cargar el DOM
    window.onload = function() {
        
       
        
        
        
       
       
    };

    function verificarContraseña() {
            const contraseña = prompt("Introduce la contraseña:");
            if (contraseña === "12345") { // Cambia "12345" por la contraseña que desees.
                window.location.href = "añadir_formulario.php";
            } else {
                alert("Contraseña incorrecta");
            }
        }  
        function guardar() {
            let inputs = document.querySelectorAll("input");
            let data = {};

            inputs.forEach(input => {
                data[input.id] = input.value;
            });

            localStorage.setItem("formData", JSON.stringify(data));
            alert("Datos guardados!");
        }

        function cargar() {
            let datos = JSON.parse(localStorage.getItem("formData"));
            if (datos) {
                Object.keys(datos).forEach(id => {
                    let input = document.getElementById(id);
                    if (input) input.value = datos[id];
                });
            }
        }

        function limpiar() {
            localStorage.removeItem("formData");
            document.querySelectorAll("input").forEach(input => input.value = "");
        }

        // Cargar automáticamente al abrir la página
        window.onload = cargar;

        

</script>

<script>
   // Guardar el estado actual de la tabla
   document.getElementById("guardarEstado").addEventListener("click", function() {
    let estado = {
        equipos: [],
        contenedores: [],
        inputs: {},
        listas: {},
        totales: {},
        textos: {} // 🔥 NUEVO: Guardar textos de etiquetas como <td>, <h4>, <div>, etc.
    };

    // 📌 1️⃣ Guardar equipos en la tabla
    document.querySelectorAll("#equipoDetails tr").forEach(row => {
        let equipo = {
            id: row.getAttribute("data-id"),
            nombre: row.cells[0].innerText,
            cantidad: row.querySelector(".numeroEquipos").value,
            precio: row.querySelector(".precio").value,
            subtotal: row.querySelector(".subtotal").innerText
        };
        estado.equipos.push(equipo);
    });

    // 📌 2️⃣ Guardar contenedores en la tabla
    document.querySelectorAll("#contenedorDetails tr").forEach(row => {
        let contenedor = {
            id: row.getAttribute("data-id"),
            tipo: row.cells[0].innerText,
            cantidad: row.querySelector(".CANTIDAD").value,
            precio: row.querySelector(".PRECIO").value
        };
        estado.contenedores.push(contenedor);
    });

    // 📌 3️⃣ Guardar valores de inputs y textareas
    document.querySelectorAll("input, textarea").forEach(input => {
        estado.inputs[input.id] = input.value;
    });

    // 📌 4️⃣ Guardar el contenido de listas (<ul>)
    document.querySelectorAll("ul").forEach(ul => {
        let items = [];
        ul.querySelectorAll("li").forEach(li => {
            items.push(li.innerText);
        });
        estado.listas[ul.id] = items;
    });

    // 📌 5️⃣ Guardar valores de etiquetas como <td>, <div>, <h4>, <span>
   // 📌 Evitar guardar el menú de navegación
// 📌 Evitar guardar el menú de navegación
// 📌 Definir el ID del div que SÍ queremos guardar
//const divPermitidoID = "sumatoriaTotalDisplay"; // ✅ Solo guardará este div

//document.querySelectorAll("td, h4, span, div").forEach(element => {
  //  if (element.id && (element.id === divPermitidoID || !element.closest("nav"))) {
    //    estado.textos[element.id] = element.innerText;
    //}
//});


// 📌 Evitar guardar el menú de navegación
document.querySelectorAll("td, h4, span").forEach(element => {
    if (element.id && !element.closest("nav")) { // 🔥 Evitar elementos dentro de <nav>
        estado.textos[element.id] = element.innerText;
    }
}); 


    let nombreCotizacion = prompt("Ingresa un nombre para la cotización:");

    if (nombreCotizacion) {
        fetch("guardar_estado.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ nombre: nombreCotizacion, data: estado })
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            cargarCotizaciones(); // Actualizar la lista después de guardar
        })
        .catch(error => console.error("Error:", error));
    }
});


// Listar cotizaciones guardadas
document.getElementById("listarCotizaciones").addEventListener("click", cargarCotizaciones);

function cargarCotizaciones() {
    fetch("listar_cotizaciones.php")
        .then(response => response.json())
        .then(data => {
            let lista = document.getElementById("listaCotizaciones");
            lista.innerHTML = "";

            data.forEach(item => {
                let li = document.createElement("li");
                li.classList.add("list-group-item", "d-flex", "justify-content-between", "align-items-center");

                let span = document.createElement("span");
                span.textContent = item.nombre;

                // Botón para cargar la cotización
                let btnCargar = document.createElement("button");
                btnCargar.textContent = "Cargar";
                btnCargar.classList.add("btn", "btn-primary", "btn-sm", "me-2");
                btnCargar.addEventListener("click", function () {
                    cargarCotizacion(item.id);
                });

                // Botón para eliminar la cotización
                let btnEliminar = document.createElement("button");
                btnEliminar.textContent = "Eliminar";
                btnEliminar.classList.add("btn", "btn-danger", "btn-sm");
                btnEliminar.addEventListener("click", function () {
                    eliminarCotizacion(item.id);
                });

                // Añadir los elementos al <li>
                li.appendChild(span);
                li.appendChild(btnCargar);
                li.appendChild(btnEliminar);

                // Agregar a la lista
                lista.appendChild(li);
            });
        });
}

// Función para eliminar una cotización del servidor
function eliminarCotizacion(id) {
    if (confirm("¿Seguro que quieres eliminar esta cotización?")) {
        fetch("eliminar_cotizacion.php?id=" + id, { method: "DELETE" })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                cargarCotizaciones(); // Refrescar la lista después de eliminar
            })
            .catch(error => console.error("Error:", error));
    }
}

// Cargar una cotización específica
function cargarCotizacion(id) {
    fetch("cargar_cotizacion.php?id=" + id)
        .then(response => response.json())
        .then(data => {
            let tbodyEquipos = document.getElementById("equipoDetails");
            let tbodyContenedores = document.getElementById("contenedorDetails");
            tbodyEquipos.innerHTML = "";
            tbodyContenedores.innerHTML = "";

            // 📌 1️⃣ Restaurar equipos en la tabla
            data.equipos.forEach(equipo => {
                tbodyEquipos.innerHTML += `
                    <tr data-id="${equipo.id}">
                        <td>${equipo.nombre}</td>
                        <td><input type="number" class="numeroEquipos form-control" value="${equipo.cantidad}"></td>
                        <td><input type="number" class="precio form-control" value="${equipo.precio}"></td>
                        <td class="subtotal">${equipo.subtotal}</td>
                        <td>
                            <button class="saveChanges btn btn-primary">Guardar</button>
                            <button class="deleteEquipo btn btn-danger"><i class="fa fa-trash"></i></button>
                        </td>
                    </tr>`;
            });

            // 📌 2️⃣ Restaurar contenedores en la tabla
            data.contenedores.forEach(contenedor => {
                tbodyContenedores.innerHTML += `
                    <tr data-id="${contenedor.id}">
                        <td>${contenedor.tipo}</td>
                        <td><input type="number" class="CANTIDAD form-control" value="${contenedor.cantidad}"></td>
                        <td><input type="number" class="PRECIO form-control" value="${contenedor.precio}"></td>
                        <td>
                            <button class="saveChanges2 btn btn-primary">Guardar</button>
                            <button class="deleteEquipo btn btn-danger"><i class="fa fa-trash"></i></button>
                        </td>
                    </tr>`;
            });

            // 📌 3️⃣ Restaurar valores de inputs y textareas
            for (let key in data.inputs) {
                if (document.getElementById(key)) {
                    document.getElementById(key).value = data.inputs[key];
                }
            }

            // 📌 4️⃣ Restaurar contenido de listas
            for (let key in data.listas) {
                let ul = document.getElementById(key);
                if (ul) {
                    ul.innerHTML = "";
                    data.listas[key].forEach(item => {
                        let li = document.createElement("li");
                        li.innerText = item;
                        ul.appendChild(li);
                    });
                }
            }

            // 📌 5️⃣ Restaurar valores de etiquetas <td>, <div>, <h4>, <span>
            for (let key in data.textos) {
                if (document.getElementById(key)) {
                    document.getElementById(key).innerText = data.textos[key];
                }
            }
        });

        setTimeout(() => {
    recalcularTotales(); // Asegúrate de que esta función ya existe en tu código
}, 500);

}

document.addEventListener("DOMContentLoaded", calcularTotal);


</script>
<script>
  // Script para seguir el mouse y aplicar el zoom centrado en el punto del cursor
  document.addEventListener("DOMContentLoaded", function () {
    const container = document.querySelector(".zoom-container");
    const image = container.querySelector(".zoom-image");

    container.addEventListener("mousemove", (e) => {
      const rect = container.getBoundingClientRect();
      const x = ((e.clientX - rect.left) / rect.width) * 100;
      const y = ((e.clientY - rect.top) / rect.height) * 100;
      image.style.setProperty("--mouse-x", `${x}%`);
      image.style.setProperty("--mouse-y", `${y}%`);
    });
  });
</script>
</body>
</html> 
