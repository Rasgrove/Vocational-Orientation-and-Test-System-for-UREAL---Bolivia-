<!--Body INICIA-->
        <div class="main">
            <div class="content">
                <div class="report">
                    <form method="post" action="" class="forms" enctype="multipart/form-data">
                        <h2>Agregar Pregunta</h2>
                        <?php 
                            if(isset($_SESSION['add']))
                            {
                                echo $_SESSION['add'];
                                unset($_SESSION['add']);
                            }
                            if(isset($_SESSION['invalid']))
                            {
                                echo $_SESSION['invalid'];
                                unset($_SESSION['invalid']);
                            }
                            if(isset($_SESSION['upload']))
                            {
                                echo $_SESSION['upload'];
                                unset($_SESSION['upload']);
                            }
                        ?>
                        <div class="form-row">
                            <label for="pregunta"><strong>Pregunta:</strong></label>
                            <div class="input-container">
                                <textarea id="pregunta" name="pregunta" placeholder="Añade tu pregunta" required="true"></textarea>
                                <script>
                                    CKEDITOR.replace( 'pregunta' );
                                </script>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="image"><strong>Imagen:</strong></label>
                            <div class="input-container">
                                <input type="file" id="image" name="image" />
                            </div>
                        </div>
                        
                        <?php
                            for ($i = 1; $i <= 5; $i++) {
                                echo '<div class="form-row">
                                    <label for="respuesta_'.$i.'"><strong>Respuesta '.$i.':</strong></label>
                                    <div class="input-container">
                                        <input type="text" id="respuesta_'.$i.'" name="respuesta_'.$i.'" placeholder="Respuesta '.$i.'" required="true" />
                                    </div>
                                </div>';
                            }
                        ?>
                        
                        <div class="form-row">
                            <label for="respuesta"><strong>Respuesta:</strong></label>
                            <div class="input-container">
                                <select id="respuesta" name="respuesta">
                                    <?php
                                        for ($i = 1; $i <= 5; $i++) {
                                            echo '<option value="'.$i.'">Respuesta '.$i.'</option>';
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="explicacion"><strong>Explicación:</strong></label>
                            <div class="input-container">
                                <textarea id="explicacion" name="explicacion" placeholder="Explicación de ser la respuesta (opcional)"></textarea>
                                <script>
                                    CKEDITOR.replace( 'explicacion' );
                                </script>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="marcas"><strong>Puntos de la pregunta:</strong></label>
                            <div class="input-container">
                                <input type="number" id="marcas" name="marcas" placeholder="Puntos de la pregunta" min="1" max="5" step="1" required />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="categoria"><strong>Categoría:</strong></label>
                            <div class="input-container">
                                <select id="categoria" name="categoria">
                                    <option value="Verbal">Verbal</option>
                                    <option value="Lógica">Lógica</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="prueba"><strong>Prueba:</strong></label>
                            <div class="input-container">
                                <select id="prueba" name="prueba">
                                    <?php 
                                        //"Get" prueba desde la base de datos
                                        $t_nombre="t_prueba";
                                        $query=$obj->select_data($t_nombre);
                                        $res=$obj->execute_query($conn,$query);
                                        $count_rows=$obj->num_rows($res);
                                        if($count_rows>0)
                                        {
                                            while($row=$obj->fetch_data($res))
                                            {
                                                $id_prueba=$row['id_prueba'];
                                                $prueba_nombre=$row['prueba_nombre'];
                                                ?>
                                                <option value="<?php echo $id_prueba; ?>"><?php echo $prueba_nombre; ?></option>
                                                <?php
                                            }
                                        }
                                        else
                                        {
                                            ?>
                                            <option value="0">No categorizado</option>
                                            <?php
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label><strong>Activa?:</strong></label>
                            <div class="input-container radio-group">
                                <label><input type="radio" name="activado" value="si" /> Sí</label>
                                <label><input type="radio" name="activado" value="no" /> No</label>
                            </div>
                        </div>
                        <div class="form-row button-row">
                            <div class="button-container">
                                <input type="submit" name="submit" value="Agregar pregunta" class="btn-add" />
                                <a href="<?php echo SITEURL; ?>admin/index.php?page=preguntas"><button type="button" class="btn-delete">Cancelar</button></a>
                            </div>
                        </div>
                        
                        <div class="scoring-info-container">
                            <div class="scoring-info-box">
                                <h3 class="scoring-info-title">Información sobre Puntajes y Funcionamiento del Examen</h3>
                                
                                <div class="scoring-section">
                                    <h4>Asignación de Puntajes</h4>
                                    <ul>
                                        <li>El puntaje que asigne a cada pregunta influirá directamente en su peso dentro de la prueba</li>
                                        <li>Considere asignar puntajes más altos a preguntas que evalúen conceptos más importantes o complejos</li>
                                        <li>El puntaje total máximo de la prueba será la suma de los puntajes de todas las preguntas seleccionadas que le toquen responder al estudiante</li>
                                    </ul>
                                </div>

                                <div class="scoring-section">
                                    <h4>Orden y Selección de Preguntas</h4>
                                    <ul>
                                        <li>Las preguntas se seleccionan aleatoriamente del banco de preguntas según la categoría</li>
                                        <li>En el examen, primero se muestran todas las preguntas verbales, luego las lógicas</li>
                                        <li>El orden dentro de cada categoría es aleatorio para cada estudiante</li>
                                        <li>Se respeta el límite configurado de preguntas verbales y lógicas para cada prueba</li>
                                    </ul>
                                </div>

                                <div class="scoring-section">
                                    <h4>Cálculo Final</h4>
                                    <ul>
                                        <li>Las preguntas no respondidas se consideran incorrectas (0 puntos)</li>
                                        <li>El puntaje final se calcula como porcentaje: (puntos obtenidos / puntos totales) × 100</li>
                                        <li>Este cálculo es consistente ya sea que el estudiante termine normalmente, se le acabe el tiempo o cierre sesión</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <style>
                            .scoring-info-container {
                                margin: 30px 0;
                                padding: 20px;
                                background: #f8f9fa;
                                border-radius: 8px;
                                border: 1px solid #e9ecef;
                            }

                            .scoring-info-box {
                                max-width: 800px;
                                margin: 0 auto;
                            }

                            .scoring-info-title {
                                color: #2c3e50;
                                font-size: 1.2em;
                                margin-bottom: 20px;
                                padding-bottom: 10px;
                                border-bottom: 2px solid #3498db;
                                text-align: center;
                            }

                            .scoring-section {
                                background: white;
                                padding: 15px;
                                margin-bottom: 15px;
                                border-radius: 6px;
                                box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                            }

                            .scoring-section h4 {
                                color: #3498db;
                                margin-bottom: 10px;
                            }

                            .scoring-section ul {
                                list-style: none;
                                padding: 0;
                                margin: 0;
                            }

                            .scoring-section li {
                                margin-bottom: 8px;
                                padding-left: 20px;
                                position: relative;
                                line-height: 1.4;
                            }

                            .scoring-section li:before {
                                content: "•";
                                color: #3498db;
                                position: absolute;
                                left: 0;
                                font-weight: bold;
                            }
                        </style>

                        
                    </form>
                    
                    <?php 
                        if(isset($_POST['submit']))
                        {
                            //echo "Clicked";
                            //Administrar iamgenes de preguntas
                            if($_FILES['image']['name']!="")
                            {
                                //echo "Book Cover is Available";
                                //Get extension de archivo
                                $partes_nombre_archivo = explode('.', $_FILES['image']['name']);
                                $ext = end($partes_nombre_archivo);
                                //Checking if the file type is valid or not
                                $valid_file=$obj->check_image_type($ext);
                                if($valid_file==false)
                                {
                                    $_SESSION['invalid']="<div class='error'>Tipo de imagen no válido. Utilice el tipo de archivo JPG, PNG o GIF.</div>";
                                    header('location:'.SITEURL.'admin/index.php?page=agregar_pregunta');
                                    die();
                                }
                                //Subir si el arhivo es válido
                                //primero, se cambia nombre de imagen
                                $nuevo_nombre='PreguntaPAD_UREAL'.$obj->uniqid();
                                $preg_img_nombre=$nuevo_nombre.'.'.$ext;
                                //Añadir marca de agua al archivo de la imagen:
                                $source=$_FILES['image']['tmp_name'];
                                $destination="../imagenes/preguntas/".$preg_img_nombre;
                                $upload=$obj->upload_file($source,$destination);
                                if($upload==false)
                                {
                                    $_SESSION['upload']="<div class='error'>Error al subir la imagen de la pregunta. Intente nuevamente.</div>";
                                    header('location:'.SITEURL.'admin/index.php?page=agregar_pregunta');
                                    die();
                                }
                            }
                            else
                            {
                                $preg_img_nombre="";
                            }
                            //Get todos los valores desde el form
                            $pregunta=$obj->sanitize($conn,$_POST['pregunta']);
                            $respuesta_1=$obj->sanitize($conn,$_POST['respuesta_1']);
                            $respuesta_2=$obj->sanitize($conn,$_POST['respuesta_2']);
                            $respuesta_3=$obj->sanitize($conn,$_POST['respuesta_3']);
                            $respuesta_4=$obj->sanitize($conn,$_POST['respuesta_4']);
                            $respuesta_5=$obj->sanitize($conn,$_POST['respuesta_5']);
                           
                            $prueba=$obj->sanitize($conn,$_POST['prueba']);
                            if(isset($_POST['activado']))
                            {
                                $activado=$_POST['activado'];
                            }
                            else
                            {
                                $activado='si';
                            }
                            $respuesta=$obj->sanitize($conn,$_POST['respuesta']);
                            $explicacion=$obj->sanitize($conn,$_POST['explicacion']);
                            $marcas=$obj->sanitize($conn,$_POST['marcas']);
                            $categoria=$obj->sanitize($conn,$_POST['categoria']);
                            $fecha_actual = date('Y-m-d');
                            
                            $t_nombre='t_pregunta';
                            $data = "pregunta='$pregunta',
                                    respuesta_1='$respuesta_1',
                                    respuesta_2='$respuesta_2',
                                    respuesta_3='$respuesta_3',
                                    respuesta_4='$respuesta_4',
                                    respuesta_5='$respuesta_5',
                                    respuesta='$respuesta',
                                    explicacion='$explicacion',
                                    marcas='$marcas',
                                    categoria='$categoria',
                                    prueba='$prueba',
                                    activado='$activado',
                                    fecha='$fecha_actual',
                                    fecha_act='$fecha_actual',
                                    preg_img_nombre='$preg_img_nombre'
                                    ";
                            $query=$obj->insert_data($t_nombre,$data);
                            $res=$obj->execute_query($conn,$query);
                            if($res===true)
                            {
                                $_SESSION['add']="<div class='success'>Pregunta añadida satisfactoriamente.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=preguntas');
                            }
                            else
                            {
                                $_SESSION['add']="<div class='error'>Error al añadir pregunta. Por favor, intente nuevamente.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=agregar_pregunta');
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
        <!--Body FIN-->