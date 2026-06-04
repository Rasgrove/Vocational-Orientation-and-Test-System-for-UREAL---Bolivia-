function editAdmin(id, nombre, usuario, email, contacto) {
    console.log("Editando admin:", id, nombre, usuario, email, contacto);
    
    document.getElementById('modal_admin_id').value = id;
    document.getElementById('modal_admin_nombre').value = nombre;
    document.getElementById('modal_adm_nombre_usuario').value = usuario;
    document.getElementById('modal_email').value = email;
    document.getElementById('modal_adm_contacto').value = contacto;
    
    console.log("Valores establecidos en el formulario");
    
    document.getElementById('adminModalTitle').textContent = 'Actualizar Detalles de Administrador';
    document.getElementById('adminSubmit').value = 'Actualizar Configuración';
    
    showModal('adminModal');
}

function showModal(modalId) {
    console.log("Mostrando modal:", modalId);
    document.getElementById(modalId).style.display = 'block';
}

function hideModal(modalId) {
    console.log("Ocultando modal:", modalId);
    document.getElementById(modalId).style.display = 'none';
}