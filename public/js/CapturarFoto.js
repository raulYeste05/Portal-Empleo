document.addEventListener("DOMContentLoaded", () => {
  iniciarCamara("modalCamara", "abrirCamara", "cerrar", "video", "canvas", "capturar", "fotoBase64");
  iniciarCamara("modalCamaraNuevo", "abrirCamaraNuevo", "cerrarNuevoCamara", "videoNuevo", "canvasNuevo", "capturarNuevo", "fotoBase64Nuevo");

  function iniciarCamara(idModal, idAbrir, idCerrar, idVideo, idCanvas, idCapturar, idInput) {
    const modal = document.getElementById(idModal);
    const abrir = document.getElementById(idAbrir);
    const cerrar = document.getElementById(idCerrar);
    const video = document.getElementById(idVideo);
    const canvas = document.getElementById(idCanvas);
    const capturar = document.getElementById(idCapturar);
    const inputFoto = document.getElementById(idInput);
    let stream = null;

    if (!modal || !abrir || !cerrar || !video || !canvas || !capturar || !inputFoto) return;

    // Abrir cámara
    abrir.onclick = async (e) => {
      e.preventDefault();
      modal.style.display = "flex";
      try {
        stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
        video.srcObject = stream;
      } catch (err) {
        alert("No se pudo acceder a la cámara: " + err.message);
      }
    };

    // Cerrar cámara
    cerrar.onclick = () => {
      modal.style.display = "none";
      detenerCamara();
    };

    // Capturar imagen
    capturar.onclick = (e) => {
      e.preventDefault();
      const ctx = canvas.getContext("2d");
      canvas.width = 400;
      canvas.height = 300;
      ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

      inputFoto.value = canvas.toDataURL("image/jpeg", 0.9);
      alert("Foto capturada correctamente.");
      modal.style.display = "none";
      detenerCamara();
    };

    function detenerCamara() {
      if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
      }
    }
  }
});
