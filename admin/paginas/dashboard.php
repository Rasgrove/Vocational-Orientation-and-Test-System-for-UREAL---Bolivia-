<!--Body INICIA-->
        <div class="main">
        <link rel="stylesheet" type="text/css" href="/admin/css/admin_styles2.css">
            <div class="content">
                <div class="report">
                    <div class="header-container">
                        <h2><u>Panel de Control - TOV/PAD</u></h2>
                        <div class="access-level">
                            <span>NIVEL DE ACCESO: </span>
                            <strong class="access-type"><?php echo strtoupper($_SESSION['tipo_usuario']); ?></strong>
                            <div class="permissions">
                                <small>Permisos: 
                                <?php
                                switch($_SESSION['tipo_usuario']) {
                                    case 'superadmin':
                                        echo "Gestión total del sistema (usuarios, pruebas, preguntas, resultados, configuración) y emisión de reportes en excel";
                                        break;
                                    case 'admin':
                                        echo "Gestión de becas, semestres, estudiantes. Emisión de reportes en excel y visualización de pruebas y resultados";
                                        break;
                                    case 'invitado':
                                        echo "Emisión de reportes en excel y visualización de estudiantes y resultados";
                                        break;
                                    default:
                                        echo "Permisos no definidos";
                                }
                                ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="welcome-banner">
                        <h3>Bienvenido al Sistema de Administración</h3>
                        <p>Este panel le permite gestionar las Pruebas de Aptitud y Destrezas (PAD) y visualizar el funcionamiento del Test de Orientación Vocacional (TOV) de la Universidad Real.</p>
                        <div class="quick-instructions">
                            <p>Utilice el menú amarillo superior para navegar entre las diferentes funciones del sistema según sus permisos de acceso.</p>
                        </div>
                    </div>

                    <div class="dashboard-grid">
                        <div class="dashboard-column pad">
                            <div class="welcome-section pad">
                                <div class="section-header">
                                    <i class="fas fa-clipboard-check"></i>
                                    <h3>Pruebas de Aptitud y Destrezas (PAD)</h3>
                                </div>
                                <div class="dash-info-container">
                                    <div class="dash-info-item">
                                        <h3>Estudiantes</h3>
                                        <p><?php 
                                            $query = "SELECT COUNT(*) as total FROM t_estudiante WHERE estado=0";
                                            $res = $obj->execute_query($conn,$query);
                                            $row = $obj->fetch_data($res);
                                            echo $row['total'];
                                        ?></p>
                                    </div>
                                    <div class="dash-info-item">
                                        <h3>Pruebas (PAD)</h3>
                                        <p><?php 
                                            $query = "SELECT COUNT(*) as total FROM t_prueba WHERE estado=0";
                                            $res = $obj->execute_query($conn,$query);
                                            $row = $obj->fetch_data($res);
                                            echo $row['total'];
                                        ?></p>
                                    </div>
                                    <div class="dash-info-item">
                                        <h3>Preguntas (PAD)</h3>
                                        <p><?php 
                                            $query = "SELECT COUNT(*) as total FROM t_pregunta WHERE estado=0";
                                            $res = $obj->execute_query($conn,$query);
                                            $row = $obj->fetch_data($res);
                                            echo $row['total'];
                                        ?></p>
                                    </div>
                                    <div class="dash-info-item">
                                        <h3>Resultados</h3>
                                        <p><?php 
                                            $query = "SELECT COUNT(*) as total FROM t_resultado_resumen WHERE estado=0";
                                            $res = $obj->execute_query($conn,$query);
                                            $row = $obj->fetch_data($res);
                                            echo $row['total'];
                                        ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="dashboard-column tov">
                            <div class="welcome-section tov">
                                <div class="tov-info-highlight">
                                    <div class="tov-header">
                                        <i class="fas fa-graduation-cap"></i>
                                        <h3>Test de Orientación Vocacional (TOV)</h3>
                                    </div>
                                    <p>Explore las herramientas de orientación vocacional:</p>
                                    <div class="tov-navigation">
                                        <button onclick="scrollToSection('riasec-theory')" class="tov-nav-btn">
                                            <i class="fas fa-book"></i>
                                            Teoría RIASEC
                                        </button>
                                        <button onclick="scrollToSection('dashboard-riasec-dictionary')" class="tov-nav-btn">
                                            <i class="fas fa-search"></i>
                                            Diccionario de Combinaciones
                                        </button>
                                        <button onclick="scrollToSection('dashboard-expert-system')" class="tov-nav-btn">
                                            <i class="fas fa-brain"></i>
                                            Sistema Experto
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php 
                        if(isset($_SESSION['success']))
                        {
                            echo $_SESSION['success'];
                            unset($_SESSION['success']);
                        }
                        if(isset($_SESSION['fail']))
                        {
                            echo $_SESSION['fail'];
                            unset($_SESSION['fail']);
                        }
                    ?>
                    
                    <div class="riasec-theory">
                        <h3>TEORÍA RIASEC DE HOLLAND</h3>
                        
                        <div class="theory-content">
                            <div class="theory-intro">
                                <p>La teoría RIASEC, desarrollada por John Holland, propone que tanto las personas como los ambientes 
                                laborales pueden clasificarse en seis tipos básicos de personalidad vocacional:</p>
                            </div>

                            <div class="theory-principles">
                                <h4>PRINCIPIOS FUNDAMENTALES</h4>
                                <ul>
                                    <li><strong>Elección Vocacional:</strong> Las personas buscan ambientes que les permitan ejercitar sus destrezas, expresar sus actitudes y valores.</li>
                                    <li><strong>Congruencia:</strong> Mayor satisfacción cuando la personalidad y el ambiente son compatibles.</li>
                                    <li><strong>Códigos de Tres Letras:</strong> Cada persona puede describirse por su grado de semejanza con los seis tipos, representado por las tres letras más dominantes.</li>
                                </ul>
                            </div>

                            <div class="theory-hexagon">
                                <h4>MODELO HEXAGONAL</h4>
                                <p>Los tipos se organizan en un hexágono donde:</p>
                                <ul>
                                    <li>Tipos adyacentes son más similares (R-I, I-A, A-S, S-E, E-C, C-R)</li>
                                    <li>Tipos opuestos representan personalidades contrastantes (R-S, I-E, A-C)</li>
                                    <li>La distancia entre tipos representa su grado de compatibilidad</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="holland-info">
                        <h3>Tipos de Personalidad según Holland</h3>
                        <div class="holland-types">
                            <div class="type realista">
                                <h4>R - Realista</h4>
                                <p>El prototipo es de una persona físicamente fuerte, poco sociable, tiene buena coordinación motora y es hábil; poca capacidad verbal e interpersonal; prefiere los problemas concretos a los abstractos; se ve a sí mismo como agresivo y decidido, con valores políticos y económicos convencionales.</p>
                            </div>
                            <div class="type investigador">
                                <h4>I - Intelectual</h4>
                                <p>El prototipo se concentra en su trabajo, a veces, es introvertido y poco sociable; prefiere meditar los problemas a resolverlos activamente; necesita comprender las cosas; le gustan las tareas ambiguas, posee valores y actitudes poco convencionales.</p>
                            </div>
                            <div class="type artistico">
                                <h4>A - Artístico</h4>
                                <p>El prototipo es insociable; evita los problemas sumamente complicados o que exigen gran capacidad física; se parece al tipo intelectual por ser introvertido y poco sociable, pero se diferencia de él por su necesidad de expresión individual, por ser menos egocéntrico y más sensible.</p>
                            </div>
                            <div class="type social">
                                <h4>S - Social</h4>
                                <p>El prototipo es sociable, responsable, sensible, humanista, religioso; necesita llamar la atención; posee capacidad verbal e interpersonal; evita resolver problemas intelectualmente, la actividad física y las demasiado ordenadas; prefiere resolver los problemas mediante los sentimientos.</p>
                            </div>
                            <div class="type emprendedor">
                                <h4>E - Emprendedor</h4>
                                <p>El prototipo tiene capacidad verbal para vender, dominar y acaudillar; se ve a sí mismo como un líder fuerte y decidido; evita el lenguaje concreto y las situaciones laborales que exijan largos períodos de esfuerzo intelectual.</p>
                            </div>
                            <div class="type convencional">
                                <h4>C - Convencional</h4>
                                <p>El prototipo prefiere actividades organizadas verbales y nominativas, y puestos subordinados; es adaptable (extrovertido); evita las situaciones ambiguas y los problemas que impliquen relaciones interpersonales y capacidad física; es eficiente en tareas bien organizadas.</p>
                            </div>
                        </div>
                    </div>

                    <div class="dashboard-riasec-dictionary">
                        <h3>DICCIONARIO DE CÓDIGOS RIASEC</h3>
                        
                        <div class="dictionary-explanation">
                            <div class="explanation-content">
                                <i class="fas fa-info-circle"></i>
                                <p>Esta herramienta le permite:</p>
                                <ul>
                                    <li>Consultar el significado de cualquier combinación RIASEC de 3 letras</li>
                                    <li>Entender los resultados específicos de un estudiante ingresando su código</li>
                                    <li>Ver carreras recomendadas para cada combinación</li>
                                    <li><span style="color: #FF0000;">DE HABER UN ERROR CON EL SISTEMA EXPERTO O RESULTADO DE CÓDIGOS RIASEC, PUEDES CONSULTAR LA COMBINACIÓN AQUÍ PARA TENER UNA RESPUESTA SEGURA</span></li>

                                </ul>
                                <p class="note"><strong>Nota:</strong> El orden de las letras es importante. Por ejemplo, "SAE" y "ASE" pueden sugerir carreras diferentes aunque contengan las mismas letras.</p>
                            </div>
                        </div>
                        
                        <div class="dashboard-riasec-search">
                            <p>Ingrese una combinación de 3 letras para ver información detallada</p>
                            <div class="dashboard-search-container">
                                <input type="text" id="riasecCode" maxlength="3" placeholder="Ej: ASE">
                                <div class="dashboard-button-group">
                                    <button onclick="buscarRIASEC()">
                                        <i class="fas fa-search"></i>
                                        Más información de código RIASEC
                                    </button>
                                    <button onclick="toggleRiasecCard()" id="toggleButton" class="dashboard-toggle-btn" style="display: none;">
                                        <i class="fas fa-eye-slash"></i>
                                        Ocultar resultados
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="riasecCard" class="dashboard-riasec-card" style="display: none;">
                            <div class="dashboard-card-header">
                                <h3>INFORMACIÓN DEL CÓDIGO: <span id="codigoRiasec"></span></h3>
                            </div>
                            
                            <div class="card-content">
                                <div class="description-section">
                                    <h4>DESCRIPCIÓN GENERAL</h4>
                                    <div id="descripcionGeneral" class="description-text"></div>
                                    <div class="order-note">
                                        <i class="fas fa-info-circle"></i>
                                        <em>El orden de las letras es importante y puede influir en las recomendaciones. 
                                        Se recomienda considerar una evaluación profesional para obtener un análisis más detallado y preciso.</em>
                                    </div>
                                </div>

                                <div class="careers-section">
                                    <h4>CARRERAS SUGERIDAS</h4>
                                    <div id="carreras" class="careers-text"></div>
                                </div>
                            </div>
                            <div id="mensajeAdicional" style="display: none;"></div>
                        </div>
                    </div>

                    <div class="dashboard-expert-system">
                        <h3>FUNCIONAMIENTO DEL SISTEMA EXPERTO VOCACIONAL</h3>
                        
                        <div class="expert-system-explanation">
                            <div class="system-component">
                                <h4><i class="fas fa-brain"></i> Base de Conocimiento</h4>
                                <p>El sistema se fundamenta en tres archivos JSON que contienen el conocimiento experto:</p>
                                <ul>
                                    <li><strong>personalities.json:</strong> Contiene las definiciones detalladas de cada tipo RIASEC y sus características ocupacionales</li>
                                    <li><strong>careers.json:</strong> Almacena el mapeo directo entre códigos RIASEC y carreras recomendadas</li>
                                    <li><strong>questions.json:</strong> Define la estructura de evaluación con 32 preguntas binarias y 12 autoevaluaciones</li>
                                </ul>
                            </div>

                            <div class="system-component">
                                <h4><i class="fas fa-cogs"></i> Motor de Inferencia</h4>
                                <p>El proceso de razonamiento se ejecuta en App.js mediante tres fases:</p>
                                <ol>
                                    <li><strong>Recolección y Acumulación:</strong> 
                                        <ul>
                                            <li>Procesa respuestas binarias (Me gusta/No me gusta)</li>
                                            <li>Evalúa autovaloraciones en escala 1-7</li>
                                            <li>Acumula puntajes en variables R,I,A,S,E,C</li>
                                        </ul>
                                    </li>
                                    <li><strong>Análisis RIASEC (findThreeMayors):</strong>
                                        <ul>
                                            <li>Compara los puntajes acumulados</li>
                                            <li>Identifica las 3 letras con mayor puntuación</li>
                                            <li>Determina el orden de dominancia</li>
                                        </ul>
                                    </li>
                                    <li><strong>Matching de Carreras (findCareer):</strong>
                                        <ul>
                                            <li>Busca coincidencias exactas en careers.json</li>
                                            <li>Considera combinaciones alternativas si no hay match exacto</li>
                                            <li>Aplica reglas de inferencia para recomendaciones</li>
                                        </ul>
                                    </li>
                                </ol>
                            </div>

                            <div class="system-component">
                                <h4><i class="fas fa-chart-line"></i> Explicación</h4>
                                <p>La interfaz presenta los resultados en tres niveles:</p>
                                <ul>
                                    <li><strong>Visualización de Datos:</strong>
                                        <ul>
                                            <li>Gráfico radar mostrando los 6 puntajes RIASEC</li>
                                            <li>Código de 3 letras dominantes</li>
                                            <li>Indicadores de confianza en las recomendaciones</li>
                                        </ul>
                                    </li>
                                    <li><strong>Interpretación de Resultados:</strong>
                                        <ul>
                                            <li>Descripción de tipos de personalidad dominantes</li>
                                            <li>Explicación de la combinación específica</li>
                                            <li>Advertencias sobre limitaciones cuando aplique</li>
                                        </ul>
                                    </li>
                                    <li><strong>Recomendaciones:</strong>
                                        <ul>
                                            <li>Carreras con coincidencia exacta</li>
                                            <li>Alternativas basadas en códigos similares</li>
                                            <li>Sugerencias generales según el perfil</li>
                                        </ul>
                                    </li>
                                </ul>
                                
                            </div>  
                            <button onclick="abrirSimulador()" class="dashboard-button">
                                    <i class="fas fa-vial"></i>
                                Simulador de test rápido
                            </button>                      
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        

        <script>
            // Definir las combinaciones al inicio
            const carrerasEspecificas = {
                'ASE': 'Arte dramático, Danza (ballet, folklórico, moderno), Educación, Educación (de idioma extranjero), Ciencias de la Comunicación (Periodismo, relaciones públicas, publicidad), Psicología, Tecnología Médica',
                'SAE': 'Arte dramático, Danza (ballet, folklórico, moderno), Educación, Educación (de idioma extranjero), Ciencias de la Comunicación (Periodismo, relaciones públicas, publicidad), Psicología, Tecnología Médica',
                'ERS': 'Ingeniería Forestal, Ingeniería Zootecnia, Ingeniería Mecánica, Educación Física, Tecnología Médica, Policía Nacional (Oficiales), Educación, Administración',
                'ESA': 'Arte dramático, Danza (ballet, folklórico, moderno), Educación, Educación (de idioma extranjero), Ciencias de la Comunicación (Periodismo, relaciones públicas, publicidad), Psicología, Tecnología Médica',
                'AIR': 'Arquitectura, Meteorología, Medicina Humana, Geología, Geografía, Física, Antropologa, Astronomía, Química, Arqueología, Artes: Gráfico, Escultura, Grabado, Pintura',
                'ESC': 'Administración de Empresas, Psicología (Organizacional), Trabajo Social, Educación Física, Relaciones Industriales, Cooperativismo, Educación, Contador Público',
                'ESI': 'Biología, Farmacia y bioquímica, Administración, Licenciado en nutrición, Medicina Humana, Educación Física, Historia, Educación',
                'IRE': 'Ingenierías: Mecánica, de Petróleo, de minas, Agrónoma, de Sistemas, Mecánica de fluidos, Mecánica eléctrica, Metalúrgica, Pesquera, Textil, Administrativa, Aeronáutica, Química, Civil, Electrónica, Industrial, Agrícola, De Higiene y Seguridad Industrial, Sanitaria, Oficial de Marina, Oficial de Aviación, Oficial del Ejército, Administración, Física',
                'EIR': 'Ingenierías: Mecánica, de Petróleo, de minas, Agrónoma, de Sistemas, Mecánica de fluidos, Mecánica eléctrica, Metalúrgica, Pesquera, Textil, Administrativa, Aeronáutica, Química, Civil, Electrónica, Industrial, Agrícola, De Higiene y Seguridad Industrial, Sanitaria, Oficial de Marina, Oficial de Aviación, Oficial del Ejército, Administración, Física'
            };

            const carrerasGenerales = {
                'SEC': 'Administración de Empresas, Psicología (Organizacional), Trabajo Social, Educación Física, Relaciones Industriales, Cooperativismo, Educación, Contador Público',
                'IAS': 'Lingüística, Investigación Operativa, Economía, Matemáticas Puras, Estadística, Medicina Humana, Enfermería, Tecnología Médica, Psicología (Clínica/educacional), Literatura, Traducción e Interpretación, Filosofía, Música, Educación, Derecho, Sociología, Trabajo Social, Sacerdote/Monja, Bibliotecología, Educación Especial',
                'ASE': 'Arte dramático, Danza (ballet, folklórico, moderno), Educación, Educación (de idioma extranjero), Ciencias de la Comunicación (Periodismo, relaciones públicas, publicidad), Psicología, Tecnología Médica, Diplomacia, Administración, Derecho, Economía, Guía de Turismo',
                'RIE': 'Ingenierías (Mecánica, de Petróleo, de minas, Agrónoma, Mecánica de fluidos, Mecánica eléctrica, Metalúrgica, Pesquera, Textil, Administrativa, Aeronáutica, Química, Civil, Electrónica, Industrial, Agrícola, De Higiene y Seguridad Industrial, Sanitaria), Oficial de Marina, Oficial de Aviación, Oficial del Ejército, Administración, Física',
                'ISE': 'Biología, Farmacia y bioquímica, Administración, Licenciado en nutrición, Medicina Humana, Educación Física, Historia, Educación',
                'SIC': 'Educación (de matemáticas), Tecnología médica, Educación, Contabilidad, Traducción e intérprete',
                'ERS': 'Ingeniería Forestal, Ingeniería Zootecnia, Ingeniería Mecánica, Educación Física, Tecnología Médica, Policía Nacional (Oficiales), Educación, Administración',
                'RSC': 'Bramatología y nutrición, Cocina nacional e internacional, Sastrería/modistería',
                'ICE': 'Matemáticas (actuario), Administración (bancaria), Economista (Analista Financiero)',
                'ASC': 'Bibliotecología y Ciencias de la información, Secretariado, Peluquería, Manicurista',
                'RIA': 'Arquitectura, Meteorología, Medicina Humana, Geología, Geografía, Física, Antropología, Astronomía, Química, Arqueología, Artes (Gráfico, Escultura, Grabado, Pintura)',
                'RCE': 'Administración, Administración hotelera, Administración de turismo',
                'AEI': 'Decoración de interiores (Se recomienda evaluación adicional)',
                'ERA': 'Locución de radio y T.V. (Se recomienda evaluación adicional)',
                'ESA': 'Arte dramático, Danza (ballet, folklórico, moderno), Educación, Ciencias de la Comunicación (Periodismo, relaciones públicas, publicidad), Psicología, Tecnología Médica',
                'SAE': 'Arte dramático, Danza (ballet, folklórico, moderno), Educación, Ciencias de la Comunicación, Psicología, Tecnología Médica',
                'EIR': 'Ingenierías: Mecánica, de Petróleo, de minas, Agrónoma, de Sistemas, Mecánica de fluidos, Mecánica eléctrica, Metalúrgica, Pesquera, Textil, Administrativa, Aeronáutica, Química, Civil, Electrónica, Industrial, Agrícola',
                'IRC': 'Ingeniería en Sistemas, Ingeniería Civil',
                'IRS': 'Medicina, Odontología'
            };

            // Ocultar el botón de toggle inicialmente
            document.addEventListener('DOMContentLoaded', function() {
                const toggleButton = document.getElementById('toggleButton');
                toggleButton.style.display = 'none';
            });

            function getDescripcionLetra(letra) {
                const descripciones = {
                    'R': 'Realista - Preferencia por actividades prácticas y trabajo manual',
                    'I': 'Investigador - Orientación analítica y curiosidad científica',
                    'A': 'Artístico - Creatividad y expresión artística',
                    'S': 'Social - Interés por ayudar y trabajar con personas',
                    'E': 'Emprendedor - Liderazgo y persuasión',
                    'C': 'Convencional - Organización y atención al detalle'
                };
                return descripciones[letra] || '';
            }

            function formatRIASECLetter(letter) {
                return `<span class="dashboard-riasec-letter">${letter}</span>`;
            }

            function formatRIASECCode(code) {
                return code.split('').map(letter => 
                    `<span class="dashboard-riasec-letter">${letter}</span>`
                ).join('');
            }

            function formatCarreras(carreras) {
                if (typeof carreras === 'string') {
                    return carreras.split(/,(?![^(]*\))/)
                        .map(carrera => carrera.trim())
                        .join(', ');
                }
                return 'No se encontraron carreras para esta combinación.';
            }

            function getCarrerasSugeridas(codigo) {
                // Primero buscar en careers.json (combinaciones específicas)
                const carrerasEspecificas = {
                    "ESC": "Administración de Empresas, Psicología (Organizacional), Trabajo Social, Educación Física, Relaciones Industriales, Cooperativismo, Educación, Contador Público.",
                    "ESI": "Biología, Farmacia y bioquímica, Administración, Licenciado en nutrición, Medicina Humana, Educación Física, Historia, Educación.",
                    "AIR": "Arquitectura, Meteorología, Medicina Humana, Geología, Geografía, Física, Antropología, Astronomía, Química, Arqueología, Artes: Gráfico, Escultura, Grabado, Pintura.",
                    "IRC": "Ingeniería en Sistemas, Ingeniería Civil",
                    "IRS": "Medicina, Odontología",
                    "SIA": "Lingüística, Investigación Operativa, Economía, Matemáticas Puras, Estadística, Medicina Humana, Enfermería, Tecnología Médica.",
                    "SIC": "Educación (de matemáticas), Tecnología médica, Educación, Contabilidad, Traducción e intérprete",
                    "ERS": "Ingeniería Forestal, Ingeniería Zootecnia, Ingeniería Mecánica, Educación Física, Tecnología Médica, Policía Nacional (Oficiales), Educación, Administración.",
                    "ESA": "Arte dramático, Danza (ballet, folklórico, moderno), Educación, Educación (de idioma extranjero), Ciencias de la Comunicación (Periodismo, relaciones públicas, publicidad), Psicología, Tecnología Médica.",
                    "SAE": "Arte dramático, Danza (ballet, folklórico, moderno), Educación, Educación (de idioma extranjero), Ciencias de la Comunicación (Periodismo, relaciones públicas, publicidad), Psicología, Tecnología Médica.",
                    "IRE": "Ingenierías: Mecánica, de Petróleo, de minas, Agrónoma, de Sistemas, Mecánica de fluidos, Mecánica eléctrica, Metalúrgica, Pesquera, Textil, Administrativa, Aeronáutica, Química, Civil, Electrónica, Industrial, Agrícola, De Higiene y Seguridad Industrial, Sanitaria, Oficial de Marina, Oficial de Aviación, Oficial del Ejército, Administración, Física.",
                    "EIR": "Ingenierías: Mecánica, de Petróleo, de minas, Agrónoma, de Sistemas, Mecánica de fluidos, Mecánica eléctrica, Metalúrgica, Pesquera, Textil, Administrativa, Aeronáutica, Química, Civil, Electrónica, Industrial, Agrícola, De Higiene y Seguridad Industrial, Sanitaria, Oficial de Marina, Oficial de Aviación, Oficial del Ejército, Administración, Física.",
                    "ASE": "Arte dramático, Danza (ballet, folklórico, moderno), Educación, Educación (de idioma extranjero), Ciencias de la Comunicación (Periodismo, relaciones públicas, publicidad), Psicología, Tecnología Médica."
                };

                if (carrerasEspecificas[codigo]) {
                    return {
                        carreras: carrerasEspecificas[codigo],
                        esEspecifica: true
                    };
                }

                // Si no se encuentra en específicas, buscar en generales sin importar orden
                const letrasDelCodigo = new Set(codigo.split(''));
                const carrerasGenerales = {
                    'SEC': 'Administración de Empresas, Psicología (Organizacional), Trabajo Social, Educación Física, Relaciones Industriales, Cooperativismo, Educación, Contador Público',
                    'IAS': 'Lingüística, Investigación Operativa, Economía, Matemáticas Puras, Estadística, Medicina Humana, Enfermería, Tecnología Médica, Psicología (Clínica/educacional), Literatura, Traducción e Interpretación, Filosofía, Música, Educación, Derecho, Sociología, Trabajo Social, Sacerdote/Monja, Bibliotecología, Educación Especial',
                    'RIE': 'Ingenierías (Mecánica, de Petróleo, de minas, Agrónoma, Mecánica de fluidos, Mecánica eléctrica, Metalúrgica, Pesquera, Textil, Administrativa, Aeronáutica, Química, Civil, Electrónica, Industrial, Agrícola, De Higiene y Seguridad Industrial, Sanitaria), Oficial de Marina, Oficial de Aviación, Oficial del Ejército, Administración, Física',
                    'ISE': 'Biología, Farmacia y bioquímica, Administración, Licenciado en nutrición, Medicina Humana, Educación Física, Historia, Educación',
                    'RES': 'Ingeniería Forestal, Ingeniería Zootecnia, Ingeniería Mecánica, Educación Física, Tecnología Médica, Policía Nacional (Oficiales), Educación, Administración',
                    'RSC': 'Bramatología y nutrición, Cocina nacional e internacional, Sastrería/modistería',
                    'ICE': 'Matemáticas (actuario), Administración (bancaria), Economista (Analista Financiero)',
                    'CAS': 'Bibliotecología y Ciencias de la información, Secretariado, Peluquería, Manicurista',
                    'AIR': 'Arquitectura, Meteorología, Medicina Humana, Geología, Geografía, Física, Antropología, Astronomía, Química, Arqueología, Artes (Gráfico, Escultura, Grabado, Pintura)',
                    'CER': 'Administración, Administración hotelera, Administración de turismo',
                    'AEI': 'Decoración de interiores (Se recomienda evaluación adicional)',
                    'ERA': 'Locución de radio y T.V. (Se recomienda evaluación adicional)'
                };

                // Buscar coincidencia sin importar orden
                for (let [codigoGeneral, carreras] of Object.entries(carrerasGenerales)) {
                    const letrasGenerales = new Set(codigoGeneral.split(''));
                    if (letrasDelCodigo.size === letrasGenerales.size && 
                        [...letrasDelCodigo].every(letra => letrasGenerales.has(letra))) {
                        return {
                            carreras: carreras,
                            esEspecifica: false
                        };
                    }
                }

                return {
                    carreras: "No se encontraron carreras específicas para esta combinación. Se recomienda una evaluación profesional para obtener recomendaciones más precisas.",
                    esEspecifica: false
                };
            }

            function buscarRIASEC() {
                const codigo = document.getElementById('riasecCode').value.toUpperCase();
                
                if(!/^[RIASEC]{3}$/.test(codigo)) {
                    alert('Por favor, ingrese un código válido de 3 letras (R,I,A,S,E,C)');
                    return;
                }
                
                // Mostrar la cartilla y el botón de toggle
                const riasecCard = document.getElementById('riasecCard');
                const toggleButton = document.getElementById('toggleButton');
                riasecCard.style.display = 'block';
                toggleButton.style.display = 'inline-flex';
                toggleButton.innerHTML = '<i class="fas fa-eye-slash"></i> Ocultar resultados';
                
                // Actualizar el código en el título
                document.getElementById('codigoRiasec').textContent = codigo;
                
                // Generar descripción
                const descripcion = `
                    Las personas con el código ${formatRIASECCode(codigo)} tienden a combinar las siguientes características:<br><br>
                    ${formatRIASECLetter(codigo[0])}: ${getDescripcionLetra(codigo[0])}<br>
                    ${formatRIASECLetter(codigo[1])}: ${getDescripcionLetra(codigo[1])}<br>
                    ${formatRIASECLetter(codigo[2])}: ${getDescripcionLetra(codigo[2])}
                `;
                document.getElementById('descripcionGeneral').innerHTML = descripcion;
                
                // Buscar y mostrar carreras
                const resultado = getCarrerasSugeridas(codigo);
                console.log('Resultado de búsqueda:', resultado); // Para debugging
                
                // Mostrar las carreras
                document.getElementById('carreras').innerHTML = formatCarreras(resultado.carreras);
                
                // Manejar el mensaje adicional
                const mensajeAdicional = document.getElementById('mensajeAdicional');
                mensajeAdicional.style.display = 'none';
            }

            function toggleRiasecCard() {
                const riasecCard = document.getElementById('riasecCard');
                const toggleButton = document.getElementById('toggleButton');
                
                if (riasecCard.style.display === 'none') {
                    riasecCard.style.display = 'block';
                    toggleButton.innerHTML = '<i class="fas fa-eye-slash"></i> Ocultar resultados';
                } else {
                    riasecCard.style.display = 'none';
                    toggleButton.innerHTML = '<i class="fas fa-eye"></i> Mostrar resultados';
                }
            }

            // Asegurarnos de que las funciones auxiliares estén definidas
            function getDescripcionLetra(letra) {
                const descripciones = {
                    'R': 'Realista - Preferencia por actividades prácticas y trabajo manual',
                    'I': 'Investigador - Orientación analítica y curiosidad científica',
                    'A': 'Artístico - Creatividad y expresión artística',
                    'S': 'Social - Interés por ayudar y trabajar con personas',
                    'E': 'Emprendedor - Liderazgo y persuasión',
                    'C': 'Convencional - Organización y atención al detalle'
                };
                return descripciones[letra] || '';
            }

            function formatRIASECLetter(letter) {
                return `<span class="dashboard-riasec-letter">${letter}</span>`;
            }

            function formatRIASECCode(code) {
                return code.split('').map(letter => 
                    `<span class="dashboard-riasec-letter">${letter}</span>`
                ).join('');
            }

            function formatCarreras(carreras) {
                if (typeof carreras === 'string') {
                    return carreras.split(/,(?![^(]*\))/)
                        .map(carrera => carrera.trim())
                        .join(', ');
                }
                return 'No se encontraron carreras para esta combinación.';
            }

            function scrollToSection(sectionId) {
                const section = document.getElementsByClassName(sectionId)[0];
                section.scrollIntoView({ behavior: 'smooth' });
            }

            function abrirSimulador() {
                var ancho = 1000;
                var alto = 800;
                var posX = (screen.width/2)-(ancho/2);
                var posY = (screen.height/2)-(alto/2);
                
                window.open('../../paginas/test.html', 'Simulador POV', 
                    `width=${ancho},
                     height=${alto},
                     left=${posX},
                     top=${posY},
                     toolbar=no,
                     location=no,
                     status=no,
                     menubar=no,
                     scrollbars=yes,
                     resizable=yes`
                );
            }
        </script>
        <!--Body FIN-->
<head>
    <!-- otros elementos -->
    <link rel="stylesheet" type="text/css" href="/admin/css/admin_styles2.css">
</head>