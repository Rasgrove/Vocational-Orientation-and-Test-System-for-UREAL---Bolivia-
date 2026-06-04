<!--Body INICIO-->
        <?php 
            if(isset($_GET['id']))
            {
                $id_pregunta=$_GET['id'];
                $t_nombre='t_pregunta';
                $where="id_pregunta=$id_pregunta";
                $query=$obj->select_data($t_nombre,$where);
                $res=$obj->execute_query($conn,$query);
                $count_rows=$obj->num_rows($res);
                if($count_rows==1)
                {
                    $row=$obj->fetch_data($res);
                    $pregunta=$row['pregunta'];
                    $respuesta_1=$row['respuesta_1'];
                    $respuesta_2=$row['respuesta_2'];
                    $respuesta_3=$row['respuesta_3'];
                    $respuesta_4=$row['respuesta_4'];
                    $respuesta_5=$row['respuesta_5'];
                    $respuesta=$row['respuesta'];
                    $explicacion=$row['explicacion'];
                    $marcas=$row['marcas'];
                    $categoria=$row['categoria'];
                    $prueba_db=$row['prueba'];
                    $activado=$row['activado'];
                    $img_anterior=$row['preg_img_nombre'];
                }
                else
                {
                    header('location:'.SITEURL.'admin/index.php?page=preguntas');
                }
            }
            else
            {
                header('location:'.SITEURL.'admin/index.php?page=preguntas');
            }
        ?>
        <div class="main">
            <div class="content">
                <div class="report">
                    
                    <form method="post" action="" class="forms" enctype="multipart/form-data">
                        <h2>Actualizar Pregunta</h2>
                        <?php 
                            if(isset($_SESSION['validation']))
                            {
                                echo $_SESSION['validation'];
                                unset($_SESSION['validation']);
                            }
                            if(isset($_SESSION['update']))
                            {
                                echo $_SESSION['update'];
                                unset($_SESSION['update']);
                            }
                        ?>
                        <div class="form-row">
                            <label for="pregunta"><strong>Pregunta:</strong></label>
                            <div class="input-container">
                                <textarea id="pregunta" name="pregunta" required="true"><?php echo $pregunta; ?></textarea>
                                <script>
                                    CKEDITOR.replace( 'pregunta' );
                                </script>
                            </div>
                        </div>
                        
                        <?php 
                            if($img_anterior!="")
                            {
                                ?>
                                <div class="form-row">
                                    <label><strong>Imagen Anterior:</strong></label>
                                    <div class="input-container">
                                        <img src="<?php echo SITEURL; ?>imagenes/preguntas/<?php echo $img_anterior; ?>" />
                                    </div>
                                </div>
                                <?php
                            }
                        ?>
                        <input type="hidden" name="img_anterior" value="<?php echo $img_anterior; ?>" />
                        
                        <div class="form-row">
                            <label for="image"><strong>Nueva Imagen:</strong></label>
                            <div class="input-container">
                                <input type="file" id="image" name="image" />
                            </div>
                        </div>
                        
                        <?php
                            for ($i = 1; $i <= 5; $i++) {
                                echo '<div class="form-row">
                                    <label for="respuesta_'.$i.'"><strong>Respuesta '.$i.':</strong></label>
                                    <div class="input-container">
                                        <input type="text" id="respuesta_'.$i.'" name="respuesta_'.$i.'" value="'.${
                                            "respuesta_".$i
                                        }.'" required="true" />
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
                                            echo '<option '.($respuesta==$i ? "selected='selected'" : '').' value="'.$i.'">Respuesta '.$i.'</option>';
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="explicacion"><strong>Explicación:</strong></label>
                            <div class="input-container">
                                <textarea id="explicacion" name="explicacion"><?php echo $explicacion; ?></textarea>
                                <script>
                                    CKEDITOR.replace( 'explicacion' );
                                </script>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="marcas"><strong>Puntos de la pregunta:</strong></label>
                            <div class="input-container">
                                <input type="number" id="marcas" name="marcas" value="<?php echo $marcas; ?>" min="1" max="5" required onchange="validarPuntos(this)"/>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="categoria"><strong>Categoría:</strong></label>
                            <div class="input-container">
                                <select id="categoria" name="categoria">
                                    <option <?php if($categoria=="Verbal"){echo "selected='selected'";} ?> value="Verbal">Verbal</option>
                                    <option <?php if($categoria=="Lógica"){echo "selected='selected'";} ?> value="Lógica">Lógica</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <label for="prueba"><strong>Prueba:</strong></label>
                            <div class="input-container">
                                <select id="prueba" name="prueba">
                                     <?php 
                                        //Get prueba desde la base de datos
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
                                                <option <?php if($prueba_db==$id_prueba){echo"selected='selected'";} ?> value="<?php echo $id_prueba; ?>"><?php echo $prueba_nombre; ?></option>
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
                            <label><strong>Activo?:</strong></label>
                            <div class="input-container radio-group">
                                <label><input <?php if($activado=='si'){echo "checked='checked'";} ?> type="radio" name="activado" value="si" /> Sí</label>
                                <label><input <?php if($activado=='no'){echo "checked='checked'";} ?> type="radio" name="activado" value="no" /> No</label>
                            </div>
                        </div>
                        <div class="form-row button-row">
                            <div class="button-container">
                                <input type="submit" name="submit" value="Actualizar Pregunta" class="btn-update" />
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
                            //Get Values froom the form
                            $pregunta=$obj->sanitize($conn,$_POST['pregunta']);
                            $respuesta_1=$obj->sanitize($conn,$_POST['respuesta_1']);
                            $respuesta_2=$obj->sanitize($conn,$_POST['respuesta_2']);
                            $respuesta_3=$obj->sanitize($conn,$_POST['respuesta_3']);
                            $respuesta_4=$obj->sanitize($conn,$_POST['respuesta_4']);
                            $respuesta_5=$obj->sanitize($conn,$_POST['respuesta_5']);
                            $respuesta=$obj->sanitize($conn,$_POST['respuesta']);
                            $explicacion=$obj->sanitize($conn,$_POST['explicacion']);
                            $marcas = $obj->sanitize($conn, $_POST['marcas']);
                            $categoria=$obj->sanitize($conn,$_POST['categoria']);
                            $prueba=$obj->sanitize($conn,$_POST['prueba']);
                            $img_anterior=$_POST['img_anterior'];
                            if(isset($_POST['activado']))
                            {
                                $activado=$_POST['activado'];
                            }
                            else
                            {
                                $activado="si";
                            }
                            $fecha_act=date('Y-m-d');



                            //Para manejar las imágenes de preguntas
                            if($_FILES['image']['name']!="")
                            {
                                //echo "Book Cover está disponible";
                                //Get extensión de archivo
                                $ext=end(explode('.',$_FILES['image']['name']));
                                //Verificar si el tipo de archivo es válido o no
                                $valid_file=$obj->check_image_type($ext);
                                if($valid_file==false)
                                {
                                    $_SESSION['invalid']="<div class='error'>Tipo de imagen no válido. Utilice el tipo de archivo JPG, PNG o GIF.</div>";
                                    header('location:'.SITEURL.'admin/index.php?page=actualizar_pregunta&id='.$id_pregunta);
                                    die();
                                }
                                //Remover imagen previa
                                if($img_anterior!="")
                                {
                                    $path="../imagenes/preguntas/".$img_anterior;
                                    $remove=$obj->remove_file($path);
                                    if($remove==false)
                                    {
                                        $_SESSION['remove_book']="Error al remover la anterior imagen. Intente nuevamente.";
                                        header('location:'.SITEURL.'admin/index.php?page=actualizar_pregunta&id='.$id_pregunta);
                                        die();
                                    }
                                }
                                //Subir si el archivo es válido
                                //Primero, se cambia el nombre de la imagen:
                                $nuevo_nombre='PreguntaPAD_UREAL'.$obj->uniqid();
                                $preg_img_nombre=$nuevo_nombre.'.'.$ext;
                                //Añadir marca de agua al archivo de la imagen:
                                $source=$_FILES['image']['tmp_name'];
                                $destination="../imagenes/preguntas/".$preg_img_nombre;
                                $upload=$obj->upload_file($source,$destination);
                                if($upload==false)
                                {
                                    $_SESSION['upload']="<div class='error'>Error al subir la imagen de la pregunta. Intente nuevamente.</div>";
                                    header('location:'.SITEURL.'admin/index.php?page=actualizar_pregunta&id='.$id_pregunta);
                                    die();
                                }
                            }
                            else
                            {
                                $preg_img_nombre=$img_anterior;
                            }
                            
                            // Validación del servidor para los puntos
                            if (!is_numeric($marcas) || $marcas < 1 || $marcas > 5) {
                                $_SESSION['validation'] = "<div class='error'>Los puntos de la pregunta deben ser un número entre 1 y 5.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=actualizar_pregunta&id='.$id_pregunta);
                                exit();
                            }
                            
                            //Validación normal PHP
                            if(($pregunta==null)or($respuesta_1==null)or($respuesta_2==null)or($respuesta_3==null)or($respuesta_4==null)or($respuesta==null))
                            {
                            $_SESSION['validation']="<div class='error'>El campo Pregunta o Una de las Respuestas está vacío.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=actualizar_pregunta&id='.$id_pregunta);
                            }
                            //Actualizar Pregunta
                            $t_nombre="t_pregunta";
                            $data="
                                    pregunta='$pregunta',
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
                                    fecha_act='$fecha_act',
                                    preg_img_nombre='$preg_img_nombre'
                            ";
                            $where="id_pregunta='$id_pregunta'";
                            $query=$obj->update_data($t_nombre,$data,$where);
                            $res=$obj->execute_query($conn,$query);
                            if($res===true)
                            {
                                $_SESSION['update']="<div class='success'>Pregunta actualizada exitosamente.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=preguntas');
                            }
                            else
                            {
                                $_SESSION['update']="<div class='error'>Error al actualizar la pregunta; intente nuevamente por favor.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=actualizar_pregunta&id='.$id_pregunta);
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
<!--Body FIN-->