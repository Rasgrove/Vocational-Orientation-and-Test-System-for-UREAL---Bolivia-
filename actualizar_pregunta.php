<!--Body INICIA-->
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
                   $prueba=$row['prueba'];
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
                        <span class="name">Pregunta</span>
                        <textarea name="pregunta" required="true"><?php echo $pregunta; ?></textarea> <br />
                        <script>
                            CKEDITOR.replace( 'pregunta' );
                        </script>
                        
                        <?php 
                            if($img_anterior!="")
                            {
                                ?>
                                <span class="name">Anterior Imagen</span>
                                <img src="<?php echo SITEURL; ?>imagenes/preguntas/<?php echo $img_anterior; ?>" /> <br />
                                <?php
                            }
                        ?>
                        <input type="hidden" name="img_anterior" value="<?php echo $img_anterior; ?>" />
                        
                        <span class="name">Nueva Imagen</span>
                        <input type="file" name="image" /><br />
                        
                        <span class="name">Respuesta 1</span>
                        <input type="text" name="respuesta_1" value="<?php echo $respuesta_1;; ?>" required="true" /><br />
                        
                        <span class="name">Respuesta 2</span>
                        <input type="text" name="respuesta_2" value="<?php echo $respuesta_2; ?>" required="true" /><br />
                        
                        <span class="name">Respuesta 3</span>
                        <input type="text" name="respuesta_3" value="<?php echo $respuesta_3; ?>" required="true" /><br />
                        
                        <span class="name">Respuesta 4</span>
                        <input type="text" name="respuesta_4" value="<?php echo $respuesta_4r; ?>" required="true" /><br />
                        
                        <span class="name">Respuesta 5</span>
                        <input type="text" name="respuesta_5" value="<?php echo $respuesta_5; ?>" required="true" /><br />
                        
                        
                        <span class="name">Respuesta</span>
                        <select name="respuesta">
                            <option <?php if($respuesta==1){echo "selected='seleccted'";} ?> value="1">Respuesta 1</option>
                            <option <?php if($respuesta==2){echo "selected='seleccted'";} ?> value="2">Respuesta 2</option>
                            <option <?php if($respuesta==3){echo "selected='seleccted'";} ?> value="3">Respuesta 3</option>
                            <option <?php if($respuesta==4){echo "selected='seleccted'";} ?> value="4">Respuesta 4</option>
                            <option <?php if($respuesta==5){echo "selected='seleccted'";} ?> value="5">Respuesta 5</option>
                        </select>
                        <br />
                        
                        <span class="name">Explicación</span>
                        <textarea name="explicacion" ><?php echo $explicacion; ?></textarea>
                        <br />
                        
                        <span class="name">Marcas</span>
                        <input type="text" name="marcas" value="<?php echo $marcas; ?>" />
                        <br />
                        
                        <span class="name">Categoría</span>
                        <select name="categoria">
                            <option <?php if($categoria=="Verbal"){echo "selected='seleccted'";} ?> value="Verbal">Verbal</option>
                            <option  <?php if($categoria=="Lógica"){echo "selected='seleccted'";} ?> value="Lógica">Lógica</option>
                        </select>
                        <br />
                        
                        <span class="name">Prueba</span>
                        <select name="prueba">
                             <?php 
                                //Get prueba de la base de datos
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
                                    <option value="0">No Categorizado</option>
                                    <?php
                                }
                            ?>
                        </select>
                        <br />
                        
                        <span class="name">Activo?</span>
                        <input <?php if($activo=='si'){echo "checked='checked'";} ?> type="radio" name="activo" value="si" /> Sí 
                        <input <?php if($activo=='no'){echo "checked='checked'";} ?> type="radio" name="activo" value="no" /> No
                        <br />
                        
                        <input type="submit" name="submit" value="Actualizar Pregunta" class="btn-update" style="margin-left: 15%;" />
                        <a href="<?php echo SITEURL; ?>admin/index.php?page=preguntas"><button type="button" class="btn-delete">Cancelar</button></a>
                    </form>
                    <?php 
                        if(isset($_POST['submit']))
                        {
                            //echo "Clicked";
                            $pregunta=$obj->sanitize($conn,$_POST['pregunta']);
                            $respuesta_1=$obj->sanitize($conn,$_POST['respuesta_1']);
                            $respuesta_2=$obj->sanitize($conn,$_POST['respuesta_2']);
                            $respuesta_3=$obj->sanitize($conn,$_POST['respuesta_3']);
                            $respuesta_4=$obj->sanitize($conn,$_POST['respuesta_4']);
                            $respuesta_5=$obj->sanitize($conn,$_POST['respuesta_5']);
                            $respuesta=$obj->sanitize($conn,$_POST['respuesta']);
                            $explicacion=$obj->sanitize($conn,$_POST['explicacion']);
                            $marcas=$obj->sanitize($conn,$_POST['marcas']);
                            $categoria=$obj->sanitize($conn,$_POST['categoria']);
                            $prueba=$obj->sanitize($conn,$_POST['prueba']);
                            $img_anterior =$_POST['img_anterior '];
                            if(isset($_POST['activo']))
                            {
                                $activo=$_POST['activo'];
                            }
                            else
                            {
                                $activo="si";
                            }
                            $fecha_act=date('Y-m-d');
                            //Gestión de imágenes de preguntas
                            if($_FILES['image']['name']!="")
                            {
                                //echo "Book Cover is Available";
                                //Getting File Extension
                                $ext=end(explode('.',$_FILES['image']['name']));
                                //Checking if the file type is valid or not
                                $valid_file=$obj->check_image_type($ext);
                                if($valid_file==false)
                                {
                                    $_SESSION['invalid']="<div class='error'>Tipo de imagen no válido. Utilice el tipo de archivo JPG, PNG o GIF.</div>";
                                    header('location:'.SITEURL.'admin/index.php?page=actualizar_pregunta&id='.$id_pregunta);
                                    die();
                                }
                                //Eliminar Previous Image
                                if($img_anterior !="")
                                {
                                    $path="../imagenes/preguntas/".$img_anterior;
                                    $remove=$obj->remove_file($path);
                                    if($remove==false)
                                    {
                                        $_SESSION['remove_book']="No se pudo eliminar la imagen anterior. Inténtalo nuevamente.";
                                        header('location:'.SITEURL.'admin/index.php?page=actualizar_pregunta&id='.$id_pregunta);
                                        die();
                                    }
                                }
                                //Upload si el archivo es válido
                                //primero, cambiando bombre de imagen
                                $nombre_nuevo='PreguntaPAD_UREAL'.$obj->uniqid();
                                $nombre_imagen=$nombre_nuevo.'.'.$ext;
                                //Añadir marca de agua al archivo de imagen
                                $source=$_FILES['image']['tmp_name'];
                                $destination="../imagenes/preguntas/".$nombre_imagen;
                                $upload=$obj->upload_file($source,$destination);
                                if($upload==false)
                                {
                                    $_SESSION['upload']="<div class='error'>No se pudo cargar la imagen de la pregunta. Inténtalo de nuevo.</div>";
                                    header('location:'.SITEURL.'admin/index.php?page=actualizar_pregunta&id='.$id_pregunta);
                                    die();
                                }
                            }
                            else
                            {
                                $nombre_imagen=$img_anterior;
                            }
                            
                            //Validación PHP Normal
                            if(($pregunta==null)or($respuesta_1==null)or($respuesta_2==null)or($respuesta_3==null)or($respuesta_4==null)or($respuesta==null))
                            {
                                $_SESSION['validation']="<div class='error'>El campo de Pregunta o una de las Respuestas está vacío.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=actualizar_pregunta&id='.$id_pregunta);
                            }
                            //Actualizando la pregunta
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
                                $_SESSION['update']="<div class='success'>Se actualizó la pregunta con éxito.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=preguntas');
                            }
                            else
                            {
                                $_SESSION['update']="<div class='error'>Error al actualizar la pregunta.</div>";
                                header('location:'.SITEURL.'admin/index.php?page=actualizar_pregunta&id='.$id_pregunta);
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
        <!--Body Termina-->