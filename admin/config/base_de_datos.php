<?php 
    include('constants.php');
    
    Class Database
    {
        public function db_connect()
        {
            $conn=mysqli_connect(LOCALHOST,USERNAME,PASSWORD) or die(mysqli_error());
            // Forzar UTF-8 (específico para hosting en cPanel)
            mysqli_set_charset($conn, "utf8mb4");
            mysqli_query($conn, "SET NAMES utf8mb4 COLLATE utf8mb4_spanish_ci");
            mysqli_query($conn, "SET CHARACTER SET utf8mb4");
            mysqli_query($conn, "SET collation_connection = utf8mb4_spanish_ci");
            return $conn;
        }
        
        public function db_select($conn)
        {
            $db_select=mysqli_select_db($conn,DBNAME) or die(mysqli_error());
            return $db_select;
        }
        public function select_data($t_nombre,$where="",$other="")
        {
            $query="SELECT * FROM $t_nombre";
            if($where!="")
            {
                $query.=" WHERE estado=0 AND $where";
            }
            else
            {
                $query.=" WHERE estado=0";
            }
            if($other!="")
            {
                $query.=' '.$other;
            }
            return $query;
        }
        public function select_random_row($t_nombre,$where,$limit)
        {
            $query="SELECT * FROM $t_nombre";
            if($where!="")
            {
                $query.=" WHERE estado=0 AND $where ORDER BY RAND()";
            }
            else
            {
                $query.=" WHERE estado=0 ORDER BY RAND()";
            }
            if($limit!="")
            {
                $query.=' LIMIT '.$limit;
            }
            return $query;
        }
        public function insert_data($t_nombre,$data)
        {
            $query="INSERT INTO $t_nombre SET $data";
            return $query;
        }
        public function update_data($t_nombre,$data,$where="")
        {
            $query="UPDATE $t_nombre SET $data WHERE $where";
            return $query;
        }
        public function delete_data($t_nombre,$where)
        {
            $query="UPDATE $t_nombre SET estado = 1 WHERE $where";
            return $query;
        }
        public function execute_query($conn,$query)
        {
            $res=mysqli_query($conn,$query) or die(mysqli_error($conn));
            return $res;
        }
        public function num_rows($res)
        {
            $num_rows=mysqli_num_rows($res);
            return $num_rows;
        }
        public function fetch_data($res)
        {
            $row=mysqli_fetch_assoc($res);
            return $row;
        }
        public function check_image_type($ext)
        {
            $valid=array('jpg','png','gif','JPG','PNG','GIF','JPEG');
            if(in_array($ext,$valid))
            {
                return true;
            }
            else
            {
                return false;
            }
        }
        public function check_file_type($ext)
        {
            $valid=array('pdf','docx','ppt','txt');
            if(in_array($ext,$valid))
            {
                return true;
            }
            else
            {
                return false;
            }
        }
        public function upload_file($source,$destination)
        {
            $upload=move_uploaded_file($source,$destination);
            return $upload;
        }
        public function remove_file($path)
        {
            $remove=unlink($path);
            return $remove;
        }
        public function get_total_rows($t_nombre,$conn)
        {
            $query="SELECT * FROM $t_nombre";
            $res=mysqli_query($conn,$query) or die(mysqli_error($conn));
            $rows=mysqli_num_rows($res);
            return $rows;
        }


        //Puede que aquí se mezclen muchos datos que tienen nombres similares en las columnas de la base de datos con una simple sentencia
        public function get_id_usuario($t_nombre,$est_nombre_usuario,$conn)
        {
            $query="SELECT id_estudiante FROM $t_nombre WHERE est_nombre_usuario='$est_nombre_usuario'";
            $res=mysqli_query($conn,$query) or die(mysqli_error($conn));
            $row=mysqli_fetch_assoc($res);
            $id_estudiante=$row['id_estudiante'];
            return $id_estudiante;
        }
        public function get_prueba($t_nombre,$id_estudiante,$conn)
        {
            $query="SELECT prueba FROM $t_nombre WHERE id_estudiante='$id_estudiante'";
            $res=mysqli_query($conn,$query) or die(mysqli_error($conn));
            $row=mysqli_fetch_assoc($res);
            $prueba=$row['prueba'];
            return $prueba;
        }
        public function get_est_nombres($t_nombre,$id_estudiante,$conn)
        {
            $query="SELECT est_nombres,est_apellidos FROM $t_nombre WHERE id_estudiante='$id_estudiante'";
            $res=mysqli_query($conn,$query) or die(mysqli_error($conn));
            $row=mysqli_fetch_assoc($res);
            $est_nombres=$row['est_nombres'];
            $est_apellidos=$row['est_apellidos'];
            $est_nombres=$est_nombres.' '.$est_apellidos;
            return $est_nombres;
        }
        public function get_pruebaNombre($t_nombre,$id_prueba,$conn)
        {
            $query="SELECT prueba_nombre FROM $t_nombre WHERE id_prueba='$id_prueba'";
            $res=mysqli_query($conn,$query) or die(mysqli_error($conn));
            $row=mysqli_fetch_assoc($res);
            $prueba_nombre=$row['prueba_nombre'];
            return $prueba_nombre;
        }
    }
?>