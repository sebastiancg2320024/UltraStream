const WHATSAPP_NUMBER = "573145610196";

const servicios = [
  {
    id: "netflix",
    nombre: "Netflix",
    titulo: "Pantallas de Netflix Colombia HD 4K",
    categoria: "Streaming",
    precio: "$15.500",
    imagen: "/img/netflix.png",
    descripcion:
      "Disfruta de películas, series y contenido de entretenimiento desde tus dispositivos favoritos.",
    caracteristicas: [
      "Duración de referencia: 30 días",
      "Calidad HD / 4K según disponibilidad",
      "Atención mediante WhatsApp",
    ],
  },
  {
    id: "disney",
    nombre: "Disney+",
    titulo: "Pantallas de Disney+ Premium HD",
    categoria: "Streaming",
    precio: "$13.000",
    imagen: "/img/disney.png",
    descripcion:
      "Encuentra películas, series y contenidos para diferentes gustos y edades.",
    caracteristicas: [
      "Duración y condiciones por confirmar",
      "Calidad según disponibilidad",
      "Atención mediante WhatsApp",
    ],
  },
  {
    id: "prime",
    nombre: "Prime Video",
    titulo: "Pantallas de Prime Video Full HD",
    categoria: "Streaming",
    precio: "$9.000",
    imagen: "/img/prime.png",
    descripcion:
      "Explora películas, series y producciones disponibles en Prime Video.",
    caracteristicas: [
      "Duración y condiciones por confirmar",
      "Calidad Full HD según disponibilidad",
      "Atención mediante WhatsApp",
    ],
  },
  {
    id: "hbo",
    nombre: "HBO Max",
    titulo: "Pantallas de HBO Max HD 4K",
    categoria: "Streaming",
    precio: "$9.000",
    imagen: "/img/hbo.png",
    descripcion:
      "Disfruta de series, películas y producciones de entretenimiento.",
    caracteristicas: [
      "Duración y condiciones por confirmar",
      "Calidad según disponibilidad",
      "Atención mediante WhatsApp",
    ],
  },
  {
    id: "vix",
    nombre: "ViX",
    titulo: "Pantallas de ViX Premium Full HD",
    categoria: "Streaming",
    precio: "$10.000",
    imagen: "/img/vix.png",
    descripcion: "Consulta las opciones de entretenimiento disponibles en ViX.",
    caracteristicas: [
      "Duración y condiciones por confirmar",
      "Calidad Full HD según disponibilidad",
      "Atención mediante WhatsApp",
    ],
  },
  {
    id: "plex",
    nombre: "Plex",
    titulo: "Pantallas de Plex Premium Full HD",
    categoria: "Streaming",
    precio: "$10.000",
    imagen: "/img/plex.png",
    descripcion:
      "Consulta la alternativa de entretenimiento digital disponible en Plex.",
    caracteristicas: [
      "Duración y condiciones por confirmar",
      "Calidad Full HD según disponibilidad",
      "Atención mediante WhatsApp",
    ],
  },
];

const contenedor = document.getElementById("lista-servicios");
const buscador = document.getElementById("buscador");
const sinResultados = document.getElementById("sin-resultados");
const dialogo = document.getElementById("detalle-dialog");
let filtroActual = "Todos";

function crearEnlaceWhatsApp(mensaje) {
  const numeroConfigurado = /^\d{10,15}$/.test(WHATSAPP_NUMBER);
  if (!numeroConfigurado)
    return "https://wa.me/?text=" + encodeURIComponent(mensaje);
  return `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(mensaje)}`;
}

function mostrarServicios() {
  const texto = buscador.value.trim().toLowerCase();
  const filtrados = servicios.filter((servicio) => {
    const coincideTexto = `${servicio.nombre} ${servicio.titulo}`
      .toLowerCase()
      .includes(texto);
    const coincideFiltro =
      filtroActual === "Todos" || servicio.categoria === filtroActual;
    return coincideTexto && coincideFiltro;
  });
  contenedor.innerHTML = filtrados
    .map(
      (servicio) => `
    <article class="service-card">
      <div class="service-image"><img src="${servicio.imagen}" alt="Logo de ${servicio.nombre}" loading="lazy"></div>
      <h3>${servicio.titulo}</h3>
      <span class="category">${servicio.categoria}</span>
      <div class="card-bottom"><span class="card-price">${servicio.precio}<small>Precio de referencia</small></span>
      <button class="card-detail" type="button" data-servicio="${servicio.id}">Ver detalles →</button></div>
    </article>`,
    )
    .join("");
  sinResultados.hidden = filtrados.length !== 0;
}

function abrirDetalle(id) {
  const servicio = servicios.find((item) => item.id === id);
  if (!servicio) return;
  document.getElementById("detalle-imagen").src = servicio.imagen;
  document.getElementById("detalle-imagen").alt = `Logo de ${servicio.nombre}`;
  document.getElementById("detalle-nombre").textContent = servicio.titulo;
  document.getElementById("detalle-descripcion").textContent =
    servicio.descripcion;
  document.getElementById("detalle-precio").textContent =
    `${servicio.precio} · precio de referencia`;
  document.getElementById("detalle-caracteristicas").innerHTML =
    servicio.caracteristicas.map((item) => `<li>${item}</li>`).join("");
  document.getElementById("detalle-whatsapp").href = crearEnlaceWhatsApp(
    `Hola, estoy interesado(a) en ${servicio.nombre}. ¿Me puedes brindar más información sobre disponibilidad y precio?`,
  );
  dialogo.showModal();
}

contenedor.addEventListener("click", (event) => {
  const boton = event.target.closest("[data-servicio]");
  if (boton) abrirDetalle(boton.dataset.servicio);
});
buscador.addEventListener("input", mostrarServicios);
document.querySelectorAll("[data-filter]").forEach((elemento) => {
  elemento.addEventListener("click", () => {
    filtroActual = elemento.dataset.filter;
    document
      .querySelectorAll("[data-filter]")
      .forEach((item) =>
        item.classList.toggle("selected", item.dataset.filter === filtroActual),
      );
    mostrarServicios();
  });
});
document
  .getElementById("cerrar-dialog")
  .addEventListener("click", () => dialogo.close());
dialogo.addEventListener("click", (event) => {
  if (event.target === dialogo) dialogo.close();
});
document.querySelector("[data-whatsapp-general]").href = crearEnlaceWhatsApp(
  "Hola, quiero conocer los servicios disponibles de UltraStream.",
);
document.getElementById("anio").textContent = new Date().getFullYear();
mostrarServicios();
