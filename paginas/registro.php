<?php
// Verificar si hay una prueba activa
$query_prueba_activa = "SELECT id_prueba FROM t_prueba WHERE activado = 'si' AND estado = 0 LIMIT 1";
$res_prueba_activa = $obj->execute_query($conn, $query_prueba_activa);
$prueba_activa = $obj->num_rows($res_prueba_activa) > 0;

if ($prueba_activa) {
    $row_prueba_activa = $obj->fetch_data($res_prueba_activa);
    $id_prueba_activa = $row_prueba_activa['id_prueba'];
} else {
    // Si no hay prueba activa, seleccionar la prueba más reciente
    $query_ultima_prueba = "SELECT id_prueba FROM t_prueba WHERE estado = 0 ORDER BY fecha DESC LIMIT 1";
    $res_ultima_prueba = $obj->execute_query($conn, $query_ultima_prueba);
    if ($obj->num_rows($res_ultima_prueba) > 0) {
        $row_ultima_prueba = $obj->fetch_data($res_ultima_prueba);
        $id_prueba_activa = $row_ultima_prueba['id_prueba'];
    } else {
        $id_prueba_activa = 0; // Si no hay pruebas en absoluto
    }
    $mensaje_info = "<div class='alert alert-warning text-center mb-4'><strong>Atención:</strong> No hay una Prueba de Aptitud y Destrezas (PAD) disponible en este momento. Sin embargo, puedes registrarte y realizar el Test de Orientación Vocacional (TOV) si no estás seguro de qué carrera estudiar.</div>";
}

// Obtener las carreras disponibles
$query_carreras = "SELECT id_carrera, nombre_carrera FROM t_carrera WHERE activado = 'si' AND estado = 0 ORDER BY nombre_carrera";
$res_carreras = $obj->execute_query($conn, $query_carreras);

if(isset($_POST['submit']))
{
    $est_nombres = $_POST['est_nombres'];
    $est_apellidos = $_POST['est_apellidos'];
    $est_email = $_POST['est_email'];
    $est_nombre_usuario = $_POST['est_nombre_usuario'];
    $est_contrasena = $_POST['est_contrasena'];
    $nro_contacto = $_POST['nro_contacto'];
    $colegio_proc = isset($_POST['colegio_proc']) ? $_POST['colegio_proc'] : null;
    $prueba = $id_prueba_activa;
    $activado = 'si';
    $fecha = date('Y-m-d');

    $sql = "INSERT INTO t_estudiante (est_nombres, est_apellidos, est_email, est_nombre_usuario, est_contrasena, nro_contacto, colegio_proc, prueba, activado, fecha, estado) 
            VALUES ('$est_nombres', '$est_apellidos', '$est_email', '$est_nombre_usuario', '$est_contrasena', '$nro_contacto', " . ($colegio_proc ? "'$colegio_proc'" : "NULL") . ", '$prueba', '$activado', '$fecha', 0)";
    
    $res = $obj->execute_query($conn, $sql);

    if($res)
    {
        $_SESSION['add'] = "<div class='success'>Registro exitoso. Por favor, inicia sesión.</div>";
        header('location:'.SITEURL.'index.php?page=login');
        exit();
    }
    else
    {
        $_SESSION['add'] = "<div class='error'>Error al registrar. Por favor, intenta de nuevo.</div>";
        header('location:'.SITEURL.'index.php?page=registro');
        exit();
    }
}
?>
<!--Body INICIO-->
<div class="main">
    <div class="content py-5">
        <!-- Añadir un div con padding-top para crear espacio en la parte superior -->
        <div style="padding-top: 60px;"></div>
        <div class="student-registration">
            <h2 class="text-center mb-4">Registro de Estudiante</h2>
            <?php 
                if(isset($_SESSION['validation']))
                {
                    echo $_SESSION['validation'];
                    unset($_SESSION['validation']);
                }
                if(isset($_SESSION['add']))
                {
                    echo $_SESSION['add'];
                    unset($_SESSION['add']);
                }
                if(isset($mensaje_info))
                {
                    echo $mensaje_info;
                }
            ?>
            <form method="post" action="" class="needs-validation" novalidate>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="est_nombres" class="form-label">Nombres:</label>
                        <input type="text" class="form-control" id="est_nombres" name="est_nombres" maxlength="80" required>
                        <small class="limite-caracteres text-danger" style="display: none;"></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="est_apellidos" class="form-label">Apellidos:</label>
                        <input type="text" class="form-control" id="est_apellidos" name="est_apellidos" maxlength="80" required>
                        <small class="limite-caracteres text-danger" style="display: none;"></small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="est_email" class="form-label">Email:</label>
                        <input type="email" class="form-control" id="est_email" name="est_email" maxlength="80" required>
                        <small class="limite-caracteres text-danger" style="display: none;"></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="est_nombre_usuario" class="form-label">Nombre de Usuario:</label>
                        <input type="text" class="form-control" id="est_nombre_usuario" name="est_nombre_usuario" maxlength="80" required>
                        <small class="limite-caracteres text-danger" style="display: none;"></small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="est_contrasena" class="form-label">Contraseña:</label>
                        <input type="password" class="form-control" id="est_contrasena" name="est_contrasena" maxlength="80" required autocomplete="current-password">
                        <small class="limite-caracteres text-danger" style="display: none;"></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nro_contacto" class="form-label">Celular:</label>
                        <input type="tel" class="form-control" id="nro_contacto" name="nro_contacto" pattern="^\+?\d+$" maxlength="12" required>
                        <small class="limite-caracteres text-danger" style="display: none;"></small>
                        <small class="form-text text-muted">Ingrese solo números, opcionalmente con un '+' al inicio para códigos de país.</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="colegio_proc" class="form-label">Colegio/institución de Procedencia:</label>
                        <input type="text" class="form-control" id="colegio_proc" name="colegio_proc" maxlength="255">
                        <small class="limite-caracteres text-danger" style="display: none;"></small>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12 col-md-4 mb-2">
                        <a href="<?php echo SITEURL; ?>index.php?page=login" class="btn btn-secondary btn-block">Volver</a>
                    </div>
                    <div class="col-12 col-md-4 mb-2">
                        <button type="reset" class="btn btn-warning btn-block">Reiniciar</button>
                    </div>
                    <div class="col-12 col-md-4 mb-2">
                        <button type="submit" name="submit" class="btn btn-primary btn-block">Registrarse</button>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <p>¿Ya tienes una cuenta? <a href="<?php echo SITEURL; ?>index.php?page=login">Inicia sesión aquí</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
<!--Body FIN-->

<script>
// Validación del formulario
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation')
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
})()

// Validación adicional para el campo de celular
document.getElementById('nro_contacto').addEventListener('input', function (e) {
  var input = e.target;
  var value = input.value;
  var newValue = value.replace(/[^\d+]/g, '');
  if (newValue !== value) {
    input.value = newValue;
  }
  if (newValue.length > 0 && newValue[0] !== '+' && !/^\d+$/.test(newValue)) {
    input.setCustomValidity('El número debe comenzar con "+" o contener solo dígitos.');
  } else {
    input.setCustomValidity('');
  }
});

window.onload = function() {
    // Función para actualizar contador de caracteres
    function mostrarLimite(input) {
        const maxLength = input.getAttribute('maxlength');
        const current = input.value.length;
        const mensaje = input.nextElementSibling;
        
        if (mensaje && mensaje.classList.contains('limite-caracteres')) {
            if (current >= maxLength) {
                mensaje.textContent = `¡Límite máximo de ${maxLength} caracteres alcanzado!`;
                mensaje.style.display = 'block';
            } else {
                mensaje.style.display = 'none';
            }
        }
    }

    // Agregar listeners a todos los campos con maxlength
    document.querySelectorAll('input[maxlength]').forEach(input => {
        ['input', 'keyup', 'paste'].forEach(evento => {
            input.addEventListener(evento, function() {
                mostrarLimite(this);
            });
        });
    });
}
</script>

<style>
.limite-caracteres {
    display: none;
    margin-top: 0.25rem;
    font-size: 0.875em;
}
</style>

<style>
    @media (max-width: 767px) {
        .btn-block {
            display: block;
            width: 100%;
        }
    }
</style>
