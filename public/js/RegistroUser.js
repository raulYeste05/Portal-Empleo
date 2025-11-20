document.addEventListener("DOMContentLoaded", () => {
    const selectRol = document.getElementById("rol");
    const camposAlumno = document.getElementById("campos-alumno");
    const camposEmpresa = document.getElementById("campos-empresa");


    // Ocultar ambos al inicio
    camposAlumno.style.display = "none";
    camposEmpresa.style.display = "none";

    // Cambiar según el rol seleccionado
    selectRol.addEventListener("change", () => {
        if (selectRol.value === "Alumno") {
            camposAlumno.style.display = "block";
            camposEmpresa.style.display = "none";

            //  Quitar required a los campos de empresa
            camposEmpresa.querySelectorAll("[required]").forEach(el => el.required = false);
        } 
        else if (selectRol.value === "Empresa") {
            camposEmpresa.style.display = "block";
            camposAlumno.style.display = "none";

            //  Quitar required a los campos de alumno
            camposAlumno.querySelectorAll("[required]").forEach(el => el.required = false);
        } 
        else {
            camposAlumno.style.display = "none";
            camposEmpresa.style.display = "none";
        }
    });

    const selectFamilia = document.getElementById("familia_nuevo");
    const selectCiclo = document.getElementById("ciclo_nuevo");
    selectCiclo.disabled = true;

    selectFamilia.addEventListener("change", function () {
        const familiaSeleccionada = this.value;
        selectCiclo.disabled = !familiaSeleccionada; // activar/desactivar
    });

    if (selectFamilia && selectCiclo) {
    const opcionesOriginales = Array.from(selectCiclo.querySelectorAll("option[data-familia]"));

    selectFamilia.addEventListener("change", function () {
        const idFamilia = this.value;

        // reset
        selectCiclo.innerHTML = '<option value="">Selecciona un ciclo</option>';
        selectCiclo.disabled = !idFamilia;

        if (idFamilia) {
            const filtradas = opcionesOriginales.filter(opt => opt.dataset.familia === idFamilia);
            filtradas.forEach(opt => selectCiclo.appendChild(opt));
        }
    });
}

});
