const formulario = document.getElementById("form-login");
const campoClave = document.getElementById("contrasena");
document.getElementById("ver-clave").addEventListener("click", () => {
  campoClave.type = campoClave.type === "password" ? "text" : "password";
});
formulario.addEventListener("submit", (event) => {
  event.preventDefault();
  const mensaje = document.getElementById("mensaje-login");
  mensaje.textContent =
    "Formulario validado visualmente. La autenticación se conectará cuando se implemente PHP y MySQL.";
  mensaje.className = "form-message info";
});
