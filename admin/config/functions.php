<?php 
    include('base_de_datos.php');
    
    class Functions extends Database
    {
        function uniqid()
        {
            return bin2hex(random_bytes(8));
        }

        public function sanitize($conn, $data)
        {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
            return mysqli_real_escape_string($conn, $data);
        }

        public function escape_html($string) 
        {
            return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
        }
    }
?>




<!-- FUNCIONABA BIEN TODO ESTO
?php 
    include('base_de_datos.php');
    
    class Functions extends Database
    {
        function uniqid()
        {
            $uniq= md5(uniqid(rand(0000,9999),TRUE));
            return $uniq;
        }
        public function sanitize($conn,$data)
        {
            $clean=mysqli_real_escape_string($conn,$data);
            return $clean;
        }
    }
?>
-->