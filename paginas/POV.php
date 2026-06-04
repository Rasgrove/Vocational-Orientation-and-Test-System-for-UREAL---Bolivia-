<?php
// Asegurar que la sesión esté iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../admin/config/constants.php';
include_once __DIR__ . '/check.php';

// Verificar si el usuario ha iniciado sesión como estudiante
if (!isset($_SESSION['estudiante'])) {
    header('location:'.SITEURL.'index.php?page=login');
    exit();
}

$estudiante = $_SESSION['estudiante'];

// Obtener id_estudiante de la base de datos
$sql = "SELECT id_estudiante FROM t_estudiante WHERE est_nombre_usuario = ? AND estado = 0";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $estudiante);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $_SESSION['id_estudiante'] = $row['id_estudiante'];
}
$stmt->close();

$id_estudiante = $_SESSION['id_estudiante'] ?? null;

// Variable de sesión para controlar si dio PAD en la sesión actual
$pad_completada_sesion = $_SESSION['pad_completada'] ?? false;

// Verificar si el estudiante ya dio la PAD en la sesión actual
// Eliminado el código de verificación de PAD

// Función para manejar el cierre de sesión
function cerrarSesion() {
    global $conn, $id_estudiante;
    $sql = "UPDATE t_estudiante SET activado = 'no' WHERE id_estudiante = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_estudiante);
    $stmt->execute();
    $stmt->close();

    session_unset();
    session_destroy();

    echo "<script>
        alert('Has cerrado sesión correctamente. Para volver a acceder, necesitarás permiso del administrador o registrarte nuevamente.');
        window.location.href = '".SITEURL."index.php?page=login';
    </script>";
    exit();
}

// Verificar si se ha solicitado el cierre de sesión
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    cerrarSesion();
}
?>
<!DOCTYPE html>
<html lang="es" ng-app="POV">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Test de Orientación Vocacional - UREAL</title>
    <link href="/assets/testAPP.ico" rel="icon" type="image/x-icon" />
    <meta name="generator" content="Bootply"/>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/bootstrapDialog/bootstrap-dialog.min.css" rel="stylesheet">
    <link href="vendor/fa/css/font-awesome.min.css" rel="stylesheet">
    <link href="vendor/angular-chart/angular-chart.css" rel="stylesheet">
    <link href="vendor/angular-tooltip/angular-tooltips.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Voltaire&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Voltaire', sans-serif;
        }
    </style>
    <script src="vendor/angular-chart/Chart.min.js"></script>
    <!--[if lt IE 9]>
    <!--<script src="//html5shim.googlecode.com/svn/trunk/html5.js"></script>-->
    <![endif]-->
    <link href="css/styles.css" rel="stylesheet">
    <style type="text/css" media="print">
        @page {
            size: auto;
            margin: 5mm;
        }
        body {
            margin: 0;
            padding: 20px;
        }
        #printable {
            width: 100%;
        }
        .no-print {
            display: none !important;
        }
        img {
            max-width: 100% !important;
            height: auto !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Contenido principal -->
    </div>

    <!-- Al final del body, antes de los scripts 
    <div class="text-center mt-5">
        <a href="javascript:void(0);" class="btn btn-danger btn-lg m-2" onclick="confirmarCierreSesion()">
            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
        </a>
    </div>-->

    <script>
        var estudianteData = <?php echo json_encode(['nombre' => $estudiante]); ?>;
    </script>
    <div id="inicio" class="header alt vert">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="title">Test de Orientación Vocacional</h1>
                    <p class="lead">Toma el test de orientación vocacional y conoce tu carrera</p>
                    <div class="mt-4">
                        <a href="#test" class="btn btn-primary btn-lg mr-2">Empieza</a>
                        <a href="#descripcion" class="btn btn-secondary btn-lg">Conoce</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="descriptions" id="descripcion">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="description-title">Descripción</h1>
                </div>
            </div>
            <div class="row">
                <div class="col-md-10 col-md-offset-1 text-center">
                    <div class="descriptions-item">
                        <p>El Test de Orientación Vocacional es una herramienta diseñada para ayudarte a descubrir tu camino profesional. Basado en el reconocido modelo RIASEC de John Holland, este sistema experto analiza tus intereses, habilidades y rasgos de personalidad para sugerir carreras que se alineen con tu perfil único.</p>
                        <p>Con una precisión estimada del 80%, va más allá de las simples preferencias, explorando seis dimensiones clave de la personalidad laboral. A través de una serie de preguntas, el sistema evalúa tus inclinaciones hacia diferentes ámbitos profesionales, y también te brindará una combinación de letras que te ayudará a descubrir tu carrera ideal.</p>
                        <p>Independientemente de la carrera que te resulte, podrás conocer un poco más el estilo de personalidad que tienes.</p>
                        <p><strong>Antes de dar el test, asegúrate de estar en un ambiente tranquilo y sin distracciones; responde sinceramente a las preguntas luego de haber hecho introspección y haberlo pensado bien.</strong></p>
                        <p><strong>Respuestas honestas y bien pensadas se traducirán en resultados más precisos.</strong></p>
                        <p><strong>SI NO ENTIENDES BIEN EL RESULTADO, APROXÍMATE A LA UNIVERSIDAD PARA OBTENER UNA EXPLICACIÓN DETALLADA.</strong></p>                   
                    </div>
                </div>
            </div>
            <div class="conoce-carrera">
              <div class="container">
                <div class="row">
                  <div class="col-md-3 text-center">
                    <i class="fa fa-male"></i>
                    <h4>EXPERTO</h4>
                    <p>Recibe una recomendación similar a la de un psicólogo vocacional.</p>
                  </div>
                  <div class="col-md-3 text-center">
                    <i class="fa fa-asterisk"></i>
                    <h4>SIMPLE</h4>
                    <p>No es complicado; tan solo responde las preguntas honestamente.</p>
                  </div>
                  <div class="col-md-3 text-center">
                    <i class="fa fa-bar-chart"></i>
                    <h4>GRÁFICO</h4>
                    <p>Podrás ver tus resultados en un gráfico.</p>
                  </div>
                  <div class="col-md-3 text-center">
                    <i class="fa fa-print"></i>
                    <h4>IMPRIME</h4>
                    <p>Al acabar el test, podrás imprimir/guardar tus resultados. No olvides hacerlo!</p>
                  </div>
                </div>
              </div>
            </div>
            
        </div>
    </div>

    <div id="test" class="blurb" ng-controller="BarCtrl">
        <div class="container" ng-hide="endOfQuestions == true">
            <div class="row">
                <div class="col-md-12 ">
                    <h3>{{sections[currentSection].name}} <em tooltip-smart="true" tooltips tooltip-size="small" tooltip-template="Sección actual">({{currentSection+1}}/4)</em></h3>
                    <p class="paragraphs">{{sections[currentSection].description}}</p>
                </div>
            </div>
            <div class="container" ng-hide="showEvaluation==true" >
                <div  class="row text-center">
                    <div class="col-md-12 margin-bottom">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th><p>Preguntas</p></th>
                                        <th><p>Selección</p></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="q in sections[currentSection].questions[currentVariable]" 
                                        ng-class="{'answered': $index < currentQuestion, 'current-question': $index == currentQuestion, 'future-question': $index > currentQuestion}">
                                        <th><h4 class="capitalize-first"><span>{{q}}</span></h4></th>
                                        <th>
                                            <button type="button" ng-disabled="$index != currentQuestion" class="btn btn-success" ng-click="saveClick(1)">{{textQuestionSection[sectionOfYes].yes}}</button>
                                            <button type="button" ng-disabled="$index != currentQuestion" class="btn btn-danger" ng-click="saveClick(0)">{{textQuestionSection[sectionOfYes].no}}</button>
                                        </th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!--<div class="text-center col-md-12 col-sm-12 col-xs-12">
                        <button type="button" class="btn btn-default btn-margin-bottom text" ng-click="saveClick(1)">{{textQuestionSection[sectionOfYes].yes}}</button>
                    </div>
                    <div class="text-center col-md-12 col-sm-12 col-xs-12">
                        <button type="button" class="btn btn-default btn-margin-top text" ng-click="saveClick(0)">{{textQuestionSection[sectionOfYes].no}}</button>
                    </div>-->
                </div>
            </div>
            <div class="container" ng-show="showEvaluation==true">
                <div ng-repeat="q in sections[currentSection].questions[currentVariable]" ng-show="currentQuestion == $index"  class="row text-center">
                    <div class="col-md-12">
                        <h2>{{q}}</h2>
                    </div>
                    <div class="text-center col-md-12 col-sm-12 col-xs-12">
                        <button type="button" ng-repeat="answer in autoEvaluation" ng-click="saveClick(answer)" class="btn btn-default">{{answer  | numberEva}}</button>
                    </div>
                </div>
            </div>
            <nav class="text-center">
                <ul class="pagination">
                    <li class="active" ng-hide="currentVariable!=0"><a>1</a></li>
                    <li class="disabled" ng-show="currentVariable!=0"><a>1</a></li>

                    <li class="active" ng-hide="currentVariable!=1"><a>2</a></li>
                    <li class="disabled" ng-show="currentVariable!=1"><a>2</a></li>

                    <li class="active" ng-hide="currentVariable!=2"><a>3</a></li>
                    <li class="disabled" ng-show="currentVariable!=2"><a>3</a></li>

                    <li class="active" ng-hide="currentVariable!=3"><a>4</a></li>
                    <li class="disabled" ng-show="currentVariable!=3"><a>4</a></li>

                    <li class="active" ng-hide="currentVariable!=4"><a>5</a></li>
                    <li class="disabled" ng-show="currentVariable!=4"><a>5</a></li>

                    <li class="active" ng-hide="currentVariable!=5"><a>6</a></li>
                    <li class="disabled" ng-show="currentVariable!=5"><a>6</a></li>

                </ul>
            </nav>
        </div>
        <div class="container" id="printable" ng-show="endOfQuestions == true">
            <h2>¡Hemos terminado!</h2>
            <hr/>
            <h4>Tus resultados:</h4>
            <div class="container" id="result">
                    <div class="col-md-offset-2 col-lg-offset-2 col-md-8 col-lg-8">
                        <canvas id="bar" class="chart chart-bar"
                                chart-data="data" chart-labels="labels" >
                        </canvas>
                    </div>
            </div>

            <h4>Combinación de letras: </h4>

            <h5 class="text-muted">{{suggestedCode}}</h5>
            <div class="row" >
                <h4>Tu estilo de personalidad: </h4>
                <div ng-repeat="message in messages">
                    <h5 class="paragraphs text-primary">{{message.name}}</h5>
                    <h6 class="paragraphs">{{message.description}}</h6>
                    <h6 class="paragraphs">{{message.ocupations}}</h6>
                </div>
            </div>
            <div class="row" >
            <h4>Oferta academica </h4>
                <div ng-repeat="career in careersSuggestions" >
                    <h5 class="paragraphs text-success">{{career.name}}</h5>
                </div>
            </div>
            <div class="row" ng-show="noOrdinaryCareer==true">
                <h4>Oferta academica sin prioridad en peso de personalidad </h4>
                <div ng-repeat="career in careersSuggestionsNoOrder">
                    <h5 class="paragraphs text-success">{{career}}</h5>
                </div>
            </div>
                <div class="row">
                    <h4>Conclusión: </h4>
                    <h5 class="paragraphs text-info" ng-show="showPsMessage==true">{{psMessage}}</h5>
                    <h5 class="paragraphs text-info" ng-show="showNothingFound==true">{{nothingFound}}</h5>
                </div>

            <!-- Nuevo texto añadido -->
            <div class="row">
                <h4 style="font-size: 1.8em; color: #007bff;">Oportunidades en la Universidad Real</h4>
                <p style="font-size: 1.4em;">La Universidad Real ofrece una variedad de carreras que podrían interesarte. Si alguna de estas carreras te llama la atención, considera postular a una beca por excelencia académica a través de la Prueba de Aptitud y Destrezas (PAD) o simplemente aproximandote a la Universidad Real. Las carreras disponibles incluyen:</p>
                <ul style="font-size: 1.4em; color: #28a745; list-style-type: square;">
                    <li>Administración Financiera</li>
                    <li>Administración de Empresas</li>
                    <li>Comercio Internacional</li>
                    <li>Ingeniería Comercial</li>
                    <li>Mercadotecnia</li>
                    <li>Comunicación Audiovisual</li>
                    <li>Contaduría Pública</li>
                    <li>Administración Turística y Hotelería</li>
                    <li>Ingeniería en Sistemas de Computación Administrativa</li>
                    <li>Derecho</li>
                </ul>
                <p style="font-size: 1.4em;">Mas información en la página web de la Universidad. Para obtener infromación a detalle, no dudes en aproximarte a nuestra universidad en persona!</p>
            </div>
        </div>
        <div class="container space text-center">
            <div class="row">
                <button id="restablecer" class="btn btn-default btn-lg" ng-click="restartEverything()" tooltip-smart="true" tooltips tooltip-template="Reinicia la aplicación"><i class="fa fa-refresh"></i> Restablecer</button>
            </div>
            <div class="row"><br/></div>
            <div class="row">
                <button id="imprimir" class="btn btn-default btn-lg" ng-click="printDiv('printable')" ng-show="endOfQuestions == true" tooltip-smart="true" tooltips tooltip-template="Imprime los resultados"><i class="fa fa-print"></i> Imprimir</button>
            </div>
            <div class="row"><br/></div>
            <div class="container">
                <div class="row">
                    <div class="col-12 d-flex flex-column align-items-center">
                        <button type="button" class="btn btn-warning btn-lg mb-3 custom-btn pad-btn" onclick="<?php echo $pad_completada_sesion ? 'window.location.href=\''.SITEURL.'index.php?page=sesion_fin\'' : 'mostrarSeleccionCarrera()'; ?>">
                            IR A PRUEBA DE APTITUD Y DESTREZAS (PAD)
                        </button>
                        <?php if (!$pad_completada_sesion): ?>
                        <div id="seleccion-carrera" style="display: none;" class="mb-3">
                            <form id="carrera-form" method="post" action="<?php echo SITEURL; ?>index.php?page=pregunta" class="mt-4">
                                <div class="form-group">
                                    <label for="carrera">Selecciona la carrera para la que deseas aplicar:</label>
                                    <select class="form-control" id="carrera" name="carrera" required>
                                        <option value="">Seleccione una carrera</option>
                                        <?php 
                                            $query_carreras = "SELECT id_carrera, nombre_carrera FROM t_carrera WHERE activado = 'si' AND estado = 0 ORDER BY nombre_carrera";
                                            $res_carreras = $obj->execute_query($conn, $query_carreras);
                                            while($row_carrera = $obj->fetch_data($res_carreras)): 
                                        ?>
                                            <option value="<?php echo $row_carrera['id_carrera']; ?>">
                                                <?php echo $row_carrera['nombre_carrera']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-success mt-3">Comenzar PAD</button>
                            </form>
                        </div>
                        <?php endif; ?>
                        <a href="javascript:void(0);" onclick="confirmarCierreSesion()" class="btn btn-danger btn-lg custom-btn">
                            CERRAR SESIÓN
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <ul class="nav pull-right scroll-down">
        <li><a href="#" title="Scroll down"><i class="icon-chevron-down icon-3x"></i></a></li>
    </ul>


    <!-- script references -->
    <script src="vendor/jquery/jquery-2.1.4.min.js"></script>
    <script src="vendor/angular/angular.min.js"></script>
    <script src="js/app.js"></script>
    <script src="js/filters/filter_evaluation.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/scripts.js"></script>
    <script src="vendor/bootstrapDialog/bootstrap-dialog.min.js"></script>
    <script src="vendor/angular-chart/angular-chart.min.js"></script>
    <script src="vendor/angular-tooltip/angular-tooltips.min.js"></script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <script>

    //Retornar a inicio de preguntas
    function scrollToTop() {
        const testSection = document.querySelector('#test .container .row .col-md-12');
        if (testSection) {
            window.scrollTo({
                top: testSection.offsetTop - 50,
                behavior: 'smooth'
            });
        }
    }

    angular.module('POV').run(['$rootScope', function($rootScope) {
        $rootScope.estudiante = estudianteData;
    }]);

    // Modificar el controlador existente para observar cambios en currentVariable y currentSection
    angular.element(document).ready(function() {
        var scope = angular.element(document.getElementById('test')).scope();
        scope.$watch('endOfQuestions', function(newValue) {
            if (newValue === true) {
                scope.$apply(function() {
                    scope.guardarResultados();
                });
            }
        });
        
        // Añadir nuevo watcher para currentVariable y currentSection
        scope.$watch('[currentVariable, currentSection]', function(newValue, oldValue) {
            // Solo ejecutar el scroll cuando cambia currentVariable y es diferente al valor anterior
            if (newValue[0] !== oldValue[0]) {
                scrollToTop();
            }
        }, true);
    });
    </script>




    <script>
    function confirmarCierreSesion() {
        if (confirm("¿Estás seguro de que quieres cerrar la sesión? No podrás volver a acceder a menos que tengas permiso del administrador o te registres nuevamente.")) {
            window.location.href = '<?php echo SITEURL; ?>index.php?page=logout';
        }
    }
    </script>
    <script>
    function mostrarSeleccionCarrera() {
        const seleccionCarrera = document.getElementById('seleccion-carrera');
        seleccionCarrera.style.display = seleccionCarrera.style.display === 'none' ? 'block' : 'none';
    }

    document.getElementById('carrera-form').addEventListener('submit', function(e) {
        if (!document.getElementById('carrera').value) {
            e.preventDefault();
            alert('Por favor, selecciona una carrera antes de comenzar la PAD.');
        }
    });
    </script>
    <style>
    .custom-btn {
        width: 80%;
        max-width: 400px;
        padding: 15px 20px;
        font-size: 16px;
        font-weight: bold;
        text-transform: uppercase;
        border-radius: 4px;
        transition: all 0.3s ease;
        text-align: center;
        white-space: normal; /* Permite que el texto se ajuste en múltiples líneas */
        word-wrap: break-word; /* Permite que las palabras largas se rompan y ajusten */
    }

    .pad-btn {
        font-size: 14px; /* Reduce el tamaño de la fuente */
        line-height: 1.2; /* Ajusta el espaciado entre líneas */
        padding: 10px 15px; /* Reduce el padding */
    }

    .btn-warning.custom-btn {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #212529;
    }

    .btn-warning.custom-btn:hover {
        background-color: #e0a800;
        border-color: #d39e00;
        color: #212529;
    }

    .btn-danger.custom-btn {
        background-color: #dc3545;
        border-color: #dc3545;
        color: #ffffff;
    }

    .btn-danger.custom-btn:hover {
        background-color: #c82333;
        border-color: #bd2130;
        color: #ffffff;
    }

    #seleccion-carrera {
        width: 80%;
        max-width: 400px;
        margin: 0 auto;
    }

    #seleccion-carrera select {
        width: 100%;
        padding: 8px;
        margin: 10px 0;
        border-radius: 4px;
        border: 1px solid #ced4da;
    }

    #seleccion-carrera label {
        color: #495057;
        font-weight: bold;
    }
    </style>
</body>
</html>

<!-- COLOR ROJO: #dc3545-->

<!-- COLOR ROJO: #dc3545-->
