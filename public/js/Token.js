// Token.js — gestiona el token del administrador para las APIs

document.addEventListener("DOMContentLoaded", async () => {

  // Si ya existe un token, no pedimos otro
  if (!sessionStorage.getItem("token")) {
    try {
        const response = await fetch("/api/login.php?mode=getToken");
        if (!response.ok) throw new Error("No se pudo obtener el token");

      const data = await response.json();
      if (data.token) {
        sessionStorage.setItem("token", data.token);
        console.log(" Token guardado:", data.token);
      } else {
        console.error(" Respuesta sin token:", data);
      }

    } catch (err) {
      console.error(" Error al obtener token:", err);
    }
  } else {
    console.log("! Token ya existente en sessionStorage");
  }

  // Configuración global para añadir el token a todos los fetch
  window.authFetch = async (url, options = {}) => {
    const token = sessionStorage.getItem("token");
    const headers = {
      ...options.headers,
      "Authorization": "Bearer " + token,
    };

    return fetch(url, { ...options, headers });
  };

});
