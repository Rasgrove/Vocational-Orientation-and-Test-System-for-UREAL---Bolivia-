angular.module('POV', ['testVfilter', 'chart.js', '720kb.tooltips']);


angular.module('POV')
    .controller("BarCtrl", function ($scope, $http, $timeout) {
        $scope.autoEvaluation = [1,2,3,4,5,6,7];
        $scope.textQuestionSection = [{"yes": "Me gusta", "no":"Me disgusta"}, {"yes": "Si", "no":"No"}];
        $scope.currentQuestion = 0;
        $scope.showEvaluation = false;
        $scope.endOfQuestions = false;
        var textVars = ["R", "I", "A", "S", "E", "C"];
        $scope.currentVariable = 0;
        $scope.currentSection = 0; //Cambiar a 0
        $scope.sectionOfYes = 0;
        $scope.vars = {
            R: 0,
            I: 0,
            A: 0,
            S: 0,
            E: 0,
            C: 0
        };
        $scope.careersSuggestions = [];
        $scope.suggestedCode = "No hay código sugerido";
        $scope.careersSuggestionsNoOrder = [];
        $scope.noOrdinaryCareer = false;
        $scope.careerWithOrderChanged = false;
        $scope.messages = [];
        $scope.firstLetter = null;
        $scope.secondLetter = null;
        $scope.thirdLetter = null;
        $scope.psMessage = "Esperamos haberle ayudado. Puede revisar las oportunidades que ofrece la Universidad Real y ver si se ajustan a sus resultados. Si desea indagar mas en nuestra oferta académica, puede aproximarse a la Universidad Real. Si no dió nuestra Prueba de Aptitud y Destrezas (PAD), le recomedamos darla si desea conseguir una beca en una de nuestras carreras. Si desea profundizar los resultados es recomendable acercarse a la Universidad Real o, mejor aún, a un psicólogo vocacional.";
        $scope.nothingFound = "No fue posible encontrar carreras que se ajusten a usted, es recomendable aproximarse a la Universidad Real con estos resultados para una mejor orientación vocacional. Si no, por favor ponerse en contacto con un psicólogo vocacional para mayor análisis de estos resultados."
        $scope.showPsMessage = false;
        $scope.showNothingFound = false;
        $scope.sections = null;
        $scope.careersNoOrders = null;
        $scope.careers = null;
        $scope.personalities = null;

        $scope.labels = ['R', 'I', 'A', 'S', 'E', 'C'];
        $scope.series = ['Resultados'];

        /**
         * Método GET para recuperar las 'preguntas' del Json
         */
        $http.get("/data/questions.json").then(function (res) {
            console.info(res);
            $scope.sections = res.data.sections;
            console.info($scope.sections);
        });

        /**
         * Método GET para recuperar las 'carreras sin orden' del Json
         */
        $http.get("/data/codigoscarreras.json").then(function (res) {
            console.info(res);
            $scope.careersNoOrders = res.data.careers;
            console.info($scope.careersNoOrders);
        });

        /**
         * Método GET para recuperar las 'carreras para orden específico' del Json
         */
        $http.get("/data/careers.json").then(function (res) {
            console.info(res);
            $scope.careers = res.data.careers;
            console.info($scope.careers);
        });

        /**
         * Método GET para recuperar las 'personalidades' del Json
         */
        $http.get("/data/personalities.json").then(function (res) {
            console.info(res);
            $scope.personalities = res.data.messages;
            console.info($scope.messages);
        });

        /**
         * Método para guardar la respuesta seleccionada por el usuario
         * @param answer es el valor al seleccionar entre Sí o No (1 o 0)
         */
        $scope.saveClick = function(answer) {

            $scope.vars[textVars[$scope.currentVariable]] += answer;
            $scope.currentQuestion++;
            if ($scope.currentQuestion===10 && $scope.currentSection < 2) {
                $scope.currentVariable++;
                $scope.currentQuestion = 0;
                console.log("test");

                if ($scope.currentVariable == 6) { // Changing the Section
                    $scope.currentSection++;
                    $scope.currentQuestion = 0;
                    $scope.currentVariable=0;
                }
            } else if($scope.currentSection == 2 && $scope.currentQuestion===12) {
                $scope.currentVariable++;
                $scope.currentQuestion = 0;
                console.log("test222");

                if ($scope.currentVariable == 6) { // Changing the Section
                    // Specify to ask the other questions :autoevaluacion:
                    $scope.showEvaluation = true;
                    $scope.currentSection++;
                    $scope.currentQuestion = 0;
                    $scope.currentVariable=0;
                }
            } else if ($scope.currentSection==3 && $scope.currentQuestion==2) {
                $scope.currentVariable++;
                $scope.currentQuestion = 0;
                console.log("test333");

                if ($scope.currentVariable == 6) { // Changing the Section
                    // Set true if all regular questions asked
                    $scope.endOfQuestions = true;
                    $scope.data = [
                        [$scope.vars.R, $scope.vars.I, $scope.vars.A, $scope.vars.S, $scope.vars.E, $scope.vars.C]
                    ];
                }
            }



            if ($scope.currentSection == 1) {
                $scope.sectionOfYes = 1;
            }

        }

        /**
         * Metodo para recomendar carrera sin ningún orden específico en las letras RIASEC
         * @param arrayOfCodes es un array con 1 unos para las letras mayores
         * @returns {Array} array con solo los string de las carreras disponibles
         */
        $scope.findCareerWithoutOrder = function(arrayOfCodes) {
            var spaceWhereCareerIs = [0];
            var careersAvailable = [];

            for (var i = 1; i < $scope.careersNoOrders.length; i++) {
                var weNeedThree = 0;
                if (arrayOfCodes.R == $scope.careersNoOrders[i].R && arrayOfCodes.R==1) weNeedThree++;
                if (arrayOfCodes.I == $scope.careersNoOrders[i].I && arrayOfCodes.I==1) weNeedThree++;
                if (arrayOfCodes.A == $scope.careersNoOrders[i].A && arrayOfCodes.A==1) weNeedThree++;
                if (arrayOfCodes.S == $scope.careersNoOrders[i].S && arrayOfCodes.S==1) weNeedThree++;
                if (arrayOfCodes.E == $scope.careersNoOrders[i].E && arrayOfCodes.E==1) weNeedThree++;
                if (arrayOfCodes.C == $scope.careersNoOrders[i].C && arrayOfCodes.C==1) weNeedThree++;


                if (weNeedThree==3) {
                    spaceWhereCareerIs.push(i);
                    console.log("Llegamos aqui", spaceWhereCareerIs.length,
                    spaceWhereCareerIs[0], spaceWhereCareerIs[1]);

                } else {
                    console.log(weNeedThree);
                }
            }

            if (spaceWhereCareerIs.length  == 1) {
                careersAvailable.push($scope.careersNoOrders[spaceWhereCareerIs[0]].name);
                console.log(($scope.careersNoOrders[spaceWhereCareerIs[0]].name));
            } else {
                for (var i = 1; i < spaceWhereCareerIs.length; i++) {
                   careersAvailable.push($scope.careersNoOrders[spaceWhereCareerIs[i]].name);
                    console.log(($scope.careersNoOrders[spaceWhereCareerIs[i]].name));
                }
            }

            return careersAvailable;

        }

        /**
         * Método para encontrar todas las carreras posibles
         * @param threeMayors es un objeto de la primera, segunda y tercera letra
         */
        $scope.findCareer = function(threeMayors) {
            var first = threeMayors.primer;
            var second = threeMayors.segundo;
            var third = threeMayors.tercer;

            $scope.firstLetter = first.letter;
            $scope.secondLetter = second.letter;
            $scope.thirdLetter = third.letter;

            var combination = first.letter + second.letter + third.letter + "";
            var careersToSuggest = [];

            $scope.suggestedCode = combination;

            careersToSuggest = $scope.searchThroughCombination(combination, careersToSuggest);


        if (careersToSuggest[0].code!="0") {
            // Carreras encontradas
            //return careersToSuggest;
            $scope.careersSuggestions = careersToSuggest;
            $scope.showPsMessage = true;
        }
        else {
            // Carreras no encontradas
            //return false;

                console.log("en este lugar por cambio de orden");
                var combination2 = first.letter + third.letter +  second.letter + "";
                var careersTem = $scope.searchThroughCombination(combination2, careersToSuggest);
                careersTem.shift();

                if (careersTem[0].code!="0") {
                    //console.log("no lo logramos!");
                    $scope.careersSuggestions = careersTem;
                    $scope.showPsMessage = true;

                } else {

                    $scope.noOrdinaryCareer = true;
                    $scope.careersSuggestions = careersToSuggest;


                    $scope.careersSuggestionsNoOrder = $scope.findCareerWithoutOrder($scope.setOnesForLettersInCareer(first,second,third));

                    console.log($scope.careersSuggestionsNoOrder[0]);
                    if($scope.careersSuggestionsNoOrder[0]=="No hemos encontrado una carrera") {
                        $scope.showNothingFound = true;
                    } else {
                        $scope.showPsMessage = true;
                    }

                }

        }

        }

        /**
         * Método para buscar la carrera
         * @param combination es el valor de la string del resultado
         * @param careersToSuggest es el array de carreras que se modificará
         * @returns {*} el mismo array en el parámetro con todas las modificaciones
         */
        $scope.searchThroughCombination = function(combination, careersToSuggest) {
            if (combination === "SIC") {
                careersToSuggest.push($scope.careers[19]); // Donde está la carrera SIC
                $scope.showPsMessage = true;
                $scope.noOrdinaryCareer = false; // Importante: marcar como carrera ordinaria
                return careersToSuggest;
            }
            else if (combination === "SIA") {
                careersToSuggest.push($scope.careers[17]); 
                $scope.showPsMessage = true;
                $scope.noOrdinaryCareer = false;
                return careersToSuggest;
            }
            
            if (combination==$scope.careers[1].code) { // ERS
                careersToSuggest.push($scope.careers[1]);
            }
            else if (combination==$scope.careers[2].code) { // ESA
                careersToSuggest.push($scope.careers[2]);
                careersToSuggest.push($scope.careers[3]);
                careersToSuggest.push($scope.careers[5]);
            }
            else if (combination==$scope.careers[3].code) { // ESA
                careersToSuggest.push($scope.careers[3]);
                careersToSuggest.push($scope.careers[2]);
                careersToSuggest.push($scope.careers[5]);
            }
            else if (combination==$scope.careers[4].code) { // AIR
                careersToSuggest.push($scope.careers[4]);
            }
            else if (combination==$scope.careers[5].code) { // ESA
                careersToSuggest.push($scope.careers[5]);
                careersToSuggest.push($scope.careers[2]);
                careersToSuggest.push($scope.careers[3]);
            }
            else if (combination==$scope.careers[6].code) { // ESC
                careersToSuggest.push($scope.careers[6]);

            }
            else if (combination==$scope.careers[7].code) { // ESI
                careersToSuggest.push($scope.careers[7]);
            }
            else if (combination==$scope.careers[8].code) { // AES
                careersToSuggest.push($scope.careers[8]);
            }
            else if (combination==$scope.careers[9].code) { // SAE
                careersToSuggest.push($scope.careers[9]);
            }
            else if (combination==$scope.careers[10].code) { // IRE
                careersToSuggest.push($scope.careers[10]);
                careersToSuggest.push($scope.careers[12]);
            }
            else if (combination==$scope.careers[11].code) { // EIR
                careersToSuggest.push($scope.careers[11]);
            }
            else if (combination==$scope.careers[12].code) { // IRE
                careersToSuggest.push($scope.careers[12]);
            }
            else if (combination==$scope.careers[13].code) { // IRC
                careersToSuggest.push($scope.careers[13]);
            }
            else if (combination==$scope.careers[14].code) { // ASE
                careersToSuggest.push($scope.careers[14]);
            }
            else if (combination==$scope.careers[15].code) { // IRS
                careersToSuggest.push($scope.careers[15]);
                careersToSuggest.push($scope.careers[16]);
            }
            else if (combination==$scope.careers[16].code) { // IRS
                careersToSuggest.push($scope.careers[16]);
                careersToSuggest.push($scope.careers[15]);
            }
            else if (combination==$scope.careers[17].code) { // SIA
                careersToSuggest.push($scope.careers[17]);
            }
            else if (combination==$scope.careers[18].code) { // IES
                careersToSuggest.push($scope.careers[18]);
            } else {
                careersToSuggest.push($scope.careers[0])
            }

            return careersToSuggest;
        }

        /**
         * Método que establecerá unos para la letra a comparar con el archivo JSON
         * @param first es el objeto de la primera letra
         * @param second es el objeto de la segunda letra
         * @param third es el objeto de la tercera letra
         * @returns {{R: string, I: string, A: string, S: string, E: string, C: string}} es un array con el valor respectivo
         */
        $scope.setOnesForLettersInCareer = function(first,second,third) {
            var arrayOfCodes = {
                "R":"0",
                "I":"0",
                "A":"0",
                "S":"0",
                "E":"0",
                "C":"0"
            };

            if (first.letter == "R") {
                arrayOfCodes.R = "1";
            }
            else if (first.letter == "I") {
                arrayOfCodes.I = "1";
            }
            else if (first.letter == "A") {
                arrayOfCodes.A = "1";
            }
            else if (first.letter == "S") {
                arrayOfCodes.S = "1";
            }
            else if (first.letter == "E") {
                arrayOfCodes.E = "1";
            }
            else if (first.letter == "C") {
                arrayOfCodes.C = "1";
            }
            if (second.letter == "R") {
                arrayOfCodes.R = "1";
            }
            else if (second.letter == "I") {
                arrayOfCodes.I = "1";
            }
            else if (second.letter == "A") {
                arrayOfCodes.A = "1";
            }
            else  if (second.letter == "S") {
                arrayOfCodes.S = "1";
            }
            else if (second.letter == "E") {
                arrayOfCodes.E = "1";
            }
            else if (second.letter == "C") {
                arrayOfCodes.C = "1";
            }
            if (third.letter == "R") {
                arrayOfCodes.R = "1";
            }
            else if (third.letter == "I") {
                arrayOfCodes.I = "1";
            }
            else if (third.letter == "A") {
                arrayOfCodes.A = "1";
            }
            else if (third.letter == "S") {
                arrayOfCodes.S = "1";
            }
            else  if (third.letter == "E") {
                arrayOfCodes.E = "1";
            }
            else if (third.letter == "C") {
                arrayOfCodes.C = "1";
            }

            return arrayOfCodes;
        }

        /**
         * Método para encontrar las tres letras mayores de un array sin preocuparse por los valores repetidos
         * @param array de todos los valores de las letras recopiladas de las preguntas
         * @returns {{}} literal object de todos los objetos de las tres letras mayores con propiedades de valor y letra
         */
        $scope.findThreeMayors = function(array) { 
            var R = array[0];
            var I = array[1];
            var A = array[2];
            var S = array[3];
            var E = array[4];
            var C = array[5];

            var Robj = {value: R, letter: textVars[0]};
            var Iobj = {value: I, letter: textVars[1]};
            var Aobj = {value: A, letter: textVars[2]};
            var Sobj = {value: S, letter: textVars[3]};
            var Eobj = {value: E, letter: textVars[4]};
            var Cobj = {value: C, letter: textVars[5]};

            var valores = [
                {obj: Robj, valor: R},
                {obj: Iobj, valor: I},
                {obj: Aobj, valor: A},
                {obj: Sobj, valor: S},
                {obj: Eobj, valor: E},
                {obj: Cobj, valor: C}
            ];

            // Ordenar de mayor a menor
            valores.sort((a, b) => {
                if (b.valor === a.valor) {
                    // Si hay empate, mantener el orden original basado en RIASEC
                    return valores.indexOf(a) - valores.indexOf(b);
                }
                return b.valor - a.valor;
            });

            var primerMayor = valores[0].obj;
            var segundoMayor = valores[1].obj;
            var tercerMayor = valores[2].obj;

            var mayores = {
                primer: primerMayor,
                segundo: segundoMayor,
                tercer: tercerMayor
            };

            console.log("Prueba: ", primerMayor.value, primerMayor.letter, 
                          segundoMayor.value, segundoMayor.letter, 
                          tercerMayor.value, tercerMayor.letter);

            return mayores;
        }

        /**
         * Método para mostrar una alerta
         * @param whichalert especifica cuál alerta se mostrará con un número del 0 al n
         */
        $scope.dialogNew = function(whichalert, message, title) {
            switch (whichalert) {
                case 0: {
                    BootstrapDialog.alert(message);
                    break;
                }
                case 1: {
                    var $textAndPic = $('<div></div>');
                    $textAndPic.append('<p>Te permite conocer cuál es la combinación de siglas de personalidad para poder establecer a que carrera te asemejas.</p><p>Se componen normalmente de los diferentes estilos como Realista (R), Artística (A), Social (S), Investigativa (I), Emprendimiento (E) y Convencional (C). </p><br />');
                    $textAndPic.append('<p>Ejemplo:</p><p>Para el caso del siguiente gráfico podemos ver como cada personalidad tiene un numero. En orden de mayor a menor, las primeras tres te especificaran la combinación que te corresponde de acuerdo a la personalidad.</p>');
                    $textAndPic.append('<img width="100%" src="/assets/hollandHex.PNG" />');
                    $textAndPic.append('<p>Para este ejemplo, el orden seria Social, Investigativa y Artística dando como resultado <strong>SIA</strong></p>');

                    BootstrapDialog.show({
                        type: BootstrapDialog.TYPE_WARNING,
                        title: 'Información sobre combinaciones',
                        message: $textAndPic,
                        buttons: [{
                            label: 'Cerrar',
                            action: function(dialogRef){
                                dialogRef.close();
                            }
                        }]
                    });
                    break;
                }
                case 2: {
                    var $textAndPic = $('<div></div>');
                    $textAndPic.append('<p>Al conocer ya tu combinación, se conoce entonces los tres estilos principales de personalidad de Holland que posees.</p><p>Por lo que esta sección busca explicarte cada uno de la manera más especifica posible, y clara.</p><br />');
                    BootstrapDialog.show({
                        type: BootstrapDialog.TYPE_WARNING,
                        title: 'Información sobre estilos de personalidad',
                        message: $textAndPic,
                        buttons: [{
                            label: 'Cerrar',
                            action: function(dialogRef){
                                dialogRef.close();
                            }
                        }]
                    });
                    break;
                }
                case 3: {
                    var $textAndPic = $('<div></div>');
                    $textAndPic.append('<p>Te permite conocer sobre a que carrera tu perfil aplica con un porcentaje de acierto de 99%, ya que dicha carrera es especifica para el estilo de personalidad que tienes, y el orden de importancia de cada una individualmente.</p>');
                    $textAndPic.append('<p>Es importante hacer notar que las carreras planteadas aquí son las ofrecidas en Bolivia, y aún asi no son todas. Dicha aclaración es para que se comprenda que puede existir una carrera con dicha personalidad, pero no se encuentra entre las principales ofrecidas en nuestro país.</p>');
                    BootstrapDialog.show({
                        type: BootstrapDialog.TYPE_WARNING,
                        title: 'Información sobre oferta acádemica',
                        message: $textAndPic,
                        buttons: [{
                            label: 'Cerrar',
                            action: function(dialogRef){
                                dialogRef.close();
                            }
                        }]
                    });
                    break;
                }
                case 4: {
                    var $textAndPic = $('<div></div>');
                    $textAndPic.append('<p>Te permite conocer sobre las carreras que tienen el mismo perfil pero sin importar el orden de la combinación que tienes. Es decir, las carreras que presentan cualquiera de las tres letras que corresponden a tus estilos serán mostradas aqui.</p>');
                    $textAndPic.append('<p>La probabilidad de un acierto en esta área a una respuesta más concreta se ve reducida desde un 20% hasta un 80% para algunos casos. Por lo que es importante que se plantee una cita con un psícologo vocacional</p>');
                    BootstrapDialog.show({
                        type: BootstrapDialog.TYPE_WARNING,
                        title: 'Información sobre oferta acádemica sin peso de personalidad',
                        message: $textAndPic,
                        buttons: [{
                            label: 'Cerrar',
                            action: function(dialogRef){
                                dialogRef.close();
                            }
                        }]
                    });
                    break;
                }
                case 5: {
                    var $textAndPic = $('<div></div>');
                    $textAndPic.append('<p>Esta sección muestra información relacionada a la necesidad de visitar un psícologo vocacional, y de cúal seria el procedimiento si fuese necesario. </p>');
                    $textAndPic.append('<p>Por ejemplo, si el sistema recomienda una carrera; dicha decisión es recomendada que se converse con un psícologo para que haga un análisis más profundo, y principalmente si la persona no se siente agusto con la carrera sugerida para que otra alternativa sea mostrada.</p>');
                    BootstrapDialog.show({
                        type: BootstrapDialog.TYPE_WARNING,
                        title: 'Información sobre concclusión',
                        message: $textAndPic,
                        buttons: [{
                            label: 'Cerrar',
                            action: function(dialogRef){
                                dialogRef.close();
                            }
                        }]
                    });
                    break;
                }
            }
        }

        /**
         * Método que funciona como botón de reinicio
         */
        $scope.restartEverything = function() {
            window.location.reload();
        }

        /**
         * Método para imprimir solo el DIV de resultados
         * @param divName es el ID del DIV a imprimir
         */
        $scope.printDiv = function (divName) {
            $timeout(function() {
                var printContents = document.getElementById(divName).cloneNode(true);
                var canvas = document.getElementById('bar');
                
                if (canvas) {
                    html2canvas(canvas).then(function(canvasImage) {
                        var img = canvasImage.toDataURL('image/png');
                        var imgElement = document.createElement('img');
                        imgElement.src = img;
                        var canvasParent = printContents.querySelector('#bar').parentNode;
                        canvasParent.replaceChild(imgElement, printContents.querySelector('#bar'));
                        
                        var printWindow = window.open('', '_blank');
                        printWindow.document.write('<html><head><title>Resultados del Test</title>');
                        printWindow.document.write('<link rel="stylesheet" href="css/bootstrap.min.css">');
                        printWindow.document.write('<style>body { padding: 20px; } img { max-width: 100%; height: auto; }</style>');
                        printWindow.document.write('</head><body>');
                        printWindow.document.write(printContents.innerHTML);
                        printWindow.document.write('</body></html>');
                        printWindow.document.close();

                        printWindow.onload = function() {
                            printWindow.focus();
                            printWindow.print();
                            printWindow.onafterprint = function() {
                                printWindow.close();
                                $timeout(function() {
                                    // Forzar actualización del gráfico
                                    if ($scope.chart) {
                                        $scope.chart.update();
                                    }
                                    $scope.$apply();
                                });
                            };
                        };
                    });
                } else {
                    console.error("Canvas element not found");
                }
            }, 500);
        };

        /**
         * Metodo para establecer todos los mensajes por letras RIASEC
         */
        $scope.setMessages = function() {
            if ($scope.firstLetter == "R") {
                $scope.messages.push($scope.personalities[0]);
            }
            else if ($scope.firstLetter == "I") {
                $scope.messages.push($scope.personalities[1]);
            }
            else if ($scope.firstLetter == "A") {
                $scope.messages.push($scope.personalities[2]);
            }
            else if ($scope.firstLetter == "S") {
                $scope.messages.push($scope.personalities[3]);
            }
            else if ($scope.firstLetter == "E") {
                $scope.messages.push($scope.personalities[4]);
            }
            else if ($scope.firstLetter == "C") {
                $scope.messages.push($scope.personalities[5]);
            }
            if ($scope.secondLetter == "R") {
                $scope.messages.push($scope.personalities[0]);
            }
            else if ($scope.secondLetter == "I") {
                $scope.messages.push($scope.personalities[1]);
            }
            else if ($scope.secondLetter == "A") {
                $scope.messages.push($scope.personalities[2]);
            }
            else  if ($scope.secondLetter == "S") {
                $scope.messages.push($scope.personalities[3]);
            }
            else if ($scope.secondLetter == "E") {
                $scope.messages.push($scope.personalities[4]);
            }
            else if ($scope.secondLetter == "C") {
                $scope.messages.push($scope.personalities[5]);
            }
            if ($scope.thirdLetter == "R") {
                $scope.messages.push($scope.personalities[0]);
            }
            else if ($scope.thirdLetter == "I") {
                $scope.messages.push($scope.personalities[1]);
            }
            else if ($scope.thirdLetter == "A") {
                $scope.messages.push($scope.personalities[2]);
            }
            else if ($scope.thirdLetter == "S") {
                $scope.messages.push($scope.personalities[3]);
            }
            else  if ($scope.thirdLetter == "E") {
                $scope.messages.push($scope.personalities[4]);
            }
            else if ($scope.thirdLetter == "C") {
                $scope.messages.push($scope.personalities[5]);
            }
        }

        /**
         * Funcon para que endofQuestions envíe una notificación al acabar el test.
         */
        $timeout(function () {
            $scope.$watch('endOfQuestions', function() {
                if ($scope.endOfQuestions) {
                    var careersTemp = $scope.findCareer($scope.findThreeMayors([$scope.vars.R, $scope.vars.I, $scope.vars.A, $scope.vars.S, $scope.vars.E, $scope.vars.C]))
                    $scope.setMessages();
                    
                    // Asegurarnos de que tenemos el código antes de guardar
                    if ($scope.suggestedCode) {
                        $scope.guardarResultados();
                    } else {
                        console.error('No hay código sugerido para guardar');
                    }
                }
            });
        });

        $scope.guardarResultados = function() {
            if (!$scope.suggestedCode) {
                console.log('No hay código para guardar');
                return;
            }

            var datos = {
                resultados: {
                    codigo_sugerido: $scope.suggestedCode
                }
            };

            $.ajax({
                url: 'paginas/save_pov_result.php',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(datos),
                success: function(response) {
                    console.log('Respuesta:', response);
                    if (response.success) {
                        console.log('Guardado exitoso:', response.message);
                    } else {
                        console.error('Error:', response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error de conexión:', error);
                }
            });
        };
    });