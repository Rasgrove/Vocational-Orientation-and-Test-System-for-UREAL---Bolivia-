function showModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
}

function hideModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function showAddBecaForm() {
    document.getElementById('becaForm').reset();
    document.getElementById('becaSubmit').name = 'add_beca';
    document.getElementById('becaSubmit').value = 'Añadir Beca';
    document.getElementById('beca_id').value = '';
    showModal('becaModal');
}

function editBeca(id, id_semestre, punt_min, punt_max, porcentaje_beca) {
    console.log("editBeca llamada con:", id, id_semestre, punt_min, punt_max, porcentaje_beca);
    
    // Verificar que los elementos existen antes de intentar modificarlos
    var becaIdInput = document.getElementById('beca_id');
    var idSemestreSelect = document.getElementById('id_semestre');
    var puntMinInput = document.querySelector('input[name="punt_min"]');
    var puntMaxInput = document.querySelector('input[name="punt_max"]');
    var porcentajeBecaInput = document.querySelector('input[name="porcentaje_beca"]');
    var becaModalTitle = document.getElementById('becaModalTitle');
    var becaSubmit = document.getElementById('becaSubmit');

    if (becaIdInput) becaIdInput.value = id;
    if (idSemestreSelect) idSemestreSelect.value = id_semestre;
    if (puntMinInput) puntMinInput.value = punt_min;
    if (puntMaxInput) puntMaxInput.value = punt_max;
    if (porcentajeBecaInput) porcentajeBecaInput.value = porcentaje_beca;
    
    if (becaModalTitle) becaModalTitle.textContent = 'Editar Beca';
    if (becaSubmit) {
        becaSubmit.name = 'update_beca';
        becaSubmit.value = 'Actualizar Beca';
    }
    
    showModal('becaModal');
}

function showAddSemestreForm() {
    document.getElementById('semestreForm').reset();
    document.getElementById('semestreSubmit').name = 'add_semestre';
    document.getElementById('semestreSubmit').value = 'Añadir Semestre';
    document.getElementById('semestre_id').value = '';
    showModal('semestreModal');
}

function editSemestre(id, nombre, inicio, fin, gestion) {
    document.getElementById('semestre_id').value = id;
    document.getElementById('semestreSubmit').name = 'update_semestre';
    document.getElementById('semestreSubmit').value = 'Actualizar Semestre';
    document.querySelector('input[name="nombre"]').value = nombre;
    document.querySelector('input[name="fecha_inicio"]').value = inicio;
    document.querySelector('input[name="fecha_fin"]').value = fin;
    document.querySelector('input[name="gestion"]').value = gestion;
    showModal('semestreModal');
}

// Añadir esta nueva función para validar el formulario de beca
function validateBecaForm() {
    var puntMin = parseInt(document.querySelector('input[name="punt_min"]').value);
    var puntMax = parseInt(document.querySelector('input[name="punt_max"]').value);
    var porcentajeBeca = parseInt(document.querySelector('input[name="porcentaje_beca"]').value);

    if (puntMin < 0 || puntMin > 100 || puntMax < 0 || puntMax > 100 || porcentajeBeca < 0 || porcentajeBeca > 100) {
        alert('Los puntajes y el porcentaje de beca deben estar entre 0 y 100.');
        return false;
    }

    if (puntMin >= puntMax) {
        alert('El puntaje mínimo debe ser menor que el puntaje máximo.');
        return false;
    }

    return true;
}

// Añadir esta nueva función para validar el formulario de semestres
function validateSemestreForm() {
    var gestion = parseInt(document.querySelector('input[name="gestion"]').value);
    var fechaInicio = new Date(document.querySelector('input[name="fecha_inicio"]').value);
    var fechaFin = new Date(document.querySelector('input[name="fecha_fin"]').value);

    if (gestion < 2000 || gestion > 2100) {
        alert('La gestión debe estar entre 2000 y 2100.');
        return false;
    }

    if (fechaInicio >= fechaFin) {
        alert('La fecha de inicio debe ser anterior a la fecha de fin.');
        return false;
    }

    // Eliminamos la validación de año aquí, ya que no es necesaria
    // Las fechas ya están dentro del año de gestión

    return true;
}

// Añadir este código al final del archivo
document.addEventListener('DOMContentLoaded', function() {
    var becaForm = document.getElementById('becaForm');
    if (becaForm) {
        becaForm.addEventListener('submit', function(event) {
            if (!validateBecaForm()) {
                event.preventDefault();
            }
        });
    }

    var semestreForm = document.getElementById('semestreForm');
    if (semestreForm) {
        semestreForm.addEventListener('submit', function(event) {
            if (!validateSemestreForm()) {
                event.preventDefault();
            }
        });
    }
});