
document.addEventListener("DOMContentLoaded", () => {
    
    const modal = document.getElementById("modalPerfil");
    const btn = document.getElementById("btnEditarPerfil");
    const cerrar = document.getElementById("cerrarModal");
    const form = document.getElementById("formEditarAlumno");

    btn.onclick = () => modal.classList.remove("hidden");
    cerrar.onclick = () => modal.classList.add("hidden");

    form.onsubmit = async e => {
        e.preventDefault();

        const formData = new FormData(form);

        const res = await fetch("/api/EditarAlumno.php", {
            method: "POST",
            body: formData
        });

        const data = await res.json();

        if (data.error) alert("⚠ " + data.error);
        else {
            alert("✔ Perfil actualizado");
            location.reload();
        }
    };

});

