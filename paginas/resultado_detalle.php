<!--Body INICIA-->
        <div class="main">
            <div class="content">
                <div class="report">
                    
                    <?php 
                        if(isset($_SESSION['USERID']))
                        {
                            $id_estudiante=$_SESSION['USERID'];
                            $est_nombres=$obj->get_est_nombres('t_estudiante',$id_estudiante,$conn);
                            echo "<h2>".$est_nombres."'s Result</h2>";
                        }
                        else
                        {
                            header('location:'.SITEURL.'index.php?page=logout');
                        }
                        $fecha=date('Y-m-d');
                        //Consiguiendo valores basados en la fecha añadido y el id_estudiante
                        $t_nombre="t_resultado";
                        $where="id_estudiante='$id_estudiante' && fecha='$fecha' && estado=0";
                        $query=$obj->select_data($t_nombre,$where);
                        $res=$obj->execute_query($conn,$query);
                        $sn=1;
                        while($row=$obj->fetch_data($res))
                        {
                            $id_estudiante=$row['id_estudiante'];
                            $id_pregunta=$row['id_pregunta'];
                            $respuesta_usuario=$row['respuesta_usuario'];
                            $respuesta_correcta=$row['respuesta_correcta'];
                            
                            $fecha=$row['fecha'];   //no sé qué added_date es, si de est, preg, result... puse el de RESULTADO
                            //Conseguir los detalles de todas las preguntas y respuestas
                            $t_nombre2="t_pregunta";
                            $where2="id_pregunta='$id_pregunta' && estado=0";
                            $query2=$obj->select_data($t_nombre2,$where2);
                            $res2=$obj->execute_query($conn,$query2);
                            $row2=$obj->fetch_data($res2);
                            $pregunta=$row2['pregunta'];
                            $respuesta_1=$row2['respuesta_1'];
                            $respuesta_2=$row2['respuesta_2'];
                            $respuesta_3=$row2['respuesta_3'];
                            $respuesta_4=$row2['respuesta_4'];
                            $respuesta_5=$row2['respuesta_5'];
                            $explicacion=$row2['explicacion'];
                            ?>
                            <label style="font-weight: bold;"><?php echo $sn++.'. '.$pregunta; ?></label><br />
                            <?php 
                                //To get respuestaUsuario
                                switch($respuesta_usuario)
                                {
                                    case 0:
                                    {
                                        $respuestaUsuario="None";
                                    }
                                    break;
                                    
                                    case 1:
                                    {
                                        $respuestaUsuario=$respuesta_1;
                                    }
                                    break;
                                    case 2:
                                    {
                                        $respuestaUsuario=$respuesta_2;
                                    }
                                    break;
                                    case 3:
                                    {
                                        $respuestaUsuario=$respuesta_3;
                                    }
                                    break;
                                    case 4:
                                    {
                                        $respuestaUsuario=$respuesta_4;
                                    }
                                    break;
                                    case 5:
                                    {
                                        $respuestaUsuario=$respuesta_5;
                                    }
                                    break;
                                }
                                //To get (conseguir) respuestaCorrecta
                                switch($respuesta_correcta)
                                {
                                    case 0:
                                    {
                                        $respuestaCorrecta="None";
                                    }
                                    break;
                                    
                                    case 1:
                                    {
                                        $respuestaCorrecta=$respuesta_1;
                                    }
                                    break;
                                    case 2:
                                    {
                                        $respuestaCorrecta=$respuesta_2;
                                    }
                                    break;
                                    case 3:
                                    {
                                        $respuestaCorrecta=$respuesta_3;
                                    }
                                    break;
                                    case 4:
                                    {
                                        $respuestaCorrecta=$respuesta_4;
                                    }
                                    break;
                                    case 5:
                                    {
                                        $respuestaCorrecta=$respuesta_5;
                                    }
                                    break;
                                }
                            ?>
                            <label>Respuesta de Usuario: </label>
                            <?php 
                                if($respuestaUsuario==$respuestaCorrecta)
                                {
                                    ?>
                                    <label style="color: green;"><?php echo $respuestaUsuario; ?></label>
                                    <?php
                                }
                                else
                                {
                                    ?>
                                    <label style="color: red;"><?php echo $respuestaUsuario; ?></label>
                                    <?php
                                }
                            ?>
                            
                            <br />
                            <label>Respuesta Correcta: </label><label style="color: green;"><?php echo $respuestaCorrecta; ?></label><br />
                            
                            
                                <?php 
                                    if($explicacion!="")
                                    {
                                        echo "<div class='success'>".$explicacion."</div>";
                                    }
                                ?>
                            <hr />
                            <?php
                        }
                    ?>
                        <a href="<?php echo SITEURL; ?>index.php?page=logout">
                            <button type="button" class="btn-exit">Cerrar Sesión</button>
                        </a>
                    
                    
                </div>
            </div>
        </div>
        <!--Body FIN-->