// =============================
// FUNCIONES DE VALIDACIÓN
// =============================

function validarEmail(v) {
    const r = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return r.test(v.trim());
}

function soloLetras(v) {
    const r = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;
    return r.test(v.trim());
}

function validarTelefono(v) {
    const r = /^[0-9]{9}$/;
    return r.test(v.trim());
}



// Mostrar error

function mostrarError(campo, mensaje) {
    const input = document.getElementById(campo);
    const errorDiv = document.getElementById(`error-${campo}`);

    input.classList.add("input-error");
    errorDiv.textContent = mensaje;
}

function limpiarError(campo) {
    const input = document.getElementById(campo);
    const errorDiv = document.getElementById(`error-${campo}`);

    input.classList.remove("input-error");
    errorDiv.textContent = "";
}



// Validación general de formularios

function validarRegistroUser() {

    let validado = true;

    // Campos comunes

    const gmail = document.getElementById("gmail").value;

    if (!validarEmail(gmail)) {
        validado = false;
        mostrarError("gmail", "Correo no válido.");
    } else limpiarError("gmail");

    const pass = document.getElementById("password").value;

    if (pass.trim() === "") {
        validado = false;
        mostrarError("password", "La contraseña es obligatoria.");
    } else limpiarError("password");

    const rol = document.getElementById("rol").value;

    if (rol === "") {
        validado = false;
        mostrarError("rol", "Debes seleccionar un rol.");
    } else limpiarError("rol");

    // Alumno
    if (rol === "Alumno") {

        const nombre = document.getElementById("nombre").value;
        if (!soloLetras(nombre)) {
            validado = false;
            mostrarError("nombre", "El nombre debe contener solo letras.");
        } else limpiarError("nombre");

        const apellido1 = document.getElementById("apellido1").value;
        if (!soloLetras(apellido1)) {
            validado = false;
            mostrarError("apellido1", "El apellido debe contener solo letras.");
        } else limpiarError("apellido1");

        const tlf = document.getElementById("tlf").value;
        if (!validarTelefono(tlf)) {
            validado = false;
            mostrarError("tlf", "Debe ser un teléfono válido (9 dígitos).");
        } else limpiarError("tlf");
    }

    // Empresa
    if (rol === "Empresa") {

        const nombreEmpresa = document.getElementById("nombre_empresa").value;
        if (!soloLetras(nombreEmpresa)) {
            validado = false;
            mostrarError("nombre_empresa", "Debe contener solo letras.");
        } else limpiarError("nombre-empresa");

        const correoOficial = document.getElementById("correo_oficial").value;
        if (!validarEmail(correoOficial)) {
            validado = false;
            mostrarError("correo_oficial", "Correo no válido.");
        } else limpiarError("correo-oficial");

        const tlf = document.getElementById("tlf_contacto").value;
        if (tlf.trim() !== "" && !validarTelefono(tlf)) {
            validado = false;
            mostrarError("tlf_contacto", "Teléfono no válido.");
        } else limpiarError("tlf_contacto");
    }

    return validado;
}


// Validar nuevo alumno (admin)


function validarNuevoAlumno() {

    let validado = true;

    const gmail = document.getElementById("gmail_user").value;
    if (!validarEmail(gmail)) {
        validado = false;
        mostrarError("gmail_user", "Correo no válido");
    } else limpiarError("gmail_user");

    const nombre = document.getElementById("nombre_nuevo").value;
    if (!soloLetras(nombre)) {
        validado = false;
        mostrarError("nombre_nuevo", "Nombre inválido");
    } else limpiarError("nombre_nuevo");

    const apellido1 = document.getElementById("apellido1_nuevo").value;
    if (!soloLetras(apellido1)) {
        validado = false;
        mostrarError("apellido1_nuevo", "Solo letras");
    } else limpiarError("apellido1_nuevo");

    const tlf = document.getElementById("tlf_nuevo").value;
    if (!validarTelefono(tlf)) {
        validado = false;
        mostrarError("tlf_nuevo", "Teléfono inválido");
    } else limpiarError("tlf_nuevo");

    return validado;
}



// Validar editar alumno

function validarEditarAlumno() {

    let validado = true;

    const nombre = document.getElementById("nombre").value;
    if (!soloLetras(nombre)) {
        validado = false;
        mostrarError("nombre", "El nombre solo puede contener letras.");
    } else limpiarError("nombre");

    const apellido1 = document.getElementById("apellido1").value;
    if (!soloLetras(apellido1)) {
        validado = false;
        mostrarError("apellido1", "El apellido solo puede contener letras.");
    } else limpiarError("apellido1");

    const tlf = document.getElementById("tlf").value;
    if (!validarTelefono(tlf)) {
        validado = false;
        mostrarError("tlf", "Debe ser un teléfono válido (9 dígitos).");
    } else limpiarError("tlf");

    return validado;
}


// Validar nueva empresa

function validarNuevaEmpresa() {
    let validado = true;

    const gmail = document.getElementById("gmail_empresa").value;
    if (!validarEmail(gmail)) {
        validado = false;
        mostrarError("gmail_empresa", "Correo no válido.");
    } else limpiarError("gmail_empresa");

    const pass = document.getElementById("password_empresa").value;
    if (pass.trim() === "") {
        validado = false;
        mostrarError("password_empresa", "Contraseña obligatoria.");
    } else limpiarError("password_empresa");

    const nombre = document.getElementById("nombre_empresa_nueva").value;
    if (!soloLetras(nombre)) {
        validado = false;
        mostrarError("nombre_empresa_nueva", "Solo letras.");
    } else limpiarError("nombre_empresa_nueva");

    const correoOficial = document.getElementById("correo_oficial_nueva").value;
    if (!validarEmail(correoOficial)) {
        validado = false;
        mostrarError("correo_oficial_nueva", "Correo oficial no válido.");
    } else limpiarError("correo_oficial_nueva");

    const tlf = document.getElementById("tlf_contacto_nueva").value;
    if (tlf.trim() !== "" && !validarTelefono(tlf)) {
        validado = false;
        mostrarError("tlf_contacto_nueva", "Teléfono no válido.");
    } else limpiarError("tlf_contacto_nueva");

    return validado;
}


// Validar editar empresa

function validarEditarEmpresa() {
    let validado = true;

    const nombre = document.getElementById("nombre_empresa_editar").value;
    if (!soloLetras(nombre)) {
        validado = false;
        mostrarError("nombre_empresa_editar", "Solo letras.");
    } else limpiarError("nombre_empresa_editar");

    const correoOficial = document.getElementById("correo_oficial_editar").value;
    if (!validarEmail(correoOficial)) {
        validado = false;
        mostrarError("correo_oficial_editar", "Correo no válido.");
    } else limpiarError("correo_oficial_editar");

    const tlf = document.getElementById("tlf_contacto_editar").value;
    if (tlf.trim() !== "" && !validarTelefono(tlf)) {
        validado = false;
        mostrarError("tlf_contacto_editar", "Teléfono no válido.");
    } else limpiarError("tlf_contacto_editar");

    return validado;
}



// Validar login

function validarLogin() {

    let validado = true;

    const gmail = document.getElementById("gmail_login").value;
    if (!validarEmail(gmail)) {
        validado = false;
        mostrarError("gmail_login", "Introduce un correo válido.");
    } else limpiarError("gmail_login");

    const pass = document.getElementById("password_login").value;
    if (pass.trim() === "") {
        validado = false;
        mostrarError("password_login", "La contraseña no puede estar vacía.");
    } else limpiarError("password_login");

    return validado;
}



// Enlazar validacion a los formularios

document.addEventListener("DOMContentLoaded", () => {

    // Registro
    const formRegistro = document.querySelector("form[action='?page=registroUser']");
    if (formRegistro) {
        formRegistro.addEventListener("submit", e => {
            if (!validarRegistroUser()) e.preventDefault();
        });
    }

    // Nuevo Alumno
    const formNuevo = document.getElementById("formNuevoAlumno");
    if (formNuevo) {
        formNuevo.addEventListener("submit", e => {
            if (!validarNuevoAlumno()) e.preventDefault();
        });
    }

    // Editar Alumno
    const formEditar = document.getElementById("formAlumno");
    if (formEditar) {
        formEditar.addEventListener("submit", e => {
            if (!validarEditarAlumno()) e.preventDefault();
        });
    }

    // Nueva empresa
    const formNuevaEmpresa = document.querySelector("form[action='?page=nuevaEmpresa']");
    if (formNuevaEmpresa) {
        formNuevaEmpresa.addEventListener("submit", e => {
            if (!validarNuevaEmpresa()) e.preventDefault();
        });
    }

    // Editar empresa
    const formEditarEmpresa = document.querySelector("form[action='?page=editarEmpresa']");
    if (formEditarEmpresa) {
        formEditarEmpresa.addEventListener("submit", e => {
            if (!validarEditarEmpresa()) e.preventDefault();
        });
    }


    // Validación Login
    const formLogin = document.querySelector("form[action='?page=loginAction']");
    if (formLogin) {
        formLogin.addEventListener("submit", e => {
            if (!validarLogin()) e.preventDefault();
        });
    }


});
