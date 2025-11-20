document.addEventListener("DOMContentLoaded", () => {

    const tabla = document.querySelector("#tablaOfertas tbody");
    const btnRecomendadas = document.getElementById("btnRecomendadas");
    const btnInscrito = document.getElementById("btnInscrito");
    const btnFiltrar = document.getElementById("btnFiltrar");
    const selectCiclo = document.getElementById("fCiclo");

    const cargarCiclos = async () => {
        const res = await fetch("/api/ciclos.php");
        const ciclos = await res.json();

        // Borrar opciones previas excepto "Todos"
        selectCiclo.innerHTML = `<option value="">Todos</option>`;

        ciclos.forEach(c => {
            const opt = document.createElement("option");
            opt.value = c.id_ciclo;
            opt.textContent = c.nombre;
            selectCiclo.appendChild(opt);
        });
    };

    cargarCiclos();

    const cargarOfertas = async (url = "/api/ofertasAlumno.php") => {
        tabla.innerHTML = "<tr><td colspan='7'>Cargando...</td></tr>";

        const response = await fetch(url);
        const data = await response.json();

        tabla.innerHTML = "";

        data.forEach(o => {
            const tr = document.createElement("tr");

            const nombresCiclos = o.ciclos
            ?.map(c => c.nombre)   // ← cogemos SOLO el nombre
            .join(", ") || "—";


            tr.innerHTML = `
                <td>${o.id_oferta}</td>
                <td>${o.descripcion}</td>
                <td>${o.nombre_empresa}</td>
                <td>${o.fecha_inicio}</td>
                <td>${o.fecha_fin}</td>
                <td>${nombresCiclos}</td>
                <td><button class="btnPostular">Postularme</button></td>
            `;

            tabla.appendChild(tr);

            // BOTÓN POSTULARME
            tr.querySelector(".btnPostular").onclick = async () => {
                const res = await fetch("/api/ofertasAlumno.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ id_oferta: o.id_oferta })
                });

                const data = await res.json();

                if (data.error) {
                    alert("⚠ " + data.error);
                } else {
                    alert("👌 " + data.mensaje);
                }
            };
        });
    };

    // BOTÓN RECOMENDADAS
    btnRecomendadas.onclick = () => cargarOfertas();

    // BOTÓN MIS SOLICITUDES
    btnInscrito.onclick = () =>
        cargarOfertas("/api/ofertasAlumno.php?misOfertas=1");

    // BOTÓN FILTRAR
    btnFiltrar.onclick = () => {
        const empresa = document.getElementById("fEmpresa").value.trim();
        const ciclo   = document.getElementById("fCiclo").value;
        const desde   = document.getElementById("fDesde").value;
        const hasta   = document.getElementById("fHasta").value;

        let url = "/api/ofertasAlumno.php?";

        if (empresa) url += `empresa=${empresa}&`;
        if (ciclo)   url += `ciclo=${ciclo}&`;
        if (desde)   url += `desde=${desde}&`;
        if (hasta)   url += `hasta=${hasta}&`;

        cargarOfertas(url);
    };

    // Cargar por defecto
    cargarOfertas();
});
