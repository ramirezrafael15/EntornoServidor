const formulario = document.querySelector("#filtros");
const catalogo = document.querySelector("#catalogo");
const mensaje = document.querySelector("#mensaje");
const textoPagina = document.querySelector("#pagina");
const botonAnterior = document.querySelector("#anterior");
const botonSiguiente = document.querySelector("#siguiente");
const campoTitulo = document.querySelector("#title");
const campoEmpresa = document.querySelector("#company");
const campoPrecio = document.querySelector("#price");
const campoLimite = document.querySelector("#limit");

let paginaActual = 1;
let totalPaginas = 1;

const mostrar = (muebles) => {
    catalogo.textContent = "";
    muebles.forEach((mueble) => {
        const tarjeta = document.createElement("article");
        const imagen = document.createElement("img");
        const titulo = document.createElement("h2");
        const empresa = document.createElement("p");
        const precio = document.createElement("p");

        imagen.src = mueble.image;
        imagen.alt = mueble.title;
        titulo.textContent = mueble.title;
        empresa.textContent = mueble.company;
        precio.textContent = mueble.price.toFixed(2) + " €";

        tarjeta.append(imagen);
        tarjeta.append(titulo);
        tarjeta.append(empresa);
        tarjeta.append(precio);
        catalogo.append(tarjeta);
    });
};

const cargar = async () => {
    const parametros = new URLSearchParams();
    const titulo = campoTitulo.value.trim();
    const empresa = campoEmpresa.value;
    const precio = campoPrecio.value;

    if (titulo !== "") {
        parametros.set("title", titulo);
    }
    if (empresa !== "") {
        parametros.set("company", empresa);
    }
    if (precio !== "") {
        parametros.set("price", precio);
    }
    parametros.set("page", paginaActual);
    parametros.set("limit", campoLimite.value);

    mensaje.textContent = "";
    try {
        const respuesta = await fetch("muebles_api.php?" + parametros.toString());
        const json = await respuesta.json();
        if (!respuesta.ok) {
            mensaje.textContent = json.error.message;
            return;
        }
        mostrar(json.data);
        totalPaginas = json.pagination.pages;
        textoPagina.textContent = "Página " + json.pagination.page + " de " + Math.max(totalPaginas, 1);
        botonAnterior.disabled = paginaActual <= 1;
        botonSiguiente.disabled = paginaActual >= totalPaginas;
        if (json.data.length === 0) {
            mensaje.textContent = "No se han encontrado muebles";
        }
    } catch (error) {
        mensaje.textContent = "No se pudo conectar con la API";
    }
};

formulario.addEventListener("submit", (evento) => {
    evento.preventDefault();
    paginaActual = 1;
    cargar();
});

botonAnterior.addEventListener("click", () => {
    paginaActual--;
    cargar();
});

botonSiguiente.addEventListener("click", () => {
    paginaActual++;
    cargar();
});

cargar();