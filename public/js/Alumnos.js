document.addEventListener("DOMContentLoaded", () => {
    const btnCargar = document.getElementById("btnCargar");
    const btnNuevo = document.getElementById("btnNuevo");
    const tablaBody = document.querySelector("#tablaAlumnos tbody");
    const modalEditar = document.getElementById("modalEditar");
    const modalEliminar = document.getElementById("modalEliminar");
    const cerrarModales = document.querySelectorAll(".cerrar");
    const modalNuevoAlumno = document.getElementById("modalNuevoAlumno");
    const formNuevo = document.getElementById("formNuevoAlumno");
    const formAlumno = document.getElementById("formAlumno");
    // Variables para Buscar
    const inputBuscador = document.getElementById("buscador");
    const btnBuscar = document.getElementById("btnBuscar");
    let listaAlumnos = []; // almacenará todos los alumnos cargados
    //Variables para Filtrar
    const selectOrdenar = document.getElementById("ordenarPor");
    // Carga masiva de alumnos
    const inputMasiva = document.getElementById("btnCargarMasiva");
    const modalMasiva = document.getElementById("modalMasiva");
    const tablaPreview = document.getElementById("tablaPreview");
    const btnConfirmarMasiva = document.getElementById("btnConfirmarMasiva");
    const btnCancelarMasiva = document.getElementById("btnCancelarMasiva");
    const cerrarMasiva = modalMasiva.querySelector(".cerrar");


    let alumnosPreview = [];


    //  Crear mas celda 
    const crearCelda = (contenido) => {
        const td = document.createElement("td");
        td.innerHTML = contenido ?? "";
        return td;
    };

    // Crear botón 
    const crearBoton = (texto, clase, dataset = {}) => {
        const btn = document.createElement("button");
        btn.textContent = texto;
        btn.classList.add("btn-accion", clase);
        Object.entries(dataset).forEach(([key, value]) => {
            btn.dataset[key] = value ?? "";
        });
        return btn;
    };

    //  CARGAR ALUMNOS 
    btnCargar.addEventListener("click", async () => {
        try {
            const response = await authFetch("/api/alumnos.php");
            if (!response.ok) throw new Error(`Error HTTP: ${response.status}`);

            const alumnos = await response.json();
            listaAlumnos = alumnos; //  guardamos todos los alumnos
            renderizarTabla(alumnos);

        } catch (error) {
            console.error(" Error:", error);
            alert("Error al cargar los alumnos. Consulta la consola.");
        }
    });

    //  función para cargar toda la tabla 
    function renderizarTabla(alumnos) {
        tablaBody.innerHTML = "";

        alumnos.forEach(alumno => {
            const fila = document.createElement("tr");

            fila.appendChild(crearCelda(alumno.id_alumno));
            fila.appendChild(crearCelda(alumno.nombre));
            fila.appendChild(crearCelda(alumno.apellido1 ?? ""));
            fila.appendChild(crearCelda(alumno.apellido2 ?? ""));
            fila.appendChild(crearCelda(alumno.tlf ?? ""));
            fila.appendChild(crearCelda(alumno.f_nacimiento ?? ""));
            fila.appendChild(crearCelda(alumno.ciclos ?? ""));
            fila.appendChild(crearCelda(alumno.email ?? ""));
            const cvHTML = alumno.cv
            ? `<a href="/Documentos/${alumno.cv}" download="${alumno.cv}" type="application/pdf" target="_blank" style="color:blue;">📄 Descargar PDF</a>`
            : "—";
            fila.appendChild(crearCelda(cvHTML));


            const fotoHTML = alumno.foto_nombre
            ? `<img src="Imagenes/${alumno.foto_nombre}" alt="Foto" style="max-height:50px; border-radius:6px;">`
            : `<img src="Imagenes/silueta.jpg" alt="Sin foto" style="max-height:50px; opacity:0.7;">`;

            fila.appendChild(crearCelda(fotoHTML));

            const tdAcciones = document.createElement("td");
            const btnEditar = crearBoton("✏️ Editar", "btn-editar", alumno);
            const btnEliminar = crearBoton("🗑️ Eliminar", "btn-eliminar", alumno);

            tdAcciones.appendChild(btnEditar);
            tdAcciones.appendChild(btnEliminar);
            fila.appendChild(tdAcciones);
            tablaBody.appendChild(fila);

            btnEditar.addEventListener("click", () => abrirModalEditar(btnEditar.dataset));
            btnEliminar.addEventListener("click", () => abrirModalEliminar(btnEliminar.dataset));
        });
    }

    // === NUEVO ALUMNO (ADMIN) 
    // Abrir el modal al pulsar "Nuevo Alumno"
    btnNuevo.addEventListener("click", () => {
    formNuevo.reset();
    modalNuevoAlumno.style.display = "block";
    });


    // Enviar los datos del nuevo alumno
    formNuevo.addEventListener("submit", async (e) => {
    
    // VALIDACIÓN JS ANTES DEL ENVÍO
    if (!validarNuevoAlumno()) {
        e.preventDefault();
        return;
    }

    e.preventDefault();
    const formData = new FormData();

    formData.append("gmail", document.getElementById("gmail_user").value);
    formData.append("password", document.getElementById("password_user").value || "1234");
    formData.append("nombre", document.getElementById("nombre_nuevo").value);
    formData.append("apellido1", document.getElementById("apellido1_nuevo").value);
    formData.append("apellido2", document.getElementById("apellido2_nuevo").value);
    formData.append("tlf", document.getElementById("tlf_nuevo").value);
    formData.append("f_nacimiento", document.getElementById("f_nacimiento_nuevo").value);
    formData.append("id_familia", document.getElementById("familia_nuevo").value);
    formData.append("id_ciclo", document.getElementById("ciclo_nuevo").value);
    formData.append("email", document.getElementById("email_nuevo").value);
    formData.append("fotoBase64", document.getElementById("fotoBase64Nuevo").value);

    const nuevoCv = document.getElementById("cvFileNuevo").files[0];
    if (nuevoCv) {
        formData.append("cv_pdf", nuevoCv);
    }
    try {
        const response = await authFetch("/api/alumnos.php", {
        method: "POST",
        body: formData
        });

        if (!response.ok) throw new Error(`Error HTTP: ${response.status}`);
        const data = await response.json();
        alert(data.status);

        modalNuevoAlumno.style.display = "none";
        btnCargar.click();

    } catch (error) {
        console.error(" Error al crear alumno:", error);
        alert("Error al crear alumno. Revisa la consola.");
    }
    });


    // Abrir modal de edición alumno 
    function abrirModalEditar(data) {

        document.getElementById("modalTitulo").innerText = "Editar Alumno";
        document.getElementById("id_alumno").value = data.id_alumno;
        document.getElementById("nombre").value = data.nombre;
        document.getElementById("apellido1").value = data.apellido1;
        document.getElementById("apellido2").value = data.apellido2;
        document.getElementById("tlf").value = data.tlf;
        document.getElementById("f_nacimiento").value = data.f_nacimiento;
        document.getElementById("ciclos_editar").value = data.ciclos ?? "";
        document.getElementById("email").value = data.email;
        const linkCv = document.getElementById("linkCv");

        if (data.cv && !data.cv.includes("fakepath")) {
            linkCv.href = `/Proyecto/public/Documentos/${data.cv}`;
            linkCv.textContent = "📄 Ver CV actual";
        } else {
            linkCv.href = "#";
            linkCv.textContent = "—";
        }


        // Limpia el input file 
        document.getElementById("cvFile").value = "";

        const foto = data.foto_nombre 
        ? `Imagenes/${data.foto_nombre}`
        : `Imagenes/silueta.jpg`;
        document.getElementById("previewFoto").src = foto;
        document.getElementById("fotoBase64").value = "";
        modalEditar.style.display = "block";
    }

    //Editar alumno a la base de datos 
   formAlumno.addEventListener("submit", async (e) => {
    
     if (!validarEditarAlumno()) {
        e.preventDefault();
        return; //  Si falla la validación, no continúa
    }
    
    e.preventDefault();

    const formData = new FormData();

    formData.append("id_alumno", document.getElementById("id_alumno").value);
    formData.append("nombre", document.getElementById("nombre").value);
    formData.append("apellido1", document.getElementById("apellido1").value);
    formData.append("apellido2", document.getElementById("apellido2").value);
    formData.append("tlf", document.getElementById("tlf").value);
    formData.append("f_nacimiento", document.getElementById("f_nacimiento").value);
    formData.append("email", document.getElementById("email").value);
    formData.append("fotoBase64", document.getElementById("fotoBase64").value);

    //  Añadir CV si el usuario seleccionó uno
    const nuevoCv = document.getElementById("cvFile").files[0];
    if (nuevoCv) {
        formData.append("cv_pdf", nuevoCv);
    }

    try {
        const response = await authFetch("/api/alumnos.php", {
            method: "POST", // 
            body: formData
        });

        if (!response.ok) throw new Error(`Error HTTP: ${response.status}`);

        const data = await response.json();
        alert(data.status);

        modalEditar.style.display = "none";
        btnCargar.click();

    } catch (error) {
        console.error(" Error al guardar:", error);
        alert("Error al guardar el alumno. Revisa la consola.");
    }
});


    

    //  Abrir modal de eliminar alumno 
    function abrirModalEliminar(data) {
        modalEliminar.style.display = "block";
        document.getElementById("textoEliminar").innerText = `Alumno: ${data.nombre} (ID: ${data.id_alumno})`;
        document.getElementById("btnConfirmarEliminar").dataset.id = data.id_alumno;
    }

    // Funcion para eliminar alumno de la base de datos
    document.getElementById("btnConfirmarEliminar").addEventListener("click", async (e) => {
        const id = e.target.dataset.id;
        if (!id) return;

        try {
            const response = await authFetch(`/api/alumnos.php?id=${id}`, {
                method: "DELETE"
            });

            if (!response.ok && response.status !== 204)
                throw new Error(`Error HTTP: ${response.status}`);

            alert("Alumno eliminado correctamente");
            modalEliminar.style.display = "none";
            btnCargar.click(); // recarga la tabla

        } catch (error) {
            console.error(" Error al eliminar:", error);
            alert("Error al eliminar el alumno.");
        }
    });


    //  CERRAR MODALES 
    cerrarModales.forEach(btn => {
        btn.addEventListener("click", () => {
            modalEditar.style.display = "none";
            modalEliminar.style.display = "none";
            modalNuevoAlumno.style.display = "none";
        });
    });

    window.addEventListener("click", e => {
        if ( e.target === modalEditar || e.target === modalEliminar || e.target === modalNuevoAlumno) {
            modalEditar.style.display = "none";
            modalEliminar.style.display = "none";
        }
    });



    //  ORDENAR ALUMNOS
    selectOrdenar.addEventListener("change", () => {
    const valor = selectOrdenar.value;
    let ordenados = [...listaAlumnos]; // copia de los alumnos

    switch (valor) {
        case "nombre_asc":
        ordenados.sort((a, b) =>
            (a.nombre || "").localeCompare(b.nombre || "", "es", { sensitivity: "base" })
        );
        break;

        case "nombre_desc":
        ordenados.sort((a, b) =>
            (b.nombre || "").localeCompare(a.nombre || "", "es", { sensitivity: "base" })
        );
        break;

        case "fecha_reciente":
        ordenados.sort((a, b) => {
            const fechaA = new Date(a.f_nacimiento || 0);
            const fechaB = new Date(b.f_nacimiento || 0);
            return fechaB - fechaA; // más reciente primero
        });
        break;

        case "fecha_antigua":
        ordenados.sort((a, b) => {
            const fechaA = new Date(a.f_nacimiento || 0);
            const fechaB = new Date(b.f_nacimiento || 0);
            return fechaA - fechaB; // más antigua primero
        });
        break;

        default:
        ordenados = listaAlumnos;
    }

    renderizarTabla(ordenados);
    });


    // Fucion para Filtrar alumnos

    btnBuscar.addEventListener("click", filtrarAlumnos);
    inputBuscador.addEventListener("keyup", filtrarAlumnos);

    function filtrarAlumnos() {
        const texto = inputBuscador.value.toLowerCase().trim();
        if (texto === "") {
            renderizarTabla(listaAlumnos);
            return;
        }

        const filtrados = listaAlumnos.filter(a =>
            (a.nombre && a.nombre.toLowerCase().includes(texto)) ||
            (a.apellido1 && a.apellido1.toLowerCase().includes(texto)) ||
            (a.email && a.email.toLowerCase().includes(texto)) ||
            (a.tlf && a.tlf.toLowerCase().includes(texto))
        );
        renderizarTabla(filtrados);
    }


    // Función para cargar masiva de alumnos
        // Abrir modal con la vista previa
        inputMasiva.addEventListener("change", async (e) => {
            const archivo = e.target.files[0];
            if (!archivo) return;

            if (!archivo.name.endsWith(".csv")) {
                alert("Por favor, selecciona un archivo .csv válido");
                return;
            }

            const lector = new FileReader();
            lector.onload = async (evento) => {
                const texto = evento.target.result;
                const lineas = texto.split(/\r?\n/).filter(l => l.trim() !== "");

                const separador = texto.includes(";") ? ";" : ",";
                const cabeceras = lineas[0].split(separador).map(c => c.trim());
                const alumnos = [];

                for (let i = 1; i < lineas.length; i++) {
                    const valores = lineas[i].split(separador).map(v => v.trim());
                    if (valores.length !== cabeceras.length) continue;
                    const alumno = {};
                    cabeceras.forEach((clave, idx) => alumno[clave] = valores[idx] || null);
                    alumnos.push(alumno);
                }

                alumnosPreview = alumnos;
                const response = await authFetch("/api/alumnos.php");
                const alumnosBD = await response.json();

                renderizarPreviewModal(alumnos, alumnosBD);
                modalMasiva.style.display = "block"; //  abre modal
            };

            lector.readAsText(archivo, "UTF-8");
        });

        // Renderizar dentro del modal
        function renderizarPreviewModal(alumnosCSV, alumnosBD) {
            const thead = tablaPreview.querySelector("thead");
            const tbody = tablaPreview.querySelector("tbody");
            thead.innerHTML = "";
            tbody.innerHTML = "";

            const filaCab = document.createElement("tr");
            Object.keys(alumnosCSV[0]).forEach(clave => {
                const th = document.createElement("th");
                th.textContent = clave;
                filaCab.appendChild(th);
            });
            thead.appendChild(filaCab);

            alumnosCSV.forEach(alumno => {
                const fila = document.createElement("tr");
                const existe = alumnosBD.some(a => a.gmail_user === alumno.gmail);

                if (existe) fila.classList.add("fila-duplicada");

                Object.values(alumno).forEach(valor => {
                    const td = document.createElement("td");
                    td.textContent = valor ?? "";
                    fila.appendChild(td);
                });

                tbody.appendChild(fila);
            });
        }

        // Confirmar carga
        btnConfirmarMasiva.addEventListener("click", async () => {
            const response = await authFetch("/api/alumnos.php");
            const alumnosBD = await response.json();

            const nuevos = alumnosPreview.filter(a => 
            !alumnosBD.some(b => b.gmail_user === a.gmail)
            );


            if (nuevos.length === 0) {
                alert("No hay alumnos nuevos para insertar.");
                return;
            }

            try {
                const res = await authFetch("/api/alumnos.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ tipo: "masiva", alumnos: nuevos })
                });

                if (!res.ok) throw new Error(`Error HTTP: ${res.status}`);
                const data = await res.json();
                alert(data.status);
                modalMasiva.style.display = "none";
                inputMasiva.value = "";
                btnCargar.click(); // recarga tabla
            } catch (error) {
                console.error(" Error en carga masiva:", error);
                alert("Error al guardar los alumnos nuevos.");
            }
        });

        // Cerrar modal
        cerrarMasiva.addEventListener("click", () => {
            modalMasiva.style.display = "none";
            inputMasiva.value = "";
        });
        window.addEventListener("click", (e) => {
            if (e.target === modalMasiva) {
                modalMasiva.style.display = "none";
                inputMasiva.value = "";
            }
        });


});

    const familiaNuevo = document.getElementById("familia_nuevo");
    const cicloNuevo = document.getElementById("ciclo_nuevo");
    const opcionesCiclosOriginales = Array.from(cicloNuevo.querySelectorAll("option[data-familia]"));

    cicloNuevo.disabled = true;

familiaNuevo.addEventListener("change", () => {
    const idFamilia = familiaNuevo.value;

    // Resetear
    cicloNuevo.innerHTML = '<option value="">Selecciona un ciclo</option>';

    if (!idFamilia) {
        cicloNuevo.disabled = true;
        return;
    }

    cicloNuevo.disabled = false;

    // Añadimos SOLO los ciclos que coinciden con la familia
    opcionesCiclosOriginales.forEach(opt => {
        if (opt.dataset.familia === idFamilia) {
            cicloNuevo.appendChild(opt.cloneNode(true));
        }
    });
});



