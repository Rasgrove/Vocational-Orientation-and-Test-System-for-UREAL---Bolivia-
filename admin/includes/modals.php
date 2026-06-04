<div id="becaModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="hideModal('becaModal')">&times;</span>
        <h2 id="becaModalTitle">Añadir/Editar Beca</h2>
        <form id="becaForm" method="post" action="" onsubmit="return validateBecaForm()">
            <input type="hidden" id="beca_id" name="id_beca">
            <div class="form-group">
                <label for="id_semestre">Semestre:</label>
                <select name="id_semestre" required>
                    <?php
                    $query = $obj->select_data("t_semestres");
                    $res = $obj->execute_query($conn, $query);
                    while($row = $obj->fetch_data($res)) {
                        echo "<option value='".$row['id_semestre']."'>".$row['nombre']."</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="punt_min">Puntaje Mínimo:</label>
                <input type="number" name="punt_min" min="0" max="100" required>
            </div>
            <div class="form-group">
                <label for="punt_max">Puntaje Máximo:</label>
                <input type="number" name="punt_max" min="0" max="100" required>
            </div>
            <div class="form-group">
                <label for="porcentaje_beca">Porcentaje de Beca:</label>
                <input type="number" name="porcentaje_beca" min="0" max="100" required>
            </div>
            <div class="form-actions">
                <input type="submit" name="beca_action" value="Actualizar Beca" id="becaSubmit" class="btn-primary">
                <button type="button" onclick="hideModal('becaModal')" class="btn-secondary">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<div id="semestreModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="hideModal('semestreModal')">&times;</span>
        <h2 id="semestreModalTitle">Añadir/Editar Semestre</h2>
        <form id="semestreForm" method="post" action="">
            <input type="hidden" id="semestre_id" name="id_semestre">
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label for="fecha_inicio">Fecha de Inicio:</label>
                <input type="date" name="fecha_inicio" required>
            </div>
            <div class="form-group">
                <label for="fecha_fin">Fecha de Fin:</label>
                <input type="date" name="fecha_fin" required>
            </div>
            <div class="form-group">
                <label for="gestion">Gestión:</label>
                <input type="number" name="gestion" min="2000" max="2100" required>
            </div>
            <p class="help-text">Nota: Al menos una de las fechas (inicio o fin) debe corresponder al año de gestión.</p>
            <div class="form-actions">
                <input type="submit" name="add_semestre" value="Añadir Semestre" id="semestreSubmit" class="btn-primary">
                <button type="button" onclick="hideModal('semestreModal')" class="btn-secondary">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<div id="adminModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="hideModal('adminModal')">&times;</span>
        <h2 id="adminModalTitle">Actualizar Detalles de Administrador</h2>
        <form id="adminForm" method="post" action="">
            <input type="hidden" id="modal_admin_id" name="id_admin">
            <div class="form-row">
                <label for="modal_admin_nombre">Nombre Admin:</label>
                <input type="text" id="modal_admin_nombre" name="admin_nombre" required>
            </div>
            <div class="form-row">
                <label for="modal_email">Admin Email:</label>
                <input type="email" id="modal_email" name="email" required>
            </div>
            <div class="form-row">
                <label for="modal_adm_nombre_usuario">Admin Nombre de Usuario:</label>
                <input type="text" id="modal_adm_nombre_usuario" name="adm_nombre_usuario" required>
            </div>
            <div class="form-row">
                <label for="modal_adm_contacto">Contacto Admin:</label>
                <input type="tel" id="modal_adm_contacto" name="adm_contacto" required>
            </div>
            <div class="form-row">
                <label>Nota:</label>
                <span class="note">Por favor, ingresa tu actual contraseña para realizar cambios.</span>
            </div>
            <div class="form-row">
                <label for="contrasena_actual">Actual Contraseña:</label>
                <input type="password" id="contrasena_actual" name="contrasena_actual" placeholder="Contraseña Actual" required>
            </div>
            <div class="form-actions">
                <input type="submit" name="update_admin" value="Actualizar Configuración" id="adminSubmit" class="btn-primary">
                <button type="button" onclick="hideModal('adminModal')" class="btn-secondary">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<link rel="stylesheet" href="css/admin_styles.css">
